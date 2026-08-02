@props(['name', 'size' => 'md'])

@php
$hues = ['rose', 'amber', 'teal', 'indigo', 'violet', 'terracotta'];
$hue = $hues[crc32((string) $name) % count($hues)];

$initials = collect(explode(' ', preg_replace('/^(Dr|Mr|Mrs|Ms)\.?\s+/i', '', trim((string) $name))))
    ->filter()
    ->take(2)
    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
    ->implode('');

$sizes = [
    'sm' => 'h-8 w-8 text-xs',
    'md' => 'h-10 w-10 text-sm',
    'lg' => 'h-12 w-12 text-base',
];
$sizeClasses = $sizes[$size] ?? $sizes['md'];

$bgMap = [
    'rose' => 'bg-avatar-rose-100 dark:bg-avatar-rose-600/15',
    'amber' => 'bg-avatar-amber-100 dark:bg-avatar-amber-600/15',
    'teal' => 'bg-avatar-teal-100 dark:bg-avatar-teal-600/15',
    'indigo' => 'bg-avatar-indigo-100 dark:bg-avatar-indigo-600/15',
    'violet' => 'bg-avatar-violet-100 dark:bg-avatar-violet-600/15',
    'terracotta' => 'bg-avatar-terracotta-100 dark:bg-avatar-terracotta-600/15',
];
$textMap = [
    'rose' => 'text-avatar-rose-600',
    'amber' => 'text-avatar-amber-600',
    'teal' => 'text-avatar-teal-600',
    'indigo' => 'text-avatar-indigo-600',
    'violet' => 'text-avatar-violet-600',
    'terracotta' => 'text-avatar-terracotta-600',
];
@endphp

<div {{ $attributes->merge(['class' => "shrink-0 rounded-full flex items-center justify-center font-bold {$sizeClasses} {$bgMap[$hue]} {$textMap[$hue]}"]) }}>
    {{ $initials ?: '?' }}
</div>
