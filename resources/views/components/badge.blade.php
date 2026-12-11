@props(['tone' => 'slate'])

@php
    $tones = [
        'slate' => 'bg-slate-100 text-slate-700',
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10',
        'amber' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/10',
        'orange' => 'bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-600/10',
        'rose' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/10',
        'sky' => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-600/10',
        'violet' => 'bg-violet-50 text-violet-700 ring-1 ring-inset ring-violet-600/10',
        'navy' => 'bg-navy-100 text-navy-800',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.($tones[$tone] ?? $tones['slate'])]) }}>
    {{ $slot }}
</span>
