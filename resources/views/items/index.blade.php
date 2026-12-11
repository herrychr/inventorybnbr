@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('topbar-title', 'Daftar Barang')

@section('content')
    <div x-data="{ selected: [] }">
        <x-page-header
            eyebrow="Manajemen barang"
            title="Daftar Barang"
            subtitle="Aset tetap dan barang habis pakai. Filter berdasarkan kategori, ruangan, tipe, atau kondisi."
        >
            <x-slot:actions>
                <a href="{{ route('items.create') }}" x-show="$store.demo.can('items.create')" x-cloak class="btn btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Barang
                </a>
                <a href="{{ route('labels.index') }}" x-show="$store.demo.can('labels')" x-cloak class="btn btn-secondary">
                    <x-icon name="printer" class="h-4 w-4" />
                    Cetak Label
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="card mb-4 p-4">
            <form method="GET" action="{{ route('items.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="q" class="label">Pencarian</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama, kode, atau serial..." class="input pl-9">
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="category" class="label">Kategori</label>
                    <select id="category" name="category" class="select">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category['id'] }}" @selected((string) ($filters['category'] ?? '') === (string) $category['id'])>{{ $category['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="room" class="label">Ruangan</label>
                    <select id="room" name="room" class="select">
                        <option value="">Semua</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room['id'] }}" @selected((string) ($filters['room'] ?? '') === (string) $room['id'])>{{ $room['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="type" class="label">Tipe</label>
                    <select id="type" name="type" class="select">
                        <option value="">Semua</option>
                        <option value="asset" @selected(($filters['type'] ?? '') === 'asset')>Asset</option>
                        <option value="consumable" @selected(($filters['type'] ?? '') === 'consumable')>Consumable</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="condition" class="label">Kondisi</label>
                    <select id="condition" name="condition" class="select">
                        <option value="">Semua</option>
                        <option value="baik" @selected(($filters['condition'] ?? '') === 'baik')>Baik</option>
                        <option value="rusak_ringan" @selected(($filters['condition'] ?? '') === 'rusak_ringan')>Rusak Ringan</option>
                        <option value="rusak_berat" @selected(($filters['condition'] ?? '') === 'rusak_berat')>Rusak Berat</option>
                        <option value="hilang" @selected(($filters['condition'] ?? '') === 'hilang')>Hilang</option>
                    </select>
                </div>

                <div class="flex flex-wrap items-end gap-2 md:col-span-12">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="filter" class="h-4 w-4" />
                        Terapkan Filter
                    </button>
                    <a href="{{ route('items.index') }}" class="btn btn-ghost">Reset</a>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                        <input
                            type="checkbox"
                            name="low_stock"
                            value="1"
                            @checked(! empty($filters['low_stock']))
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                        >
                        Hanya stok menipis
                    </label>
                    <span class="ml-auto text-xs text-slate-400">{{ angka($resultCount) }} barang ditemukan</span>
                </div>
            </form>
        </div>

        <div class="mb-3 flex items-center justify-between gap-3">
            <p class="inline-flex items-center gap-2 text-xs text-slate-500">
                <x-icon name="eye" class="h-4 w-4 text-slate-400" />
                <span x-show="$store.demo.can('items.create')" x-cloak>Mode admin · input dan edit aktif</span>
                <span x-show="! $store.demo.can('items.create')" x-cloak>Mode read-only · aksi edit disembunyikan sesuai peran</span>
            </p>

            <p class="hidden text-xs text-slate-400 md:block">Centang barang untuk batch print label.</p>
        </div>

        @if ($items->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="search"
                    title="Barang tidak ditemukan"
                    description="Coba ubah kata kunci atau reset filter untuk melihat seluruh data barang."
                >
                    <x-slot:action>
                        <a href="{{ route('items.index') }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            {{-- Desktop table --}}
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="w-12 py-3 pl-5 pr-2">
                                    <input
                                        type="checkbox"
                                        class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                        aria-label="Pilih semua barang di halaman ini"
                                        :checked="selected.length === {{ $items->count() }} && {{ $items->count() }} > 0"
                                        @change="$event.target.checked ? selected = Array.from($root.querySelectorAll('[data-item-checkbox]')).map(el => el.value) : selected = []"
                                    >
                                </th>
                                <th class="table-th">Barang</th>
                                <th class="table-th">Kategori</th>
                                <th class="table-th">Ruangan</th>
                                <th class="table-th">Tipe</th>
                                <th class="table-th">Kondisi / Stok</th>
                                <th class="table-th text-right">Harga</th>
                                <th class="table-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($items as $item)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="py-3.5 pl-5 pr-2">
                                        <input
                                            type="checkbox"
                                            value="{{ $item['item_code'] }}"
                                            data-item-checkbox
                                            x-model="selected"
                                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                            aria-label="Pilih {{ $item['name'] }}"
                                        >
                                    </td>
                                    <td class="table-td">
                                        <a href="{{ route('items.show', $item['item_code']) }}" class="block max-w-[260px]">
                                            <span class="block truncate text-sm font-semibold text-slate-900 hover:text-emerald-700">{{ $item['name'] }}</span>
                                            <span class="mt-0.5 block truncate font-mono text-[10px] tracking-wide text-slate-400">{{ $item['item_code'] }}@if ($item['serial_number']) · {{ $item['serial_number'] }}@endif</span>
                                        </a>
                                    </td>
                                    <td class="table-td">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[9px] font-bold text-slate-500">{{ $item['category_code'] }}</span>
                                            <span class="text-xs text-slate-600">{{ $item['category_name'] }}</span>
                                        </span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block text-xs font-medium text-slate-700">{{ $item['room_name'] }}</span>
                                        <span class="mt-0.5 block text-[10px] text-slate-400">{{ $item['location_name'] }}</span>
                                    </td>
                                    <td class="table-td">
                                        <x-badge :tone="$item['item_type'] === 'asset' ? 'navy' : 'emerald'">{{ item_type_label($item['item_type']) }}</x-badge>
                                    </td>
                                    <td class="table-td">
                                        @if ($item['item_type'] === 'asset')
                                            <x-condition-badge :condition="$item['item_condition']" />
                                        @else
                                            <x-badge :tone="$item['is_low_stock'] ? 'amber' : 'emerald'">{{ $item['stock'] }} {{ $item['unit'] }}</x-badge>
                                            <span class="mt-1 block text-[10px] text-slate-400">min. {{ $item['min_stock'] }}</span>
                                        @endif
                                    </td>
                                    <td class="table-td text-right">
                                        <span class="block text-xs font-semibold tabular-nums text-slate-700">{{ rupiah($item['price']) }}</span>
                                        @if ($item['book_value'] !== null)
                                            <span class="mt-0.5 block text-[10px] text-slate-400">buku {{ rupiah($item['book_value']) }}</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('items.show', $item['item_code']) }}" class="icon-btn h-8 w-8" aria-label="Lihat {{ $item['name'] }}">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                            <a href="{{ route('items.edit', $item['item_code']) }}" x-show="$store.demo.can('items.edit')" x-cloak class="icon-btn h-8 w-8" aria-label="Edit {{ $item['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </a>
                                            <a href="{{ route('labels.index', ['items' => $item['item_code']]) }}" x-show="$store.demo.can('labels')" x-cloak class="icon-btn h-8 w-8" aria-label="Cetak label {{ $item['name'] }}">
                                                <x-icon name="printer" class="h-4 w-4" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-pagination-links :paginator="$items" />
            </div>

            {{-- Mobile cards --}}
            <div class="space-y-3 md:hidden">
                @foreach ($items as $item)
                    <a href="{{ route('items.show', $item['item_code']) }}" class="card block p-4 transition active:bg-slate-50">
                        <div class="flex items-start gap-3">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-slate-100 bg-white p-1.5">
                                <x-qr-mark :code="$item['item_code']" :payload="$item['scan_url']" class="h-full w-full" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $item['name'] }}</p>
                                    <x-badge :tone="$item['item_type'] === 'asset' ? 'navy' : 'emerald'">{{ item_type_label($item['item_type']) }}</x-badge>
                                </div>
                                <p class="mt-0.5 truncate font-mono text-[10px] tracking-wide text-slate-400">{{ $item['item_code'] }}</p>
                                <p class="mt-1 truncate text-[11px] text-slate-500">{{ $item['room_name'] }} · {{ $item['location_name'] }}</p>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            @if ($item['item_type'] === 'asset')
                                <x-condition-badge :condition="$item['item_condition']" />
                            @else
                                <x-badge :tone="$item['is_low_stock'] ? 'amber' : 'emerald'">{{ $item['stock'] }} {{ $item['unit'] }}</x-badge>
                            @endif

                            @if ($item['holder_name'])
                                <x-badge tone="sky">{{ $item['holder_name'] }}</x-badge>
                            @endif

                            @if ($item['in_service'])
                                <x-badge tone="rose">Service</x-badge>
                            @endif

                            <span class="ml-auto text-xs font-semibold tabular-nums text-slate-700">{{ rupiah($item['price']) }}</span>
                        </div>
                    </a>
                @endforeach

                <div class="card overflow-hidden">
                    <x-pagination-links :paginator="$items" />
                </div>
            </div>
        @endif

        {{-- Batch action bar (desktop) --}}
        <div
            x-cloak
            x-show="selected.length > 0"
            x-transition
            class="fixed bottom-6 left-1/2 z-40 hidden w-full max-w-xl -translate-x-1/2 items-center gap-3 rounded-2xl border border-slate-700/50 bg-navy-950 px-4 py-3 text-white shadow-pop md:flex"
        >
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500/15 text-xs font-bold text-emerald-300" x-text="selected.length"></span>
            <p class="flex-1 text-xs text-white/70">barang dipilih untuk batch print</p>
            <button type="button" class="text-xs font-semibold text-white/50 transition hover:text-white" @click="selected = []">Bersihkan</button>
            <button
                type="button"
                class="btn btn-primary h-9 px-3 text-xs"
                @click="window.location.href = '{{ route('labels.index') }}?items=' + encodeURIComponent(selected.join(','))"
            >
                <x-icon name="printer" class="h-4 w-4" />
                Cetak Label
            </button>
        </div>
    </div>
@endsection
