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
                                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'room-edit-{{ $room['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $room['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            <form method="POST" action="{{ route('master.rooms.destroy', $room['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus ruangan ini? Barang di ruangan ini akan menjadi belum ditempatkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $room['name'] }}">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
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
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'room-edit-{{ $room['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $room['name'] }}">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </button>
                                <form method="POST" action="{{ route('master.rooms.destroy', $room['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus ruangan ini? Barang di ruangan ini akan menjadi belum ditempatkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $room['name'] }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3 text-[10px] text-slate-400">
                            <x-badge tone="navy">{{ $room['asset_count'] }} aset</x-badge>
                            <x-badge tone="slate">{{ $room['item_count'] }} barang</x-badge>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal
            name="room-form"
            title="Tambah Ruangan"
            subtitle="Ruangan harus terhubung ke salah satu lokasi."
            :auto-open="$errors->any() && old('_entity') === 'room'"
        >
            <form id="room-form" method="POST" action="{{ route('master.rooms.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="room">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="room_code">Kode Ruangan</label>
                        <input id="room_code" name="room_code" type="text" value="{{ old('room_code') }}" class="input font-mono text-xs uppercase" placeholder="HQ-03-IT" required>
                        @error('room_code')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="room_floor">Lantai</label>
                        <input id="room_floor" name="floor" type="text" value="{{ old('floor') }}" class="input" placeholder="Lantai 3">
                        @error('floor')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="room_name">Nama Ruangan</label>
                    <input id="room_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Contoh: Ruang IT" required>
                    @error('name')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="room_location">Lokasi</label>
                    <select id="room_location" name="location_id" class="select" required>
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location['id'] }}" @selected((string) old('location_id') === (string) $location['id'])>{{ $location['name'] }}</option>
                        @endforeach
                    </select>
                    @error('location_id')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="room_description">Deskripsi</label>
                    <textarea id="room_description" name="description" rows="2" class="textarea" placeholder="Keterangan singkat ruangan...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'room-form')">Batal</button>
                <button type="submit" form="room-form" class="btn btn-primary">Simpan Ruangan</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($rooms as $room)
            <x-modal
                name="room-edit-{{ $room['id'] }}"
                title="Edit {{ $room['name'] }}"
                subtitle="Perbarui data ruangan."
                :auto-open="$errors->any() && old('_entity') === 'room-'.$room['id']"
            >
                <form id="room-edit-form-{{ $room['id'] }}" method="POST" action="{{ route('master.rooms.update', $room['id']) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_entity" value="room-{{ $room['id'] }}">

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="room_code_{{ $room['id'] }}">Kode Ruangan</label>
                            <input id="room_code_{{ $room['id'] }}" name="room_code" type="text" value="{{ old('room_code', $room['room_code']) }}" class="input font-mono text-xs uppercase" required>
                            @error('room_code')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="room_floor_{{ $room['id'] }}">Lantai</label>
                            <input id="room_floor_{{ $room['id'] }}" name="floor" type="text" value="{{ old('floor', $room['floor']) }}" class="input">
                            @error('floor')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="room_name_{{ $room['id'] }}">Nama Ruangan</label>
                        <input id="room_name_{{ $room['id'] }}" name="name" type="text" value="{{ old('name', $room['name']) }}" class="input" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="room_location_{{ $room['id'] }}">Lokasi</label>
                        <select id="room_location_{{ $room['id'] }}" name="location_id" class="select" required>
                            @foreach ($locations as $location)
                                <option value="{{ $location['id'] }}" @selected((string) old('location_id', $room['location_id']) === (string) $location['id'])>{{ $location['name'] }}</option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="room_description_{{ $room['id'] }}">Deskripsi</label>
                        <textarea id="room_description_{{ $room['id'] }}" name="description" rows="2" class="textarea">{{ old('description', $room['description']) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'room-edit-{{ $room['id'] }}')">Batal</button>
                    <button type="submit" form="room-edit-form-{{ $room['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                </x-slot:footer>
            </x-modal>
        @endforeach
    </div>
@endsection
