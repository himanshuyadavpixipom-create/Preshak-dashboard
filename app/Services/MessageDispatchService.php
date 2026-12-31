<?php

namespace App\Services;

use App\Models\Reminder;
use App\Models\DeliveryLog;
use App\Models\MessageTemplate;
use App\Models\Setting;
use App\Services\Providers\EmailProvider;
use App\Services\Providers\SmsProviderResolver;
use App\Services\Providers\WhatsAppProvider;
use Exception;

class MessageDispatchService
{
    protected MessagePreparationService $prepService;

    public function __construct(MessagePreparationService $prepService)
    {
        $this->prepService = $prepService;
    }

    /**
     * Dispatch the message for a given reminder.
     */
    public function dispatch(Reminder $reminder)
    {
        // Re-check state to prevent sending if it's already sent or cancelled
        if ($reminder->status !== Reminder::STATUS_PROCESSING && $reminder->status !== Reminder::STATUS_PENDING) {
            throw new Exception("Reminder {$reminder->id} is not in a valid state for sending (Current: {$reminder->status}).");
        }

        $client = $reminder->client;
        if (!$client) {
            throw new Exception("Reminder {$reminder->id} has no associated client.");
        }

        // Payment escalation halt-check: if this premium-due cycle was marked paid after
        // the reminder was queued, cancel it instead of sending.
        if ($reminder->type === 'premium_due' && $reminder->event_date) {
            $paymentRecord = $client->paymentRecords()
                ->whereDate('due_date', $reminder->event_date)
                ->first();

            if ($paymentRecord && $paymentRecord->isPaid()) {
                $reminder->update([
                    'status' => Reminder::STATUS_CANCELLED,
                    'notes' => 'Payment already marked as paid; escalation halted before send.',
                ]);
                return;
            }
        }

        try {
            $language = $client->preferred_language ?: 'english';
            $escalationChannel = $this->resolveEscalationChannel($reminder);

            $templatesQuery = MessageTemplate::where('reminder_type', $reminder->type)
                ->where('is_active', true)
                ->where('is_default', true);

            if ($escalationChannel) {
                // Premium-due escalation targets exactly one channel per step (soft/mid/final).
                $templatesQuery->where('channel', $escalationChannel);
            }

            $templates = (clone $templatesQuery)->where('language', $language)->get();

            if ($templates->isEmpty() && $language !== 'english') {
                // Fall back to English content rather than silently failing to send.
                $templates = (clone $templatesQuery)->where('language', 'english')->get();
            }

            if ($templates->isEmpty()) {
                throw new Exception("No active default templates found for reminder type '{$reminder->type}'" . ($escalationChannel ? " on channel '{$escalationChannel}'" : '') . ".");
            }

            $successCount = 0;
            $errors = [];

            foreach ($templates as $template) {
                try {
                    $payload = $this->prepService->preparePayload($reminder, $template, $template->channel);
                    $channel = $payload['channel'];

                    // Resolve the correct provider
                    $provider = match ($channel) {
                        'email' => app(EmailProvider::class),
                        'sms' => SmsProviderResolver::resolve(),
                        'whatsapp' => app(WhatsAppProvider::class),
                        default => throw new Exception("Unknown channel '{$channel}'"),
                    };

                    if (empty($payload['recipient'])) {
                        throw new Exception("Recipient address/number is missing for channel {$channel}.");
                    }

                    // Execute send
                    $result = $provider->send(
                        $payload['recipient'], 
                        $payload['body'], 
                        $payload['subject'], 
                        $payload['metadata'] ?? []
                    );

                    if ($result['success']) {
                        DeliveryLog::create([
                            'reminder_id' => $reminder->id,
                            'template_id' => $template->id,
                            'channel' => $channel,
                            'provider' => get_class($provider),
                            'recipient' => $payload['recipient'],
                            'subject' => $payload['subject'],
                            'body' => $payload['body'],
                            'status' => 'sent',
                            'provider_message_id' => $result['message_id'],
                            'sent_at' => now(),
                        ]);
                        $successCount++;
                    } else {
                        $this->handleFailure($reminder, $channel, get_class($provider), $payload, $result['error'], false);
                        $errors[] = "{$channel}: {$result['error']}";
                    }
                } catch (Exception $e) {
                    $this->handleFailure($reminder, $template->channel, 'unknown', [], $e->getMessage(), false);
                    $errors[] = "{$template->channel}: {$e->getMessage()}";
                }
            }

            if ($successCount > 0) {
                $reminder->update([
                    'status' => Reminder::STATUS_SENT,
                    'sent_at' => now()
                ]);
            } else {
                $reminder->update([
                    'status' => Reminder::STATUS_FAILED,
                ]);
                throw new Exception("All channels failed to send: " . implode(' | ', $errors));
            }

        } catch (Exception $e) {
            // If preparation or sending throws a hard exception
            // We use default updateReminderStatus = true here if it wasn't handled in the loop
            if ($reminder->status !== Reminder::STATUS_FAILED && $reminder->status !== Reminder::STATUS_SENT) {
                $this->handleFailure($reminder, 'unknown', 'unknown', [], $e->getMessage());
            }
            throw $e; // Re-throw to let the queue worker know it failed (triggering retries)
        }
    }

    /**
     * Premium-due reminders escalate through a single channel per step:
     * soft (T-7) -> SMS, mid (T-3) -> WhatsApp, final (T-0) -> configurable (defaults to email).
     * Returns null for every other reminder type, which sends across all active default channels as before.
     */
    protected function resolveEscalationChannel(Reminder $reminder): ?string
    {
        if ($reminder->type !== 'premium_due' || !$reminder->escalation_step) {
            return null;
        }

        return match ($reminder->escalation_step) {
            Reminder::ESCALATION_SOFT => 'sms',
            Reminder::ESCALATION_MID => 'whatsapp',
            Reminder::ESCALATION_FINAL => Setting::getValue('premium_final_channel', 'email'),
            default => null,
        };
    }

    protected function handleFailure(Reminder $reminder, string $channel, string $provider, array $payload, string $error, bool $updateReminderStatus = true)
    {
        if ($updateReminderStatus) {
            $reminder->update([
                'status' => Reminder::STATUS_FAILED,
            ]);
        }

        DeliveryLog::create([
            'reminder_id' => $reminder->id,
            'template_id' => $payload['template_id'] ?? null,
            'channel' => $channel,
            'provider' => $provider,
            'recipient' => $payload['recipient'] ?? 'unknown',
            'subject' => $payload['subject'] ?? null,
            'body' => $payload['body'] ?? 'unknown',
            'status' => 'failed',
            'failure_reason' => $error,
        ]);
    }
}
