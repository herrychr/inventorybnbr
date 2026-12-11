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
                <form method="POST" action="{{ route('items.destroy', $item['item_code']) }}" onsubmit="return confirm('Hapus barang ini? Data barang akan dihapus dari daftar (soft delete).')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-secondary text-rose-600 hover:border-rose-200 hover:bg-rose-50">
                        <x-icon name="trash" class="h-4 w-4" />
                        Hapus
                    </button>
                </form>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-[11px] leading-5 text-emerald-800">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Perubahan disimpan ke database. Kode barang tetap immutable agar stiker fisik tetap sinkron.</p>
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
            'isEdit' => true,
        ])
    </div>
@endsection
