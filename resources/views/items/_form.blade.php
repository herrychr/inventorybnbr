@php
    $formData = [
        'type' => old('item_type', $item['item_type'] ?? 'asset'),
        'item_code' => $item['item_code'] ?? '',
        'category_id' => old('category_id', $item['category_id'] ?? ''),
        'location_id' => old('location_id', $item['location_id'] ?? ''),
        'room_id' => old('room_id', $item['room_id'] ?? ''),
        'purchase_date' => old('purchase_date', $item['purchase_date'] ?? ''),
        'price' => old('price', $item['price'] ?? 0),
        'useful_life_months' => old('useful_life_months', $item['useful_life_months'] ?? 0),
        'salvage_value' => old('salvage_value', $item['salvage_value'] ?? 0),
        'categories' => $categories,
        'locations' => $locations,
        'rooms' => $rooms,
    ];
@endphp

<script type="application/json" id="item-form-data">@json($formData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

<form
    x-data="itemForm(JSON.parse(document.getElementById('item-form-data').textContent))"
    method="POST"
    action="{{ $isEdit ? route('items.update', $item['item_code']) : route('items.store') }}"
    class="grid gap-5 xl:grid-cols-3"
>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="space-y-5 xl:col-span-2">
        {{-- Identitas --}}
        <div class="card p-5 sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-navy-50 text-navy-700">
                    <x-icon name="tag" class="h-4 w-4" />
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Identitas Barang</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Informasi utama yang tampil pada daftar dan label.</p>
                </div>
            </div>

            <div class="grid gap-4">
                <div>
                    <span class="label">Tipe Barang</span>
                    <div class="grid grid-cols-2 gap-2">
                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition"
                            :class="type === 'asset' ? 'border-emerald-500 bg-emerald-50/60 ring-1 ring-emerald-500' : 'border-slate-200 bg-white hover:border-slate-300'"
                        >
                            <input type="radio" name="item_type" value="asset" x-model="type" class="sr-only">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg" :class="type === 'asset' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500'">
                                <x-icon name="box" class="h-4 w-4" />
                            </span>
                            <span>
                                <span class="block text-xs font-bold text-slate-900">Asset</span>
                                <span class="mt-0.5 block text-[10px] leading-4 text-slate-500">1 baris per unit fisik, dengan penyusutan.</span>
                            </span>
                        </label>

                        <label
                            class="flex cursor-pointer items-start gap-3 rounded-xl border p-3.5 transition"
                            :class="type === 'consumable' ? 'border-emerald-500 bg-emerald-50/60 ring-1 ring-emerald-500' : 'border-slate-200 bg-white hover:border-slate-300'"
                        >
                            <input type="radio" name="item_type" value="consumable" x-model="type" class="sr-only">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg" :class="type === 'consumable' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500'">
                                <x-icon name="tag" class="h-4 w-4" />
                            </span>
                            <span>
                                <span class="block text-xs font-bold text-slate-900">Consumable</span>
                                <span class="mt-0.5 block text-[10px] leading-4 text-slate-500">Barang habis pakai dengan stok minimum.</span>
                            </span>
                        </label>
                    </div>
                    @error('item_type')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="item_code">Kode Barang</label>
                        <input id="item_code" type="text" readonly :value="codePreview" class="input cursor-not-allowed bg-slate-50 font-mono text-xs font-semibold tracking-wide text-slate-600">
                        <p class="mt-1.5 text-[10px] leading-4 text-slate-400">
                            {{ $isEdit ? 'Kode bersifat immutable agar stiker fisik tetap sinkron.' : 'Dibuat otomatis dari kode kategori + tahun + urutan saat disimpan.' }}
                        </p>
                    </div>

                    <div>
                        <label class="label" for="category_id">Kategori</label>
                        <select id="category_id" name="category_id" x-model="category_id" class="select" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['id'] }}">{{ $category['code'] }} · {{ $category['name'] }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="label" for="name">Nama Barang</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $item['name'] ?? '') }}" placeholder="Contoh: MacBook Pro 14 M3" class="input" required>
                    @error('name')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="serial_number">Serial Number <span class="normal-case text-slate-400">(opsional)</span></label>
                        <input id="serial_number" name="serial_number" type="text" value="{{ old('serial_number', $item['serial_number'] ?? '') }}" placeholder="Contoh: C02X9A1LMD6M" class="input font-mono text-xs">
                        @error('serial_number')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="label" for="item_condition">Kondisi</label>
                        <select id="item_condition" name="item_condition" class="select">
                            @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('item_condition', $item['item_condition'] ?? 'baik') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('item_condition')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="label" for="notes">Catatan <span class="normal-case text-slate-400">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Informasi tambahan mengenai kondisi atau penggunaan barang..." class="textarea">{{ old('notes', $item['notes'] ?? '') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Penempatan --}}
        <div class="card p-5 sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="map-pin" class="h-4 w-4" />
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Penempatan</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Tentukan lokasi dan ruangan tempat barang berada.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="location_id">Lokasi</label>
                    <select id="location_id" name="location_id" x-model="location_id" @change="room_id = ''" class="select">
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location['id'] }}">{{ $location['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label" for="room_id">Ruangan</label>
                    <select id="room_id" name="room_id" x-model="room_id" class="select">
                        <option value="">Belum ditempatkan</option>
                        <template x-for="room in filteredRooms" :key="room.id">
                            <option :value="room.id" x-text="room.name + (room.floor ? ' · ' + room.floor : '')"></option>
                        </template>
                    </select>
                    <p class="mt-1.5 text-[10px] text-slate-400">Pilih lokasi terlebih dahulu untuk memfilter daftar ruangan.</p>
                    @error('room_id')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Asset fields --}}
        <div x-show="type === 'asset'" x-cloak class="card p-5 sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <x-icon name="currency" class="h-4 w-4" />
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Pembelian &amp; Penyusutan</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Metode straight line. Perhitungan resmi diterapkan di Fase 4.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label" for="purchase_date">Tanggal Pembelian</label>
                    <input id="purchase_date" name="purchase_date" type="date" x-model="purchase_date" class="input">
                    @error('purchase_date')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="price">Harga Perolehan (Rp)</label>
                    <input id="price" name="price" type="number" min="0" step="1000" x-model.number="price" class="input tabular-nums">
                    @error('price')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="useful_life_months">Umur Ekonomis (bulan)</label>
                    <input id="useful_life_months" name="useful_life_months" type="number" min="0" step="1" x-model.number="useful_life_months" class="input tabular-nums">
                    @error('useful_life_months')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="salvage_value">Nilai Residu (Rp)</label>
                    <input id="salvage_value" name="salvage_value" type="number" min="0" step="1000" x-model.number="salvage_value" class="input tabular-nums">
                    @error('salvage_value')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="depreciation_method">Metode Penyusutan</label>
                    <select id="depreciation_method" name="depreciation_method" class="select">
                        <option value="straight_line" @selected(old('depreciation_method', $item['depreciation_method'] ?? 'straight_line') === 'straight_line')>Straight Line</option>
                        <option value="none" @selected(old('depreciation_method', $item['depreciation_method'] ?? '') === 'none')>Tanpa Penyusutan</option>
                    </select>
                    @error('depreciation_method')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <p x-cloak x-show="Number(salvage_value) > Number(price)" class="mt-3 flex items-start gap-2 rounded-lg bg-rose-50 p-3 text-[11px] leading-5 text-rose-700">
                <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
                Nilai residu tidak boleh lebih besar dari harga perolehan.
            </p>
        </div>

        {{-- Consumable fields --}}
        <div x-show="type === 'consumable'" x-cloak class="card p-5 sm:p-6">
            <div class="mb-5 flex items-start gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="tag" class="h-4 w-4" />
                </span>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Stok &amp; Pembelian</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Consumable dicatat per kuantitas, bukan per unit fisik.</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="label" for="stock">Stok Saat Ini</label>
                    <input id="stock" name="stock" type="number" min="0" value="{{ old('stock', $item['stock'] ?? 0) }}" class="input tabular-nums">
                    @error('stock')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="min_stock">Stok Minimum</label>
                    <input id="min_stock" name="min_stock" type="number" min="0" value="{{ old('min_stock', $item['min_stock'] ?? 0) }}" class="input tabular-nums">
                    @error('min_stock')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="unit">Satuan</label>
                    <input id="unit" name="unit" type="text" value="{{ old('unit', $item['unit'] ?? 'Unit') }}" placeholder="Rim / Pcs / Pack" class="input">
                    @error('unit')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="consumable_purchase_date">Tanggal Pembelian</label>
                    <input id="consumable_purchase_date" type="date" x-model="purchase_date" class="input">
                </div>
                <div>
                    <label class="label" for="consumable_price">Harga Satuan (Rp)</label>
                    <input id="consumable_price" type="number" min="0" step="500" x-model.number="price" class="input tabular-nums">
                </div>
            </div>
        </div>
    </div>

    {{-- Summary / actions --}}
    <div class="space-y-5">
        <div class="card p-5 xl:sticky xl:top-24">
            <div class="flex items-center gap-2 text-slate-400">
                <x-icon name="sparkles" class="h-4 w-4 text-emerald-500" />
                <span class="text-[10px] font-semibold uppercase tracking-[0.16em]">Ringkasan Barang</span>
            </div>

            <div class="mt-4 space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs text-slate-500">Kode barang</span>
                    <span class="font-mono text-[11px] font-bold tracking-wide text-slate-900" x-text="codePreview"></span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs text-slate-500">Tipe</span>
                    <span class="text-xs font-semibold text-slate-900" x-text="type === 'asset' ? 'Asset' : 'Consumable'"></span>
                </div>

                <template x-if="type === 'asset'">
                    <div class="space-y-3 border-t border-slate-100 pt-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-slate-500">Penyusutan / bulan</span>
                            <span class="text-xs font-semibold tabular-nums text-slate-900" x-text="formatRupiah(monthlyDepreciation)"></span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-slate-500">Nilai buku estimasi</span>
                            <span class="text-xs font-bold tabular-nums text-emerald-600" x-text="formatRupiah(bookValue)"></span>
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between text-[10px] text-slate-400">
                                <span>Penyusutan berjalan</span>
                                <span x-text="Math.round(depreciationPercent) + '%'"></span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-emerald-500" :style="'width: ' + depreciationPercent + '%'"></div>
                            </div>
                        </div>
                        <p class="text-[10px] leading-5 text-slate-400">Estimasi sisi klien memakai straight line dan tanggal hari ini. Perhitungan resmi mengikuti DepreciationService pada Fase 4.</p>
                    </div>
                </template>

                <template x-if="type === 'consumable'">
                    <div class="space-y-3 border-t border-slate-100 pt-3">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs text-slate-500">Kategori</span>
                            <span class="text-xs font-semibold text-slate-900" x-text="categoryCode"></span>
                        </div>
                        <p class="rounded-lg bg-amber-50 p-3 text-[10px] leading-5 text-amber-800">Consumable tidak memiliki nilai penyusutan. Peringatan stok muncul saat stok &le; minimum.</p>
                    </div>
                </template>
            </div>

            <div class="mt-5 space-y-2 border-t border-slate-100 pt-4">
                <button type="submit" class="btn btn-primary w-full">
                    <x-icon name="check" class="h-4 w-4" />
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}
                </button>
                <a href="{{ $isEdit ? route('items.show', $item['item_code']) : route('items.index') }}" class="btn btn-secondary w-full">Batal</a>
                <p class="pt-1 text-center text-[10px] leading-4 text-slate-400">Data disimpan ke database. Kode barang dibuat otomatis saat barang baru disimpan.</p>
            </div>
        </div>

        <div class="card p-5">
            <h3 class="text-xs font-bold text-slate-900">Tips pengisian</h3>
            <ul class="mt-3 space-y-2 text-[11px] leading-5 text-slate-500">
                <li class="flex gap-2"><span class="text-emerald-500">•</span> Kode barang tidak dapat diubah setelah disimpan agar stiker tetap sinkron.</li>
                <li class="flex gap-2"><span class="text-emerald-500">•</span> Isi umur ekonomis dan nilai residu untuk aset yang disusutkan.</li>
                <li class="flex gap-2"><span class="text-emerald-500">•</span> Consumable cukup mencatat stok, satuan, dan stok minimum.</li>
            </ul>
        </div>
    </div>
</form>
