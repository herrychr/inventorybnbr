@extends('layouts.app')

@section('title', 'Master Ruangan')
@section('topbar-title', 'Master Ruangan')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Ruangan"
            subtitle="Ruangan terhubung ke lokasi dan menjadi posisi barang saat ini."
        >
            <x-slot:actions>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'room-form')" x-show="$store.demo.can('master')" x-cloak>
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Ruangan
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="card mb-4 p-4">
            <form method="GET" action="{{ route('master.rooms') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-xs">
                    <label for="location" class="label">Filter Lokasi</label>
                    <select id="location" name="location" class="select">
                        <option value="">Semua lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location['id'] }}" @selected((string) $locationId === (string) $location['id'])>{{ $location['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Terapkan
                </button>
                <a href="{{ route('master.rooms') }}" class="btn btn-ghost">Reset</a>
                <span class="text-xs text-slate-400 sm:ml-auto">{{ count($rooms) }} ruangan</span>
            </form>
        </div>

        @if (count($rooms) === 0)
            <div class="card">
                <x-empty-state icon="door" title="Tidak ada ruangan" description="Tidak ada ruangan pada lokasi yang dipilih.">
                    <x-slot:action>
                        <a href="{{ route('master.rooms') }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="table-th pl-5">Kode Ruangan</th>
                                <th class="table-th">Nama Ruangan</th>
                                <th class="table-th">Lantai</th>
                                <th class="table-th">Lokasi</th>
                                <th class="table-th text-right">Aset</th>
                                <th class="table-th text-right">Barang</th>
                                <th class="table-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rooms as $room)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="table-td pl-5 font-mono text-xs font-semibold text-slate-600">{{ $room['room_code'] }}</td>
                                    <td class="table-td">
                                        <span class="block text-sm font-semibold text-slate-900">{{ $room['name'] }}</span>
                                        <span class="mt-0.5 block max-w-xs truncate text-[10px] text-slate-400">{{ $room['description'] }}</span>
                                    </td>
                                    <td class="table-td text-xs">{{ $room['floor'] ?: '-' }}</td>
                                    <td class="table-td text-xs">{{ $room['location_name'] }}</td>
                                    <td class="table-td text-right text-xs font-semibold tabular-nums">{{ $room['asset_count'] }}</td>
                                    <td class="table-td text-right text-xs tabular-nums text-slate-500">{{ $room['item_count'] }}</td>
                                    <td class="table-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'room-form')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $room['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            <button type="button" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" @click="$store.toast.push('Hapus ruangan hanya simulasi. Data tidak berubah.')" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $room['name'] }}">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-3 md:hidden">
                @foreach ($rooms as $room)
                    <div class="card p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><x-icon name="door" class="h-5 w-5" /></span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $room['name'] }}</p>
                                    <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $room['room_code'] }} · {{ $room['floor'] ?: 'Lantai -' }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $room['location_name'] }}</p>
                                </div>
                            </div>
                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'room-form')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $room['name'] }}">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                        </div>
                        <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3 text-[10px] text-slate-400">
                            <x-badge tone="navy">{{ $room['asset_count'] }} aset</x-badge>
                            <x-badge tone="slate">{{ $room['item_count'] }} barang</x-badge>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal name="room-form" title="Tambah / Edit Ruangan" subtitle="Ruangan harus terhubung ke salah satu lokasi.">
            <form id="room-form" class="space-y-4" @submit.prevent="$dispatch('close-modal', 'room-form'); $store.toast.push('Mode Prototype - data ruangan tidak disimpan.')">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="room_code">Kode Ruangan</label>
                        <input id="room_code" type="text" class="input font-mono text-xs uppercase" placeholder="HQ-03-IT" required>
                    </div>
                    <div>
                        <label class="label" for="room_floor">Lantai</label>
                        <input id="room_floor" type="text" class="input" placeholder="Lantai 3">
                    </div>
                </div>
                <div>
                    <label class="label" for="room_name">Nama Ruangan</label>
                    <input id="room_name" type="text" class="input" placeholder="Contoh: Ruang IT" required>
                </div>
                <div>
                    <label class="label" for="room_location">Lokasi</label>
                    <select id="room_location" class="select" required>
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location['id'] }}">{{ $location['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="room_description">Deskripsi</label>
                    <textarea id="room_description" rows="2" class="textarea" placeholder="Keterangan singkat ruangan..."></textarea>
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'room-form')">Batal</button>
                <button type="submit" form="room-form" class="btn btn-primary">Simpan Ruangan</button>
            </x-slot:footer>
        </x-modal>
    </div>
@endsection
