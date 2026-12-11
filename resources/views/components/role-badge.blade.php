@props(['role' => 'staff'])

@php
    $map = [
        'admin' => ['navy', 'Admin'],
        'finance' => ['violet', 'Finance'],
        'staff' => ['sky', 'Staff'],
    ];

    [$tone, $label] = $map[$role] ?? ['slate', ucfirst($role)];
@endphp

<x-badge :tone="$tone">{{ $label }}</x-badge>
