@props(['code' => 'ITEM', 'class' => 'h-28 w-28', 'payload' => null, 'size' => 300])

@php
    $src = \App\Support\LabelCode::qrDataUri((string) ($payload ?? $code), (int) $size);
    $classes = $attributes->get('class', $class);
@endphp

<span {{ $attributes->except('class')->merge(['class' => 'qr-mark inline-block '.$classes]) }}>
    <img src="{{ $src }}" alt="QR {{ $code }}" class="h-full w-full object-contain">
</span>
