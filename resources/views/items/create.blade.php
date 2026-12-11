@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('topbar-title', 'Tambah Barang')

@section('content')
    <div class="mx-auto max-w-5xl">
        <x-page-header
            eyebrow="Input barang"
            title="Tambah Barang"
            subtitle="Lengkapi data barang. Kode barang dibuat otomatis saat data disimpan ke database."
        >
            <x-slot:actions>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[11px] leading-5 text-emerald-800">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Form terhubung ke database. Kode barang dihasilkan otomatis dari kode kategori, tahun, dan nomor urut.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-[11px] leading-5 text-rose-700">
                <p class="font-semibold">Periksa kembali isian formulir.</p>
                <ul class="mt-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('items._form', [
            'item' => $item,
            'categories' => $categories,
            'rooms' => $rooms,
            'locations' => $locations,
            'isEdit' => false,
        ])
    </div>
@endsection
