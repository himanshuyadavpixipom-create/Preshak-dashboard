<x-app-layout>
    <x-slot name="title">Integration Center</x-slot>
    <x-slot name="subtitle">Configure external services and APIs.</x-slot>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif
    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <form action="{{ route('integrations.update') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
        @csrf
        <div class="space-y-6">

            <!-- Email Integration Settings -->
            <x-section-card title="Email (SMTP) Integration">
                <p class="-mt-4 mb-6 text-sm text-slate-500 dark:text-slate-400">
                    Configure your outbound email server. Fallback secrets in .env will be used if left blank.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                    <div class="sm:col-span-3">
                        <x-input-label value="Mailer" />
                        <x-text-input type="text" name="mail_mailer" value="{{ $settings['mail_mailer'] ?? config('mail.default') }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-3">
                        <x-input-label value="Host" />
                        <x-text-input type="text" name="mail_host" value="{{ $settings['mail_host'] ?? config('mail.mailers.smtp.host') }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label value="Port" />
                        <x-text-input type="text" name="mail_port" value="{{ $settings['mail_port'] ?? config('mail.mailers.smtp.port') }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-4">
                        <x-input-label value="Username" />
                        <x-text-input type="text" name="mail_username" value="{{ $settings['mail_username'] ?? config('mail.mailers.smtp.username') }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-4" x-data="{ show: false }">
                        <x-input-label value="Password" />
                        <div class="relative mt-1">
                            <input :type="show ? 'text' : 'password'" name="mail_password" value="" placeholder="{{ !empty($settings['mail_password']) ? '•••••••• (leave blank to keep current)' : 'Enter password' }}" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-all shadow-sm pr-10 sm:text-sm">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" style="display:none" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label value="Encryption" />
                        <x-text-input type="text" name="mail_encryption" value="{{ $settings['mail_encryption'] ?? config('mail.mailers.smtp.encryption') }}" placeholder="tls/ssl" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-3">
                        <x-input-label value="From Address" />
                        <x-text-input type="email" name="mail_from_address" value="{{ $settings['mail_from_address'] ?? config('mail.from.address') }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-3">
                        <x-input-label value="From Name" />
                        <x-text-input type="text" name="mail_from_name" value="{{ $settings['mail_from_name'] ?? config('mail.from.name') }}" class="mt-1 block w-full" />
                    </div>

                    <div class="sm:col-span-6 pt-2">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input id="email_simulate" name="email_simulate" type="checkbox" value="1" {{ ($settings['email_simulate'] ?? '0') == '1' ? 'checked' : '' }} class="mt-0.5 focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Simulation Mode</span>
                                <p class="text-slate-500 dark:text-slate-400">If checked, emails will be simulated and recorded as success without actually sending.</p>
                            </span>
                        </label>
                    </div>
                </div>
            </x-section-card>

            <!-- SMS Integration Settings -->
            <x-section-card title="SMS Integration">
                <p class="-mt-4 mb-6 text-sm text-slate-500 dark:text-slate-400">
                    Choose an SMS provider. Fast2SMS supports approved DLT messages for Indian mobile numbers.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                    <div class="sm:col-span-6">
                        <x-input-label value="SMS Provider" />
                        <select name="sms_driver" class="mt-1 block w-full max-w-sm rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 dark:text-white">
                            <option value="twilio" @selected(($settings['sms_driver'] ?? 'twilio') === 'twilio')>Twilio</option>
                            <option value="fast2sms" @selected(($settings['sms_driver'] ?? 'twilio') === 'fast2sms')>Fast2SMS (India)</option>
                        </select>
                    </div>
                    <div class="sm:col-span-6">
                        <x-input-label value="Fast2SMS API Key" />
                        <x-text-input type="password" name="fast2sms_api_key" value="" autocomplete="new-password" placeholder="{{ !empty($settings['fast2sms_api_key']) ? 'Leave blank to keep current' : 'API key' }}" class="mt-1 block w-full" />
                        <x-input-error :messages="$errors->get('fast2sms_api_key')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-6">
                        <x-input-label value="Fast2SMS DLT Sender ID" />
                        <x-text-input type="text" name="fast2sms_sender_id" value="{{ $settings['fast2sms_sender_id'] ?? '' }}" class="mt-1 block w-full" />
                        <p class="mt-1 text-xs text-slate-500">Use an approved sender ID in Fast2SMS DLT Manager. Configure each SMS template with its Fast2SMS Message ID and ordered variables.</p>
                        <x-input-error :messages="$errors->get('fast2sms_sender_id')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-6">
                        <x-input-label value="Twilio Account SID (also used for Twilio WhatsApp)" />
                        <x-text-input type="text" name="twilio_sid" value="{{ $settings['twilio_sid'] ?? '' }}" class="mt-1 block w-full" />
                    </div>
                    <div class="sm:col-span-6" x-data="{ show: false }">
                        <x-input-label value="Twilio Auth Token" />
                        <div class="relative mt-1">
                            <input :type="show ? 'text' : 'password'" name="twilio_auth_token" value="" placeholder="{{ !empty($settings['twilio_auth_token']) ? '•••••••• (leave blank to keep current)' : '********' }}" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-all shadow-sm pr-10 sm:text-sm">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" style="display:none" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="sm:col-span-4">
                        <x-input-label value="From / Sender ID" />
                        <x-text-input type="text" name="twilio_from" value="{{ $settings['twilio_from'] ?? '' }}" placeholder="+1234567890" class="mt-1 block w-full" />
                    </div>

                    <div class="sm:col-span-6 pt-2 space-y-4">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input id="sms_simulate" name="sms_simulate" type="checkbox" value="1" {{ ($settings['sms_simulate'] ?? '1') == '1' ? 'checked' : '' }} class="mt-0.5 focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Simulation Mode</span>
                                <p class="text-slate-500 dark:text-slate-400">If checked, SMS sending will be simulated. Strongly recommended during testing.</p>
                            </span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input id="sms_active" name="sms_active" type="checkbox" value="1" {{ ($settings['sms_active'] ?? '1') == '1' ? 'checked' : '' }} class="focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Integration Active</span>
                        </label>
                    </div>
                </div>
            </x-section-card>

            <!-- WhatsApp Integration Settings -->
            <x-section-card title="WhatsApp Integration">
                <p class="-mt-4 mb-6 text-sm text-slate-500 dark:text-slate-400">
                    Choose how outbound WhatsApp messages are sent.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-6" x-data="{ driver: '{{ $settings['whatsapp_driver'] ?? 'twilio' }}' }">
                    <div class="sm:col-span-6">
                        <x-input-label value="WhatsApp Provider" />
                        <select name="whatsapp_driver" x-model="driver" class="mt-1 block w-full max-w-sm rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 shadow-sm sm:text-sm">
                            <option value="twilio">Twilio</option>
                            <option value="meta_cloud_api">Meta WhatsApp Cloud API (Direct)</option>
                        </select>
                    </div>

                    <!-- Twilio fields -->
                    <div class="sm:col-span-6" x-show="driver === 'twilio'" style="display: {{ ($settings['whatsapp_driver'] ?? 'twilio') === 'twilio' ? 'block' : 'none' }}">
                        <x-input-label value="Twilio WhatsApp From Number" />
                        <x-text-input type="text" name="twilio_whatsapp_from" value="{{ $settings['twilio_whatsapp_from'] ?? '' }}" placeholder="+14155238886" class="mt-1 block w-full" />
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Uses the Twilio Account SID / Auth Token from the SMS section above.</p>
                    </div>

                    <!-- Meta Cloud API fields -->
                    <div class="sm:col-span-6 space-y-6" x-show="driver === 'meta_cloud_api'" style="display: {{ ($settings['whatsapp_driver'] ?? 'twilio') === 'meta_cloud_api' ? 'block' : 'none' }}">
                        <div class="p-3 rounded-xl bg-accent-50 dark:bg-accent-500/10 border border-accent-100 dark:border-accent-500/20 text-xs text-accent-800 dark:text-accent-300">
                            Get these from <span class="font-semibold">Meta for Developers → your App → WhatsApp → API Setup</span>. The default access token there is temporary (~24h) — fine for testing, but regenerate it as needed until you set up a permanent token.
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                            <div class="sm:col-span-6" x-data="{ show: false }">
                                <x-input-label value="Temporary/Permanent Access Token" />
                                <div class="relative mt-1">
                                    <input :type="show ? 'text' : 'password'" name="meta_whatsapp_token" value="" placeholder="{{ !empty($settings['meta_whatsapp_token']) ? '•••••••• (leave blank to keep current)' : 'EAAG...' }}" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-all shadow-sm pr-10 sm:text-sm">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300">
                                        <x-icon name="eye" x-show="!show" class="w-5 h-5" :stroke-width="1.75" />
                                        <x-icon name="eye-off" x-show="show" style="display:none" class="w-5 h-5" :stroke-width="1.75" />
                                    </button>
                                </div>
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label value="Phone Number ID" />
                                <x-text-input type="text" name="meta_phone_number_id" value="{{ $settings['meta_phone_number_id'] ?? '' }}" placeholder="e.g. 109876543210987" class="mt-1 block w-full" />
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label value="WhatsApp Business Account ID" />
                                <x-text-input type="text" name="meta_waba_id" value="{{ $settings['meta_waba_id'] ?? '' }}" placeholder="e.g. 123456789012345" class="mt-1 block w-full" />
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Free-form text sends immediately to numbers added as <span class="font-semibold">Test recipients</span> in the Meta dashboard. Messaging real clients outside a 24-hour session requires an approved message template.</p>
                    </div>

                    <div class="sm:col-span-6 space-y-4">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input id="whatsapp_simulate" name="whatsapp_simulate" type="checkbox" value="1" {{ ($settings['whatsapp_simulate'] ?? '1') == '1' ? 'checked' : '' }} class="mt-0.5 focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Simulation Mode</span>
                                <p class="text-slate-500 dark:text-slate-400">If checked, WhatsApp messages will be simulated.</p>
                            </span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input id="whatsapp_active" name="whatsapp_active" type="checkbox" value="1" {{ ($settings['whatsapp_active'] ?? '1') == '1' ? 'checked' : '' }} class="focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">Integration Active</span>
                        </label>
                    </div>
                </div>
            </x-section-card>

            <!-- Automation & Notifications -->
            <x-section-card title="Automation & Notifications">
                <p class="-mt-4 mb-6 text-sm text-slate-500 dark:text-slate-400">
                    Configure the midnight admin digest and the escalation flow for premium-due reminders.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                    <div class="sm:col-span-3">
                        <x-input-label value="Admin Digest Email" />
                        <x-text-input type="email" name="admin_digest_email" value="{{ $settings['admin_digest_email'] ?? '' }}" placeholder="admin@yourcompany.com" class="mt-1 block w-full" />
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Receives a summary of the day's events every midnight.</p>
                    </div>
                    <div class="sm:col-span-3">
                        <x-input-label value="Admin Digest WhatsApp Number" />
                        <x-text-input type="text" name="admin_digest_phone" value="{{ $settings['admin_digest_phone'] ?? '' }}" placeholder="+91XXXXXXXXXX" class="mt-1 block w-full" />
                    </div>

                    <div class="sm:col-span-6">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input id="admin_digest_whatsapp_enabled" name="admin_digest_whatsapp_enabled" type="checkbox" value="1" {{ ($settings['admin_digest_whatsapp_enabled'] ?? '0') == '1' ? 'checked' : '' }} class="mt-0.5 focus:ring-accent-500 h-4 w-4 text-accent-600 border-slate-300 dark:border-slate-600 dark:bg-slate-900 rounded">
                            <span class="text-sm">
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Also send digest via WhatsApp</span>
                                <p class="text-slate-500 dark:text-slate-400">Requires the WhatsApp number above and an active Twilio WhatsApp integration.</p>
                            </span>
                        </label>
                    </div>

                    <div class="sm:col-span-6 pt-4 border-t border-slate-100 dark:border-slate-700">
                        <x-input-label value="Final Escalation Channel" />
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-2">Premium-due reminders escalate SMS (7 days before) → WhatsApp (3 days before) → this channel (on the due date).</p>
                        <select name="premium_final_channel" class="mt-1 block w-full max-w-xs rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 shadow-sm sm:text-sm">
                            @php $finalChannel = $settings['premium_final_channel'] ?? 'email'; @endphp
                            <option value="email" {{ $finalChannel === 'email' ? 'selected' : '' }}>Email</option>
                            <option value="whatsapp" {{ $finalChannel === 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                            <option value="sms" {{ $finalChannel === 'sms' ? 'selected' : '' }}>SMS</option>
                        </select>
                    </div>
                </div>
            </x-section-card>

            <div class="flex justify-end pt-2 pb-10">
                <button type="submit" :disabled="submitting" class="inline-flex justify-center items-center px-6 py-3 border border-transparent shadow-sm text-sm font-bold rounded-xl text-white bg-accent-600 hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-all disabled:opacity-60">
                    <svg x-show="submitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" style="display:none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span x-text="submitting ? 'Saving...' : 'Save Integration Settings'"></span>
                </button>
            </div>
        </div>
    </form>
</x-app-layout>
