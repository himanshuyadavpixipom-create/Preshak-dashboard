<x-app-layout>
    <x-slot name="title">Send Broadcast</x-slot>
    <x-slot name="subtitle">Send a message to an entire group of clients at once.</x-slot>

    <div class="max-w-3xl mx-auto">
        <!-- Alert Messages -->
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif
        @if(session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        <x-section-card>
            <form action="{{ route('broadcasts.store') }}" method="POST" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf

                <!-- Group Selection -->
                <div>
                    <x-input-label for="group_id" value="Select Group *" />
                    <select id="group_id" name="group_id" required class="mt-1 block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 shadow-sm sm:text-sm">
                        <option value="">-- Select a Group --</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('group_id')" class="mt-2" />
                </div>

                <!-- Channels -->
                <div>
                    <x-input-label value="Channels to Send *" class="mb-2" />
                    <div class="flex items-center gap-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="channels[]" value="whatsapp" class="rounded border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-accent-600 shadow-sm focus:ring-accent-500">
                            <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">WhatsApp</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="channels[]" value="sms" class="rounded border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-accent-600 shadow-sm focus:ring-accent-500">
                            <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">SMS</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="channels[]" value="email" class="rounded border-slate-300 dark:border-slate-600 dark:bg-slate-900 text-accent-600 shadow-sm focus:ring-accent-500">
                            <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">Email</span>
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('channels')" class="mt-2" />
                </div>

                @if($fast2sms)
                    <div>
                        <x-input-label for="sms_template_id" value="Fast2SMS DLT Template (required when sending SMS)" />
                        <select name="sms_template_id" id="sms_template_id" class="mt-1 block w-full rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            <option value="">Select an approved SMS template</option>
                            @foreach($smsTemplates as $smsTemplate)
                                <option value="{{ $smsTemplate->id }}" @selected(old('sms_template_id') == $smsTemplate->id)>{{ $smsTemplate->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500 mt-1">Fast2SMS sends the approved DLT template; the message body below is used for other channels.</p>
                        <x-input-error :messages="$errors->get('sms_template_id')" class="mt-2" />
                    </div>
                @endif

                <!-- Subject (for Email) -->
                <div>
                    <x-input-label for="subject" value="Subject (For Email Only)" />
                    <x-text-input type="text" name="subject" id="subject" :value="old('subject')" placeholder="e.g. Important Update from Preshak" class="mt-1 block w-full" />
                </div>

                <!-- Message Body -->
                <div>
                    <x-input-label for="body" value="Message Body *" />
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-2 mt-1">Use <code class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 px-1 py-0.5 rounded">{name}</code> to dynamically insert the client's name.</p>
                    <textarea name="body" id="body" rows="6" required placeholder="Hello {name}, ..."
                              class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 shadow-sm sm:text-sm">{{ old('body') }}</textarea>
                    <x-input-error :messages="$errors->get('body')" class="mt-2" />
                </div>

                <!-- Submit Action -->
                <div class="pt-4 flex items-center justify-end border-t border-slate-100 dark:border-slate-700">
                    <button type="submit" :disabled="submitting" class="inline-flex items-center px-6 py-2.5 bg-accent-600 text-white rounded-xl text-sm font-bold tracking-wide hover:bg-accent-700 focus:ring-2 focus:ring-accent-500/50 transition-colors shadow-sm disabled:opacity-60 disabled:cursor-not-allowed"
                            onclick="return confirm('Are you sure you want to send this broadcast to the entire group? This action cannot be undone.')">
                        <span x-text="submitting ? 'Sending...' : 'Send Broadcast Now'">Send Broadcast Now</span>
                    </button>
                </div>
            </form>
        </x-section-card>
    </div>
</x-app-layout>
