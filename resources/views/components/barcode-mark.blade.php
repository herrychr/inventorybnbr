@props(['code' => 'ITEM', 'class' => 'w-full', 'showText' => true])

@php
    $src = \App\Support\LabelCode::barcodeDataUri((string) $code);
    $classes = $attributes->get('class', $class);
@endphp

<div {{ $attributes->except('class')->merge(['class' => 'barcode-mark '.$classes]) }}>
    <img src="{{ $src }}" alt="Barcode {{ $code }}" class="h-10 w-full object-contain">
    @if ($showText)
        <p class="mt-1 truncate text-center font-mono text-[8px] font-semibold tracking-[0.18em] text-slate-900">{{ $code }}</p>
    @endif
</div>
