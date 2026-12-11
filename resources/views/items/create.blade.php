@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('topbar-title', 'Tambah Barang')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-page-header
            eyebrow="Input barang"
            title="Tambah Barang"
            subtitle="Lengkapi data barang. Kode barang dibuat otomatis dan form ini belum menyimpan ke database."
        >
            <x-slot:actions>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] leading-5 text-amber-800">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Fase 1 adalah prototipe UI. Semua isian, validasi, dan tombol simpan bersifat demo dan tidak disimpan.</p>
        </div>

        @include('items._form', [
            'item' => $item,
            'categories' => $categories,
            'rooms' => $rooms,
            'locations' => $locations,
            'isEdit' => false,
        ])
    </div>
@endsection
