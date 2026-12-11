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

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-[11px] leading-5 text-rose-700">
                <p class="font-semibold">Periksa kembali isian formulir.</p>
                <ul class="mt-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                                <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'location-edit-{{ $location['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $location['name'] }}">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </button>
                                <form method="POST" action="{{ route('master.locations.destroy', $location['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus lokasi ini? Ruangan di dalamnya akan ikut terhapus dan barang menjadi belum ditempatkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $location['name'] }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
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

        <x-modal
            name="location-form"
            title="Tambah Lokasi"
            subtitle="Lokasi menjadi induk dari ruangan dan penempatan barang."
            :auto-open="$errors->any() && old('_entity') === 'location'"
        >
            <form id="location-form" method="POST" action="{{ route('master.locations.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="location">

                <div>
                    <label class="label" for="location_name">Nama Lokasi</label>
                    <input id="location_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Contoh: Kantor Pusat Jakarta" required>
                    @error('name')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="location_address">Alamat</label>
                    <textarea id="location_address" name="address" rows="3" class="textarea" placeholder="Alamat lengkap lokasi...">{{ old('address') }}</textarea>
                    @error('address')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'location-form')">Batal</button>
                <button type="submit" form="location-form" class="btn btn-primary">Simpan Lokasi</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($locations as $location)
            <x-modal
                name="location-edit-{{ $location['id'] }}"
                title="Edit {{ $location['name'] }}"
                subtitle="Perbarui data lokasi."
                :auto-open="$errors->any() && old('_entity') === 'location-'.$location['id']"
            >
                <form id="location-edit-form-{{ $location['id'] }}" method="POST" action="{{ route('master.locations.update', $location['id']) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_entity" value="location-{{ $location['id'] }}">

                    <div>
                        <label class="label" for="location_name_{{ $location['id'] }}">Nama Lokasi</label>
                        <input id="location_name_{{ $location['id'] }}" name="name" type="text" value="{{ old('name', $location['name']) }}" class="input" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="location_address_{{ $location['id'] }}">Alamat</label>
                        <textarea id="location_address_{{ $location['id'] }}" name="address" rows="3" class="textarea">{{ old('address', $location['address']) }}</textarea>
                        @error('address')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'location-edit-{{ $location['id'] }}')">Batal</button>
                    <button type="submit" form="location-edit-form-{{ $location['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                </x-slot:footer>
            </x-modal>
        @endforeach
    </div>
@endsection
