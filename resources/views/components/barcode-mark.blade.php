@props(['code' => 'ITEM', 'class' => 'w-full', 'showText' => true])

@php
    $seed = crc32((string) $code) + 7919;
    $random = function () use (&$seed) {
        $seed = (int) ((1103515245 * $seed + 12345) % 2147483648);

        return $seed / 2147483648;
    };

    $bars = '';
    $x = 0;

    for ($index = 0; $index < 54; $index++) {
        $width = 1 + (int) floor($random() * 3);

        if ($index % 2 === 0) {
            $bars .= '<rect x="'.$x.'" y="5" width="'.$width.'" height="38"/>';
        }

        $x += $width;
    }
@endphp

<div class="{{ $class }}">
    <svg viewBox="0 0 {{ $x + 4 }} 48" preserveAspectRatio="none" class="h-10 w-full" role="img" aria-label="Barcode prototipe untuk {{ $code }}">
        <rect width="{{ $x + 4 }}" height="48" fill="#ffffff" />
        <g fill="#0b1b33" shape-rendering="crispEdges" transform="translate(2,0)">{!! $bars !!}</g>
    </svg>

    @if ($showText)
        <p class="mt-1 truncate text-center font-mono text-[8px] font-semibold tracking-[0.18em] text-slate-900">{{ $code }}</p>
    @endif
</div>
