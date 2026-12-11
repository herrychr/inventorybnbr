@props(['condition' => 'baik'])

@php
    $map = [
        'baik' => ['emerald', 'Baik'],
        'rusak_ringan' => ['amber', 'Rusak Ringan'],
        'rusak_berat' => ['orange', 'Rusak Berat'],
        'hilang' => ['rose', 'Hilang'],
    ];

    [$tone, $label] = $map[$condition] ?? ['slate', condition_label($condition)];
@endphp

<x-badge :tone="$tone">
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $label }}
</x-badge>
