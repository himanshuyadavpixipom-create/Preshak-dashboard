@props(['title' => null, 'action' => null])

<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700/60 overflow-hidden transition-colors">
    @if($title)
        <div class="px-6 py-5 border-b border-slate-100/80 dark:border-slate-700/60 flex items-center justify-between bg-slate-50/30 dark:bg-slate-800/30">
            <h3 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">{{ $title }}</h3>
            @if($action)
                {!! $action !!}
            @endif
        </div>
    @endif
    <div class="p-6 sm:p-8">
        {{ $slot }}
    </div>
</div>
