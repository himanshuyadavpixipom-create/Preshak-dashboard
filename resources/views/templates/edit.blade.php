<x-app-layout>
    <x-slot name="title">Edit Message Template</x-slot>
    <x-slot name="subtitle">Modify existing automated message content.</x-slot>

    <div class="mb-6">
        <a href="{{ route('templates.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Templates
        </a>
    </div>

    <div>
        <div>
            <div class="md:grid md:grid-cols-3 md:gap-6">
                <!-- Helper Sidebar -->
                <div class="md:col-span-1">
                    <div class="px-4 sm:px-0">
                        <h3 class="text-lg font-bold leading-6 text-slate-900 dark:text-white">Template Details</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Modify the channel and content for this message template.
                        </p>

                        <div class="mt-6 bg-slate-50 dark:bg-slate-800 p-5 rounded-2xl border border-slate-100 dark:border-slate-700 shadow-soft">
                            <h4 class="text-sm font-bold text-slate-800 dark:text-slate-200 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-accent-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Available Placeholders
                            </h4>
                            <ul class="text-sm text-slate-600 dark:text-slate-400 space-y-3">
                                @foreach($placeholders as $tag => $description)
                                    <li class="flex flex-col">
                                        <code class="font-mono text-xs font-bold text-accent-600 dark:text-accent-400 bg-accent-50 dark:bg-accent-900/20 px-2 py-1 rounded w-fit mb-1">{{ $tag }}</code>
                                        <span class="text-xs">{{ $description }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Form Area -->
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <form action="{{ route('templates.update', $template) }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true">
                        @csrf
                        @method('PUT')
                        <div class="shadow-soft sm:rounded-2xl sm:overflow-hidden border border-slate-100 dark:border-slate-700 bg-white dark:bg-slate-800 transition-colors">
                            <div class="px-4 py-5 space-y-6 sm:p-8">
                                
                                <!-- Basic Info -->
                                <div class="grid grid-cols-6 gap-6">
                                    <div class="col-span-6 sm:col-span-4">
                                        <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Template Name</label>
                                        <input type="text" name="name" id="name" value="{{ old('name', $template->name) }}" class="mt-1 block w-full shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" required>
                                        @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-6 sm:col-span-3">
                                        <label for="reminder_type" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Reminder Type</label>
                                        <select id="reminder_type" name="reminder_type" class="mt-1 block w-full py-2 px-3 shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" required>
                                            <option value="birthday" {{ old('reminder_type', $template->reminder_type) == 'birthday' ? 'selected' : '' }}>Birthday</option>
                                            <option value="anniversary" {{ old('reminder_type', $template->reminder_type) == 'anniversary' ? 'selected' : '' }}>Anniversary</option>
                                            <option value="premium_due" {{ old('reminder_type', $template->reminder_type) == 'premium_due' ? 'selected' : '' }}>Premium Due</option>
                                            <option value="custom" {{ old('reminder_type', $template->reminder_type) == 'custom' ? 'selected' : '' }}>Custom</option>
                                        </select>
                                        @error('reminder_type') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-6 sm:col-span-3">
                                        <label for="language" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Language</label>
                                        <select id="language" name="language" class="mt-1 block w-full py-2 px-3 shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" required>
                                            <option value="english" {{ old('language', $template->language) == 'english' ? 'selected' : '' }}>English</option>
                                            <option value="hindi" {{ old('language', $template->language) == 'hindi' ? 'selected' : '' }}>Hindi</option>
                                        </select>
                                        @error('language') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-6 sm:col-span-6">
                                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Channels</label>
                                        <p class="text-xs text-slate-500 mb-2">Checking additional channels will create separate templates for them.</p>
                                        <div class="flex items-center gap-6">
                                            <label class="flex items-center cursor-pointer">
                                                <input type="checkbox" name="channels[]" value="whatsapp" {{ (is_array(old('channels')) && in_array('whatsapp', old('channels'))) || (!old('channels') && $template->channel == 'whatsapp') ? 'checked' : '' }} class="rounded border-slate-300 text-accent-600 shadow-sm focus:ring-accent-500">
                                                <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">WhatsApp</span>
                                            </label>
                                            <label class="flex items-center cursor-pointer">
                                                <input type="checkbox" name="channels[]" value="sms" {{ (is_array(old('channels')) && in_array('sms', old('channels'))) || (!old('channels') && $template->channel == 'sms') ? 'checked' : '' }} class="rounded border-slate-300 text-accent-600 shadow-sm focus:ring-accent-500">
                                                <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">SMS</span>
                                            </label>
                                            <label class="flex items-center cursor-pointer">
                                                <input type="checkbox" name="channels[]" value="email" {{ (is_array(old('channels')) && in_array('email', old('channels'))) || (!old('channels') && $template->channel == 'email') ? 'checked' : '' }} class="rounded border-slate-300 text-accent-600 shadow-sm focus:ring-accent-500">
                                                <span class="ml-2 text-sm text-slate-700 dark:text-slate-300 font-medium">Email</span>
                                            </label>
                                        </div>
                                        @error('channels') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <!-- Content -->
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Subject (Email Only)</label>
                                    <input type="text" name="subject" id="subject" value="{{ old('subject', $template->subject) }}" class="mt-1 block w-full shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" placeholder="e.g. Happy Birthday @{{client_name}}!">
                                    @error('subject') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label for="body" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Message Body</label>
                                    <div class="mt-1">
                                        <textarea id="body" name="body" rows="6" class="mt-1 block w-full shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" placeholder="Write your message here..." required>{{ old('body', $template->body) }}</textarea>
                                    </div>
                                    @error('body') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <!-- Approved WhatsApp Template (Twilio Content SID / Meta Template Name) -->
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                                    <h3 class="text-sm font-medium text-slate-800 dark:text-slate-200 mb-4">Approved Provider Template (required for live Fast2SMS)</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                                        Required for messaging clients outside a 24-hour session — which is the normal case for proactive reminders. Leave blank only if you're just testing with free-form text.
                                    </p>

                                    <div class="grid grid-cols-1 gap-6">
                                        <div>
                                            <label for="provider_template_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Provider Template ID</label>
                                            <input type="text" name="provider_template_id" id="provider_template_id" value="{{ old('provider_template_id', $template->provider_template_id) }}" class="mt-1 block w-full shadow-sm sm:text-sm rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" placeholder="e.g. HXb5b62575... (Twilio) or happy_birthday (Meta)">
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">For WhatsApp, enter Twilio Content SID or Meta template name. For Fast2SMS SMS, enter the Message ID from Fast2SMS DLT Manager (not the 19-digit telecom template ID). Configure SMS and WhatsApp separately if their IDs differ.</p>
                                            @error('provider_template_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>

                                        <div>
                                            <label for="content_variables" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Content Variables (JSON)</label>
                                            <textarea id="content_variables" name="content_variables" rows="3" class="mt-1 block w-full shadow-sm sm:text-sm font-mono rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-900 dark:text-white focus:ring-accent-500 focus:border-accent-500 transition-colors" placeholder='{"1": "@{{client_name}}", "2": "@{{premium_due_date}}"}'>{{ old('content_variables', $template->content_variables) }}</textarea>
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Numbered JSON placeholders matching the approved template's variables in order (1, 2, ...). Fast2SMS uses the approved DLT text rather than the free-form body; keep the body in sync for logs and previews.</p>
                                            @error('content_variables') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Toggles -->
                                <div class="flex flex-col space-y-4 pt-4 border-t border-slate-100 dark:border-slate-700">
                                    <label class="flex items-center group cursor-pointer w-fit">
                                        <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $template->is_active) ? 'checked' : '' }} class="form-checkbox w-5 h-5 text-accent-600 border-slate-300 dark:border-slate-600 rounded focus:ring-accent-500 dark:bg-slate-900 transition-colors cursor-pointer">
                                        <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">Active Template</span>
                                    </label>

                                    <label class="flex items-center group cursor-pointer w-fit">
                                        <input id="is_default" name="is_default" type="checkbox" value="1" {{ old('is_default', $template->is_default) ? 'checked' : '' }} class="form-checkbox w-5 h-5 text-accent-600 border-slate-300 dark:border-slate-600 rounded focus:ring-accent-500 dark:bg-slate-900 transition-colors cursor-pointer">
                                        <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300 group-hover:text-slate-900 dark:group-hover:text-white transition-colors">Set as Default for this Type/Channel</span>
                                    </label>
                                </div>
                            </div>
                            <div class="px-4 py-4 bg-slate-50 dark:bg-slate-800/50 flex justify-end gap-3 sm:px-6 border-t border-slate-100 dark:border-slate-700">
                                <a href="{{ route('templates.index') }}" class="inline-flex justify-center items-center px-4 py-2 border border-slate-300 dark:border-slate-600 shadow-sm text-sm font-medium rounded-lg text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-all">
                                    Cancel
                                </a>
                                <button type="submit" :disabled="submitting" class="inline-flex justify-center items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-accent-600 hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-all disabled:opacity-60 disabled:cursor-not-allowed">
                                    <span x-text="submitting ? 'Updating...' : 'Update Template'">Update Template</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
