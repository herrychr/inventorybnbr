@extends('layouts.app')

@section('title', 'Edit Barang')
@section('topbar-title', 'Edit Barang')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-page-header
            eyebrow="Edit barang"
            title="Edit {{ $item['name'] }}"
            subtitle="Perbarui data barang. Kode {{ $item['item_code'] }} tidak dapat diubah agar stiker tetap sinkron."
        >
            <x-slot:actions>
                <a href="{{ route('items.show', $item['item_code']) }}" class="btn btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke Detail
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] leading-5 text-amber-800">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Perubahan pada halaman ini hanya simulasi. Penyimpanan data aktif di Fase 2.</p>
        </div>

        @include('items._form', [
            'item' => $item,
            'categories' => $categories,
            'rooms' => $rooms,
            'locations' => $locations,
            'isEdit' => true,
        ])
    </div>
@endsection
