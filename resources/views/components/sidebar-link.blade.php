@props(['active', 'icon', 'label', 'href'])

@php
$classes = $active
            ? 'flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group bg-accent-50/80 dark:bg-accent-500/10 text-accent-700 dark:text-accent-400 font-medium shadow-sm ring-1 ring-accent-500/20'
            : 'flex items-center px-3 py-2.5 rounded-xl transition-all duration-200 group text-slate-500 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 hover:text-slate-900 dark:hover:text-slate-200 font-medium';

$iconClasses = $active
                ? 'text-accent-600 dark:text-accent-400'
                : 'text-slate-400 dark:text-slate-500 group-hover:text-slate-600 dark:group-hover:text-slate-400';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} 
   x-data 
   x-tooltip.placement.right.delay.50="sidebarCollapsed && !sidebarOpen ? '{{ $label }}' : ''">
    
    <div class="flex-shrink-0 w-6 h-6 flex items-center justify-center transition-colors {{ $iconClasses }}"
         :class="{'mx-auto': sidebarCollapsed && !sidebarOpen}">
        <x-icon :name="$icon" class="w-5 h-5" :stroke-width="1.75" />
    </div>

    <span class="ml-3 font-sans truncate transition-opacity duration-200"
          x-show="!sidebarCollapsed || sidebarOpen"
          style="display: block;">
        {{ $label }}
    </span>
</a>
