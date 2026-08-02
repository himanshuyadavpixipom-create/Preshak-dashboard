@props(['title', 'description', 'icon' => null, 'action' => null])

<div class="flex flex-col items-center justify-center text-center p-12 bg-slate-50/50 dark:bg-slate-900/30 rounded-2xl border-2 border-dashed border-slate-200/80 dark:border-slate-700/60">
    @if($icon)
        <div class="p-4 bg-white dark:bg-slate-800 shadow-sm ring-1 ring-slate-900/5 dark:ring-slate-700/50 rounded-2xl text-slate-400 dark:text-slate-500 mb-5">
            {!! $icon !!}
        </div>
    @endif
    <h3 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight">{{ $title }}</h3>
    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto leading-relaxed">{{ $description }}</p>
    @if($action)
        <div class="mt-6">
            {!! $action !!}
        </div>
    @endif
</div>
