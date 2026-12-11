@extends('layouts.app')

@section('title', 'Master Lokasi')
@section('topbar-title', 'Master Lokasi')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Lokasi"
            subtitle="Gedung dan cabang tempat ruangan serta aset perusahaan berada."
        >
            <x-slot:actions>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'location-form')" x-show="$store.demo.can('master')" x-cloak>
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Lokasi
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-navy-50 text-navy-700"><x-icon name="building" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Total lokasi</p><p class="text-lg font-bold text-slate-900">{{ count($locations) }}</p></div>
            </div>
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><x-icon name="door" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Total ruangan</p><p class="text-lg font-bold text-slate-900">{{ collect($locations)->sum('room_count') }}</p></div>
            </div>
            <div class="card col-span-2 flex items-center gap-3 p-4 sm:col-span-1">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="box" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Total barang</p><p class="text-lg font-bold text-slate-900">{{ collect($locations)->sum('item_count') }}</p></div>
            </div>
        </div>

        @if (count($locations) === 0)
            <div class="card">
                <x-empty-state icon="building" title="Belum ada lokasi" description="Tambahkan lokasi pertama untuk mulai menata ruangan dan aset." />
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($locations as $location)
                    <div class="card p-5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-navy-950 text-white">
                                <x-icon name="building" class="h-5 w-5" />
                            </span>
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'location-form')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $location['name'] }}">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </button>
                                <button type="button" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" @click="$store.toast.push('Hapus lokasi hanya simulasi. Data tidak berubah.')" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $location['name'] }}">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <h2 class="mt-4 text-sm font-bold text-slate-900">{{ $location['name'] }}</h2>
                        <p class="mt-1 line-clamp-2 text-[11px] leading-5 text-slate-500">{{ $location['address'] }}</p>

                        <div class="mt-4 grid grid-cols-3 gap-2 rounded-xl bg-slate-50/80 p-3">
                            <div>
                                <p class="text-[9px] uppercase tracking-wider text-slate-400">Ruangan</p>
                                <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $location['room_count'] }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] uppercase tracking-wider text-slate-400">Barang</p>
                                <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $location['item_count'] }}</p>
                            </div>
                            <div>
                                <p class="text-[9px] uppercase tracking-wider text-slate-400">Aset</p>
                                <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $location['asset_count'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal name="location-form" title="Tambah / Edit Lokasi" subtitle="Contoh form master data pada Fase 1.">
            <form id="location-form" class="space-y-4" @submit.prevent="$dispatch('close-modal', 'location-form'); $store.toast.push('Mode Prototype - data lokasi tidak disimpan.')">
                <div>
                    <label class="label" for="location_name">Nama Lokasi</label>
                    <input id="location_name" type="text" class="input" placeholder="Contoh: Kantor Pusat Jakarta" required>
                </div>
                <div>
                    <label class="label" for="location_address">Alamat</label>
                    <textarea id="location_address" rows="3" class="textarea" placeholder="Alamat lengkap lokasi..."></textarea>
                </div>
                <p class="rounded-lg bg-slate-50 p-3 text-[10px] leading-5 text-slate-400">Validasi dan penyimpanan lokasi akan diimplementasikan pada Fase 2.</p>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'location-form')">Batal</button>
                <button type="submit" form="location-form" class="btn btn-primary">Simpan Lokasi</button>
            </x-slot:footer>
        </x-modal>
    </div>
@endsection
