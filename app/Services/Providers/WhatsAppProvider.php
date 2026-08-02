<?php

namespace App\Services\Providers;

use App\Contracts\MessageProviderInterface;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class WhatsAppProvider implements MessageProviderInterface
{
    public function send(string $recipient, string $body, ?string $subject = null, array $metadata = []): array
    {
        try {
            // Check if active
            $isActive = Setting::getValue('whatsapp_active', true);
            if (!$isActive) {
                throw new Exception("WhatsApp Integration is disabled in settings.");
            }

            $simulate = Setting::getValue('whatsapp_simulate', config('crm.simulate_whatsapp_sending', true));
            $normalizedRecipient = $this->normalizePhoneNumber($recipient);

            // For local development, simulate success without hitting any real API.
            if ($simulate) {
                Log::info("Simulated WhatsApp to {$normalizedRecipient}: {$body}");
                return [
                    'success' => true,
                    'message_id' => 'sim_wa_' . uniqid(),
                    'error' => null
                ];
            }

            $driver = Setting::getValue('whatsapp_driver', 'twilio');

            return $driver === 'meta_cloud_api'
                ? $this->sendViaMetaCloudApi($normalizedRecipient, $body)
                : $this->sendViaTwilio($normalizedRecipient, $body, $metadata);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message_id' => null,
                'error' => $e->getMessage()
            ];
        }
    }

    protected function sendViaTwilio(string $recipient, string $body, array $metadata): array
    {
        $sid = Setting::getValue('twilio_sid', env('TWILIO_SID'));
        $token = Setting::getValue('twilio_auth_token', env('TWILIO_AUTH_TOKEN'));
        $from = Setting::getValue('twilio_whatsapp_from', env('TWILIO_WHATSAPP_FROM'));

        if (empty($sid) || empty($token) || empty($from)) {
            Log::info("Simulated WhatsApp via Twilio to {$recipient} (missing credentials): {$body}");
            return [
                'success' => true,
                'message_id' => 'sim_wa_' . uniqid(),
                'error' => null
            ];
        }

        $twilio = new \Twilio\Rest\Client($sid, $token);

        $payload = [
            'from' => "whatsapp:" . $from,
            'body' => $body
        ];

        if (!empty($metadata['provider_template_id'])) {
            $payload['contentSid'] = $metadata['provider_template_id'];
            if (!empty($metadata['content_variables'])) {
                $payload['contentVariables'] = $metadata['content_variables'];
            }
        }

        $message = $twilio->messages->create("whatsapp:" . $recipient, $payload);

        return [
            'success' => true,
            'message_id' => $message->sid,
            'error' => null
        ];
    }

    /**
     * Sends via Meta's WhatsApp Cloud API directly — no BSP needed.
     * Uses credentials from the Meta for Developers > WhatsApp > API Setup page:
     * a temporary/permanent access token and the Phone Number ID.
     * Free-form text works immediately for numbers added as "Test recipients" there;
     * for real end-users outside the 24h session window, an approved template is required.
     */
    protected function sendViaMetaCloudApi(string $recipient, string $body): array
    {
        $token = Setting::getValue('meta_whatsapp_token');
        $phoneNumberId = Setting::getValue('meta_phone_number_id');

        if (empty($token) || empty($phoneNumberId)) {
            throw new Exception("Meta WhatsApp Cloud API credentials are not configured (Access Token / Phone Number ID missing).");
        }

        // Meta expects the recipient without a leading '+'.
        $to = ltrim($recipient, '+');

        $response = Http::withToken($token)
            ->timeout(20)
            ->post("https://graph.facebook.com/v20.0/{$phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $to,
                'type' => 'text',
                'text' => ['body' => $body],
            ]);

        if ($response->failed()) {
            $error = $response->json('error.message') ?? $response->body();
            throw new Exception("Meta Cloud API error: {$error}");
        }

        return [
            'success' => true,
            'message_id' => $response->json('messages.0.id'),
            'error' => null
        ];
    }

    /**
     * Normalize phone number to E.164 format.
     */
    protected function normalizePhoneNumber(string $number): string
    {
        // Remove all characters except digits and a leading '+'
        $normalized = preg_replace('/[^\d+]/', '', $number);
        
        // If it doesn't have a leading '+', add it (assuming country code is included)
        if (!str_starts_with($normalized, '+')) {
            $normalized = '+' . preg_replace('/[^\d]/', '', $normalized);
        }
        
        return $normalized;
    }
}
