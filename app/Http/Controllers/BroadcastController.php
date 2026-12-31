<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\DeliveryLog;
use App\Services\Providers\EmailProvider;
use App\Services\Providers\SmsProviderResolver;
use App\Models\Setting;
use App\Models\MessageTemplate;
use App\Services\TemplateRenderingService;
use App\Services\Providers\WhatsAppProvider;

class BroadcastController extends Controller
{
    public function create()
    {
        $groups = Group::orderBy('name')->get();
        $fast2sms = Setting::getValue('sms_driver', 'twilio') === 'fast2sms';
        $smsTemplates = $fast2sms ? MessageTemplate::where('channel', 'sms')->where('is_active', true)
            ->whereNotNull('provider_template_id')->orderBy('name')->get() : collect();
        return view('broadcasts.create', compact('groups', 'fast2sms', 'smsTemplates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'channels' => 'required|array|min:1',
            'channels.*' => 'in:email,sms,whatsapp',
            'sms_template_id' => 'nullable|integer',
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string'
        ]);

        $smsTemplate = null;
        if (in_array('sms', $validated['channels'], true) && Setting::getValue('sms_driver', 'twilio') === 'fast2sms') {
            $smsTemplate = MessageTemplate::where('channel', 'sms')->where('is_active', true)
                ->whereNotNull('provider_template_id')->find($validated['sms_template_id'] ?? null);
            if (!$smsTemplate || !preg_match('/^\d+$/D', (string) $smsTemplate->provider_template_id)) {
                return back()->withInput()->withErrors(['sms_template_id' => 'Select an active Fast2SMS DLT template with its Message ID.']);
            }
        }

        $group = Group::with('clients')->findOrFail($validated['group_id']);
        $clients = $group->clients;

        if ($clients->isEmpty()) {
            return redirect()->back()->with('error', 'The selected group has no clients.');
        }

        $successCount = 0;
        $errorCount = 0;

        foreach ($clients as $client) {
            foreach ($validated['channels'] as $channel) {
                try {
                    $recipient = null;
                    $provider = null;

                    if ($channel === 'email') {
                        $recipient = $client->email;
                        $provider = app(EmailProvider::class);
                    } elseif ($channel === 'sms') {
                        $recipient = $client->phone;
                        $provider = SmsProviderResolver::resolve();
                    } elseif ($channel === 'whatsapp') {
                        $recipient = $client->whatsapp_number ?? $client->phone;
                        $provider = app(WhatsAppProvider::class);
                    }

                    if (!$recipient) {
                        $errorCount++;
                        continue;
                    }

                    $body = str_replace('{name}', $client->name, $validated['body']);
                    $subject = !empty($validated['subject']) ? str_replace('{name}', $client->name, $validated['subject']) : null;

                    $metadata = [];
                    if ($channel === 'sms' && $smsTemplate) {
                        $rendered = app(TemplateRenderingService::class)->renderTemplate($smsTemplate, $client);
                        $body = $rendered['body'];
                        $subject = null;
                        $metadata = [
                            'provider_template_id' => $smsTemplate->provider_template_id,
                            'content_variables' => $rendered['content_variables'],
                        ];
                    }

                    $result = $provider->send($recipient, $body, $subject, $metadata);

                    if ($result['success']) {
                        DeliveryLog::create([
                            'channel' => $channel,
                            'provider' => get_class($provider),
                            'recipient' => $recipient,
                            'subject' => $subject,
                            'body' => $body,
                            'status' => 'sent',
                            'provider_message_id' => $result['message_id'],
                            'sent_at' => now(),
                        ]);
                        $successCount++;
                    } else {
                        DeliveryLog::create([
                            'channel' => $channel,
                            'provider' => get_class($provider),
                            'recipient' => $recipient,
                            'subject' => $subject,
                            'body' => $body,
                            'status' => 'failed',
                            'failure_reason' => $result['error'],
                        ]);
                        $errorCount++;
                    }
                } catch (\Exception $e) {
                    $errorCount++;
                }
            }
        }

        return redirect()->route('broadcasts.create')->with('success', "Broadcast complete. Sent: $successCount, Failed/Skipped: $errorCount.");
    }
}
