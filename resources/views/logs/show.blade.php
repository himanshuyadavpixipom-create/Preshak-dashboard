<x-app-layout>
    <x-slot name="title">Delivery Log Details</x-slot>
    <x-slot name="subtitle">Log #{{ $log->id }}</x-slot>

    <div class="mb-6">
        <a href="{{ route('logs.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 dark:text-slate-400 dark:hover:text-slate-200 transition-colors inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Logs
        </a>
    </div>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white dark:bg-slate-800 shadow-soft overflow-hidden rounded-2xl border border-slate-200/60 dark:border-slate-700/60">
            <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-bold text-slate-900 dark:text-white">
                        Log #{{ $log->id }}
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-slate-500 dark:text-slate-400">
                        Attempted on {{ $log->created_at->format('F j, Y g:i A') }}
                    </p>
                </div>
                <div>
                    @if($log->status === 'sent')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900 dark:text-emerald-200">
                            Sent successfully
                        </span>
                    @elseif($log->status === 'failed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                            Delivery failed
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200 capitalize">
                            {{ $log->status }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="border-t border-slate-100 dark:border-slate-700">
                <dl>
                    <div class="bg-slate-50/50 dark:bg-slate-900/40 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Recipient Client</dt>
                        <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 sm:mt-0 sm:col-span-2">
                            @if($log->reminder && $log->reminder->client)
                                <a href="{{ route('clients.show', $log->reminder->client) }}" class="text-accent-600 dark:text-accent-400 hover:underline">
                                    {{ $log->reminder->client->name }}
                                </a>
                            @else
                                Unknown / Deleted Client
                            @endif
                        </dd>
                    </div>
                    <div class="bg-white dark:bg-slate-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Destination</dt>
                        <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 sm:mt-0 sm:col-span-2">
                            {{ $log->recipient }} ({{ ucfirst($log->channel) }})
                        </dd>
                    </div>
                    <div class="bg-slate-50/50 dark:bg-slate-900/40 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Provider</dt>
                        <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 sm:mt-0 sm:col-span-2">
                            {{ class_basename($log->provider) }}
                            @if($log->provider_message_id)
                                <span class="ml-2 text-xs text-slate-500 dark:text-slate-400">(ID: {{ $log->provider_message_id }})</span>
                            @endif
                        </dd>
                    </div>
                    @if($log->subject)
                    <div class="bg-white dark:bg-slate-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Subject</dt>
                        <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 sm:mt-0 sm:col-span-2">
                            {{ $log->subject }}
                        </dd>
                    </div>
                    @endif
                    <div class="bg-slate-50/50 dark:bg-slate-900/40 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Message Payload</dt>
                        <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 sm:mt-0 sm:col-span-2 whitespace-pre-wrap bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-3 rounded-lg">{{ $log->body }}</dd>
                    </div>

                    @if($log->status === 'failed')
                    <div class="bg-red-50 dark:bg-red-900/30 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 border-t border-red-200 dark:border-red-800">
                        <dt class="text-sm font-medium text-red-800 dark:text-red-200">Failure Reason</dt>
                        <dd class="mt-1 text-sm text-red-900 dark:text-red-100 sm:mt-0 sm:col-span-2 whitespace-pre-wrap font-mono text-xs">{{ $log->failure_reason }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
