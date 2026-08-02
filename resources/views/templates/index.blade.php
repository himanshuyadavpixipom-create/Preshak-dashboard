<x-app-layout>
    <x-slot name="title">Message Templates</x-slot>
    <x-slot name="subtitle">Manage your automated messaging content.</x-slot>

    <div class="mb-6 flex justify-end">
        <a href="{{ route('templates.create') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-accent-600 hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-all duration-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            New Template
        </a>
    </div>

    @if (session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if (session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-soft border border-slate-200/60 dark:border-slate-700/60 overflow-hidden">
        @if($templates->isEmpty())
            <x-empty-state
                title="No templates found"
                description="Create your first message template to automate SMS, WhatsApp, and email reminders for your clients."
            >
                <x-slot name="icon">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </x-slot>
                <x-slot name="action">
                    <a href="{{ route('templates.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-accent-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-accent-700 transition-all shadow-sm">
                        Create First Template
                    </a>
                </x-slot>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700/50">
                    <thead class="bg-slate-50/50 dark:bg-slate-800/50 sticky top-0 z-10">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Name & Status</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Channel</th>
                            <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Event Type</th>
                            <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-100 dark:divide-slate-700/50">
                        @foreach ($templates as $template)
                            <tr class="odd:bg-white even:bg-slate-50/40 dark:odd:bg-slate-800 dark:even:bg-slate-800/60 hover:bg-slate-100 dark:hover:bg-slate-700/30 transition-colors duration-150 group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center border {{ $template->is_active ? 'bg-accent-50 dark:bg-accent-500/10 border-accent-100 dark:border-accent-500/20 text-accent-600 dark:text-accent-400' : 'bg-slate-50 dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-400' }}">
                                            <span class="font-bold text-sm">{{ substr($template->name, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-slate-900 dark:text-white">
                                                {{ $template->name }}
                                                @if($template->is_default)
                                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-accent-100 text-accent-800 dark:bg-accent-900/50 dark:text-accent-300 uppercase tracking-wider">
                                                        Default
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                {{ $template->is_active ? 'Active' : 'Inactive' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600 capitalize">
                                        @if($template->channel == 'whatsapp')
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.388 0 12.038c0 2.128.553 4.205 1.603 6.035L.15 23.4l5.467-1.433c1.763.973 3.754 1.488 5.797 1.488 6.645 0 12.031-5.388 12.031-12.038C23.445 5.388 18.06 0 12.031 0zM17.47 16.59c-.233.655-1.344 1.258-1.854 1.342-.51.084-1.164.218-3.666-.816-3.033-1.253-4.992-4.34-5.143-4.542-.15-.202-1.229-1.635-1.229-3.118s.772-2.22 1.042-2.523c.27-.302.585-.378.78-.378.195 0 .39 0 .555.008.18.008.42-.067.645.47.24.57 1.155 2.81 1.26 3.03.105.22.18.47.03.77-.15.302-.225.488-.45.74-.225.253-.465.55-.675.755-.225.22-.465.455-.21.892.255.437 1.14 1.88 2.45 3.045 1.69 1.503 3.12 1.968 3.555 2.17.435.203.69.17.945-.118.255-.287 1.095-1.272 1.395-1.71.3-.437.6-.362 1.005-.21 4.05 1.503 1.95 2.41 1.95 2.41z"/></svg>
                                        @endif
                                        {{ $template->channel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 dark:text-slate-300 capitalize font-medium">
                                    {{ str_replace('_', ' ', $template->reminder_type) }}
                                    <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-brand2-50 text-brand2-700 dark:bg-brand2-500/10 dark:text-brand2-300">
                                        {{ $template->language === 'hindi' ? 'HI' : 'EN' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('templates.preview', $template) }}" class="text-slate-400 hover:text-accent-600 dark:hover:text-accent-400 transition-colors" title="Preview">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('templates.edit', $template) }}" class="text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('templates.destroy', $template) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this template?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-red-600 dark:hover:text-red-400 transition-colors" title="Delete">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-app-layout>
