@props([
    'label',
    'value',
    'icon' => 'box',
    'tone' => 'emerald',
    'hint' => null,
])

@php
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'navy' => 'bg-navy-50 text-navy-700',
        'amber' => 'bg-amber-50 text-amber-600',
        'rose' => 'bg-rose-50 text-rose-600',
        'sky' => 'bg-sky-50 text-sky-600',
        'violet' => 'bg-violet-50 text-violet-600',
    ];
@endphp

<div class="card p-5">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900 tabular-nums">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1.5 text-xs leading-5 text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl {{ $tones[$tone] ?? $tones['emerald'] }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>

    @isset($footer)
        <div class="mt-4 border-t border-slate-100 pt-3">
            {{ $footer }}
        </div>
    @endisset
</div>
