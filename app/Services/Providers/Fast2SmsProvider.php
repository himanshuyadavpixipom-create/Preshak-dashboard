<?php

namespace App\Services\Providers;

use App\Contracts\MessageProviderInterface;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class Fast2SmsProvider implements MessageProviderInterface
{
    public function send(string $recipient, string $body, ?string $subject = null, array $metadata = []): array
    {
        if (!Setting::getValue('sms_active', true)) {
            return $this->failure('SMS integration is disabled.');
        }

        if (Setting::getValue('sms_simulate', true)) {
            return ['success' => true, 'message_id' => 'sim_fast2sms_' . Str::uuid(), 'error' => null];
        }

        $key = Setting::getValue('fast2sms_api_key');
        $sender = Setting::getValue('fast2sms_sender_id');
        $template = trim((string) ($metadata['provider_template_id'] ?? ''));

        if (!$key || !$sender || !preg_match('/^\d+$/D', $template)) {
            return $this->failure('Fast2SMS requires an API key, approved sender ID and DLT Manager Message ID.');
        }

        // Fast2SMS accepts Indian mobile numbers, without the country prefix.
        $number = preg_replace('/[\s()-]/', '', trim($recipient));
        if (preg_match('/^(?:\+91|91)?([6-9]\d{9})$/D', $number, $matches) !== 1) {
            return $this->failure('Fast2SMS requires a valid Indian mobile number.');
        }

        $rawVariables = $metadata['content_variables'] ?? null;
        $variables = [];
        if ($rawVariables !== null && $rawVariables !== '') {
            $decoded = is_array($rawVariables) ? $rawVariables : json_decode($rawVariables, true);
            if (!is_array($decoded)) {
                return $this->failure('Fast2SMS template variables must be numbered JSON.');
            }
            ksort($decoded, SORT_NUMERIC);
            $position = 1;
            foreach ($decoded as $index => $value) {
                if ((string) $index !== (string) $position++ || !is_scalar($value) || str_contains((string) $value, '|')) {
                    return $this->failure('Use consecutive numbered template variables (1, 2, ...) without pipe characters.');
                }
                $variables[] = (string) $value;
            }
        }

        // Use only approved DLT templates; no arbitrary bulk-text fallback.
        $payload = [
            'route' => 'dlt',
            'sender_id' => $sender,
            'message' => $template,
            'numbers' => $matches[1],
            'variables_values' => implode('|', $variables),
        ];

        try {
            $response = Http::asForm()->withHeaders(['authorization' => $key])
                ->acceptJson()->connectTimeout(5)->timeout(15)
                ->post('https://www.fast2sms.com/dev/bulkV2', $payload);

            $data = $response->json();
            if (!$response->successful() || !is_array($data) || ($data['return'] ?? false) !== true || empty($data['request_id'])) {
                return $this->failure('Fast2SMS did not accept the request (HTTP ' . $response->status() . '). Check credentials, DLT template, variables and balance.');
            }

            // This confirms provider acceptance, not handset delivery. Retain the request ID for DLR lookup.
            return ['success' => true, 'message_id' => (string) $data['request_id'], 'error' => null];
        } catch (\Exception $e) {
            // Do not expose the API key, recipient or provider response in error logs.
            return $this->failure('Fast2SMS request failed or timed out; check provider delivery reports before retrying.');
        }
    }

    private function failure(string $message): array
    {
        return ['success' => false, 'message_id' => null, 'error' => $message];
    }
}
