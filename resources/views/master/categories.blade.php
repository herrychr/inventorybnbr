@extends('layouts.app')

@section('title', 'Master Kategori')
@section('topbar-title', 'Master Kategori')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Kategori"
            subtitle="Kode kategori dipakai sebagai prefix item_code, misalnya LPT-2026-0001."
        >
            <x-slot:actions>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'category-form')" x-show="$store.demo.can('master')" x-cloak>
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Kategori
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
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600"><x-icon name="category" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Kategori</p><p class="text-lg font-bold text-slate-900">{{ count($categories) }}</p></div>
            </div>
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-navy-50 text-navy-700"><x-icon name="box" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Aset</p><p class="text-lg font-bold text-slate-900">{{ collect($categories)->sum('asset_count') }}</p></div>
            </div>
            <div class="card col-span-2 flex items-center gap-3 p-4 sm:col-span-1">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="tag" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Consumable</p><p class="text-lg font-bold text-slate-900">{{ collect($categories)->sum('consumable_count') }}</p></div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($categories as $category)
                @php
                    $tone = match ($category['code']) {
                        'LPT' => 'bg-navy-950 text-white',
                        'MNT' => 'bg-sky-50 text-sky-600',
                        'MEB' => 'bg-violet-50 text-violet-600',
                        'ATK' => 'bg-amber-50 text-amber-600',
                        'ELK' => 'bg-rose-50 text-rose-600',
                        default => 'bg-emerald-50 text-emerald-600',
                    };
                @endphp
                <div class="card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl {{ $tone }}">
                                <x-icon name="category" class="h-5 w-5" />
                            </span>
                            <div>
                                <span class="inline-block rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[9px] font-bold tracking-wider text-slate-500">{{ $category['code'] }}</span>
                                <h2 class="mt-1 text-sm font-bold text-slate-900">{{ $category['name'] }}</h2>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'category-edit-{{ $category['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $category['name'] }}">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('master.categories.destroy', $category['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus kategori ini? Barang terkait akan menjadi tanpa kategori.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $category['name'] }}">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="mt-3 line-clamp-2 text-[11px] leading-5 text-slate-500">{{ $category['description'] }}</p>

                    <div class="mt-4 grid grid-cols-3 gap-2 rounded-xl bg-slate-50/80 p-3">
                        <div>
                            <p class="text-[9px] uppercase tracking-wider text-slate-400">Barang</p>
                            <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $category['item_count'] }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] uppercase tracking-wider text-slate-400">Aset</p>
                            <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $category['asset_count'] }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] uppercase tracking-wider text-slate-400">Consum.</p>
                            <p class="mt-0.5 text-sm font-bold tabular-nums text-slate-900">{{ $category['consumable_count'] }}</p>
                        </div>
                    </div>

                    @if ($category['book_value'] > 0)
                        <p class="mt-3 text-[10px] text-slate-400">Nilai buku: <span class="font-semibold text-slate-600">{{ rupiah($category['book_value']) }}</span></p>
                    @endif
                </div>
            @endforeach
        </div>

        <x-modal
            name="category-form"
            title="Tambah Kategori"
            subtitle="Kode kategori dipakai sebagai prefix kode barang."
            :auto-open="$errors->any() && old('_entity') === 'category'"
        >
            <form id="category-form" method="POST" action="{{ route('master.categories.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="category">

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label" for="category_code">Kode</label>
                        <input id="category_code" name="code" type="text" value="{{ old('code') }}" class="input font-mono text-xs uppercase" placeholder="LPT" required>
                        @error('code')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label" for="category_name">Nama Kategori</label>
                        <input id="category_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Laptop & Komputer" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="category_description">Deskripsi</label>
                    <textarea id="category_description" name="description" rows="3" class="textarea" placeholder="Jenis barang yang termasuk kategori ini...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'category-form')">Batal</button>
                <button type="submit" form="category-form" class="btn btn-primary">Simpan Kategori</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($categories as $category)
            <x-modal
                name="category-edit-{{ $category['id'] }}"
                title="Edit {{ $category['name'] }}"
                subtitle="Perbarui data kategori."
                :auto-open="$errors->any() && old('_entity') === 'category-'.$category['id']"
            >
                <form id="category-edit-form-{{ $category['id'] }}" method="POST" action="{{ route('master.categories.update', $category['id']) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_entity" value="category-{{ $category['id'] }}">

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="label" for="category_code_{{ $category['id'] }}">Kode</label>
                            <input id="category_code_{{ $category['id'] }}" name="code" type="text" value="{{ old('code', $category['code']) }}" class="input font-mono text-xs uppercase" required>
                            @error('code')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" for="category_name_{{ $category['id'] }}">Nama Kategori</label>
                            <input id="category_name_{{ $category['id'] }}" name="name" type="text" value="{{ old('name', $category['name']) }}" class="input" required>
                            @error('name')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="category_description_{{ $category['id'] }}">Deskripsi</label>
                        <textarea id="category_description_{{ $category['id'] }}" name="description" rows="3" class="textarea">{{ old('description', $category['description']) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'category-edit-{{ $category['id'] }}')">Batal</button>
                    <button type="submit" form="category-edit-form-{{ $category['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                </x-slot:footer>
            </x-modal>
        @endforeach
    </div>
@endsection
