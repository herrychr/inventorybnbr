@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
])

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)
            <p class="mb-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-[28px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if (isset($actions) && ! $actions->isEmpty())
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endif
</div>
