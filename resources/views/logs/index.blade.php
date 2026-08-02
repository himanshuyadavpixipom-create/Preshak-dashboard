<x-app-layout>
    <x-slot name="title">Delivery Logs</x-slot>
    <x-slot name="subtitle">Track history of dispatched messages.</x-slot>

    <!-- Filter Form -->
    <div class="bg-white dark:bg-slate-800 shadow-soft rounded-2xl border border-slate-200/60 dark:border-slate-700/60 transition-colors mb-6 p-4">
        <form action="{{ route('logs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <x-input-label value="Recipient" class="text-xs" />
                <x-text-input type="text" name="recipient" value="{{ request('recipient') }}" placeholder="Phone or Email" class="mt-1 block w-full text-sm" />
            </div>
            <div>
                <x-input-label value="Channel" class="text-xs" />
                <select name="channel" class="mt-1 block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                    <option value="">All Channels</option>
                    <option value="whatsapp" {{ request('channel') == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                    <option value="sms" {{ request('channel') == 'sms' ? 'selected' : '' }}>SMS</option>
                    <option value="email" {{ request('channel') == 'email' ? 'selected' : '' }}>Email</option>
                </select>
            </div>
            <div>
                <x-input-label value="Status" class="text-xs" />
                <select name="status" class="mt-1 block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                    <option value="">All Statuses</option>
                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                </select>
            </div>
            <div>
                <x-input-label value="Date Range" class="text-xs" />
                <div class="flex items-center gap-2 mt-1">
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                    <span class="text-slate-500 dark:text-slate-400">-</span>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="block w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/50 text-slate-900 dark:text-white shadow-sm focus:border-accent-500 focus:ring-accent-500 sm:text-sm">
                </div>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-accent-600 border border-transparent rounded-xl py-2 px-4 inline-flex justify-center text-sm font-semibold text-white hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-colors">
                    Filter
                </button>
                <a href="{{ route('logs.index') }}" class="w-full bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-xl py-2 px-4 inline-flex justify-center text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-500 transition-colors">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-soft rounded-2xl border border-slate-200/60 dark:border-slate-700/60 transition-colors">
        @if($logs->isEmpty())
            <div class="p-6">
                <x-empty-state
                    title="No logs found"
                    description="No message deliveries have been attempted yet."
                >
                    <x-slot name="icon">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </x-slot>
                </x-empty-state>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                    <thead class="bg-slate-50 dark:bg-slate-900/50 sticky top-0 z-10">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Recipient</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Channel</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Provider / Error</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($logs as $log)
                            <tr class="odd:bg-white even:bg-slate-50/40 dark:odd:bg-slate-800 dark:even:bg-slate-800/60 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">
                                    {{ $log->created_at->format('M j, Y g:i A') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-900 dark:text-white">
                                        {{ $log->reminder ? ($log->reminder->client->name ?? 'Unknown') : 'Unknown' }}
                                    </div>
                                    <div class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ $log->recipient }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-300 capitalize">
                                        {{ $log->channel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($log->status === 'sent')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                                            Sent
                                        </span>
                                    @elseif($log->status === 'failed')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                                            Failed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200 capitalize">
                                            {{ $log->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">
                                    @if($log->status === 'failed')
                                        <span class="text-red-500" title="{{ $log->failure_reason }}">{{ Str::limit($log->failure_reason, 30) }}</span>
                                    @else
                                        <span class="text-xs" title="{{ $log->provider_message_id }}">ID: {{ Str::limit($log->provider_message_id ?? 'N/A', 15) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('logs.show', $log) }}" class="text-accent-600 dark:text-accent-400 hover:text-accent-900 dark:hover:text-accent-300">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100 dark:border-slate-700">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
