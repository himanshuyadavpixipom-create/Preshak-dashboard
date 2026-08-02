<?php

namespace App\Services;

use App\Models\Setting;
use App\Services\Providers\EmailProvider;
use App\Services\Providers\WhatsAppProvider;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class AdminDigestService
{
    public function __construct(
        protected EmailProvider $emailProvider,
        protected WhatsAppProvider $whatsAppProvider,
    ) {
    }

    /**
     * Compose and send the midnight admin digest summarizing today's scanned events.
     *
     * @param array{birthdays:int,anniversaries:int,premium_dues:int,festivals:int} $counts
     */
    public function sendDailyDigest(array $counts, ?Carbon $date = null): void
    {
        $date = $date ?? Carbon::today();
        $total = array_sum($counts);

        if ($total === 0) {
            return; // Nothing to report — skip noise.
        }

        $subject = "Preshak Daily Digest — {$date->format('D, M j')}";
        $body = $this->composeBody($counts, $date);

        $email = Setting::getValue('admin_digest_email');
        if (! empty($email)) {
            $result = $this->emailProvider->send($email, $body, $subject);
            if (! $result['success']) {
                Log::warning('Admin digest email failed: ' . $result['error']);
            }
        }

        $whatsappEnabled = Setting::getValue('admin_digest_whatsapp_enabled', false);
        $phone = Setting::getValue('admin_digest_phone');
        if ($whatsappEnabled && ! empty($phone)) {
            $result = $this->whatsAppProvider->send($phone, $body);
            if (! $result['success']) {
                Log::warning('Admin digest WhatsApp failed: ' . $result['error']);
            }
        }
    }

    protected function composeBody(array $counts, Carbon $date): string
    {
        $lines = ["Today ({$date->format('M j, Y')}):"];

        if (($counts['birthdays'] ?? 0) > 0) {
            $lines[] = "🎂 {$counts['birthdays']} Birthday" . ($counts['birthdays'] > 1 ? 's' : '');
        }
        if (($counts['anniversaries'] ?? 0) > 0) {
            $lines[] = "💍 {$counts['anniversaries']} Anniversar" . ($counts['anniversaries'] > 1 ? 'ies' : 'y');
        }
        if (($counts['premium_dues'] ?? 0) > 0) {
            $lines[] = "💰 {$counts['premium_dues']} Premium Due Reminder" . ($counts['premium_dues'] > 1 ? 's' : '') . ' (across all escalation steps)';
        }
        if (($counts['festivals'] ?? 0) > 0) {
            $lines[] = "🎉 {$counts['festivals']} Festival" . ($counts['festivals'] > 1 ? 's' : '');
        }

        $lines[] = '';
        $lines[] = 'Client messages for these will be dispatched at 09:30 AM.';

        return implode("\n", $lines);
    }
}
