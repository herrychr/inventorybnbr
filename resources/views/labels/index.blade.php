@extends('layouts.app')

@section('title', 'Cetak Label')
@section('topbar-title', 'Cetak Label')

@section('content')
    <script type="application/json" id="label-items-data">@json($items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
    <script type="application/json" id="label-preselected-data">@json($preselected, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

    <div x-data="labelPicker(JSON.parse(document.getElementById('label-items-data').textContent), JSON.parse(document.getElementById('label-preselected-data').textContent))">
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-[11px] leading-5 text-rose-700">
                <p class="font-semibold">Label belum dapat dicetak.</p>
                <ul class="mt-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-page-header
            eyebrow="Label & QR"
            title="Cetak Label"
            subtitle="Pilih barang, atur format kode, lalu cetak PDF stiker thermal 50×30mm atau A4 grid 3×8."
        >
            <x-slot:actions>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Daftar Barang
                </a>
                <button type="button" class="btn btn-primary" @click="printPdf()">
                    <x-icon name="printer" class="h-4 w-4" />
                    Cetak PDF
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="grid gap-5 xl:grid-cols-5">
            {{-- Picker --}}
            <div class="xl:col-span-2">
                <div class="card overflow-hidden xl:sticky xl:top-24">
                    <div class="border-b border-slate-100 px-4 py-4">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Pilih Barang</h2>
                                <p class="mt-0.5 text-[11px] text-slate-400">Single atau batch print</p>
                            </div>
                            <x-badge tone="emerald"><span x-text="selected.length"></span> dipilih</x-badge>
                        </div>

                        <div class="mt-3 grid grid-cols-[1fr_auto] gap-2">
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <input type="search" x-model="query" placeholder="Cari nama / kode / ruangan..." class="input h-10 pl-9 text-xs" aria-label="Cari barang untuk label">
                            </div>
                            <select x-model="typeFilter" class="select h-10 w-[112px] text-xs" aria-label="Filter tipe barang">
                                <option value="all">Semua tipe</option>
                                <option value="asset">Asset</option>
                                <option value="consumable">Consumable</option>
                            </select>
                        </div>

                        <div class="mt-3 flex items-center justify-between gap-2">
                            <label class="inline-flex cursor-pointer items-center gap-2 text-[11px] font-medium text-slate-500">
                                <input type="checkbox" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" :checked="allVisibleSelected" @change="toggleAllVisible()">
                                Pilih semua hasil
                            </label>
                            <button type="button" class="text-[11px] font-semibold text-slate-400 transition hover:text-rose-600" @click="clearSelection()">Bersihkan</button>
                        </div>
                    </div>

                    <div class="max-h-[540px] overflow-y-auto scrollbar-thin">
                        <template x-for="item in filteredItems" :key="item.code">
                            <label class="flex cursor-pointer items-center gap-3 border-b border-slate-50 px-4 py-3 transition hover:bg-slate-50/70">
                                <input type="checkbox" :value="item.code" x-model="selected" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-white p-1">
                                    <img :src="item.qr" alt="" class="h-full w-full object-contain">
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold text-slate-800" x-text="item.name"></span>
                                    <span class="mt-0.5 block truncate font-mono text-[9px] tracking-wide text-slate-400" x-text="item.code + ' · ' + item.room"></span>
                                </span>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[9px] font-semibold" :class="item.type === 'asset' ? 'bg-navy-100 text-navy-800' : 'bg-emerald-50 text-emerald-700'" x-text="item.type === 'asset' ? 'Asset' : 'Consumable'"></span>
                            </label>
                        </template>

                        <div x-cloak x-show="filteredItems.length === 0" class="px-4 py-10 text-center">
                            <x-icon name="search" class="mx-auto h-6 w-6 text-slate-300" />
                            <p class="mt-2 text-xs text-slate-400">Barang tidak ditemukan.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 border-t border-slate-100 px-4 py-3 text-[10px] text-slate-400">
                        <x-icon name="info" class="h-3.5 w-3.5 shrink-0" />
                        Pilihan batch dipakai untuk preview dan tombol cetak.
                    </div>
                </div>
            </div>

            {{-- Preview --}}
            <div class="space-y-5 xl:col-span-3">
                <div class="card overflow-hidden">
                    <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Preview Stiker</h2>
                            <p class="mt-0.5 text-[11px] text-slate-400">QR &amp; barcode asli · output PDF DomPDF</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <div class="flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                                <button type="button" class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition" :class="codeType === 'qr' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="codeType = 'qr'">
                                    <span class="inline-flex items-center gap-1"><x-icon name="qr-code" class="h-3.5 w-3.5" /> QR</span>
                                </button>
                                <button type="button" class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition" :class="codeType === 'barcode' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="codeType = 'barcode'">
                                    <span class="inline-flex items-center gap-1"><x-icon name="barcode" class="h-3.5 w-3.5" /> Barcode</span>
                                </button>
                            </div>

                            <div class="flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                                <button type="button" class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition" :class="paper === 'thermal' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="paper = 'thermal'">Thermal 50×30</button>
                                <button type="button" class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition" :class="paper === 'a4' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="paper = 'a4'">A4 Grid</button>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-100/70 p-4 sm:p-5">
                        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-slate-500">
                                    <input type="checkbox" x-model="showName" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    Nama barang
                                </label>
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] font-medium text-slate-500">
                                    <input type="checkbox" x-model="showRoom" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    Ruangan &amp; kategori
                                </label>
                            </div>
                            <p class="text-[10px] text-slate-400" x-text="paper === 'thermal' ? '50 × 30 mm · 1 stiker per halaman' : 'A4 portrait · grid 3 × 8 (24 stiker)'"></p>
                        </div>

                        <div x-show="selected.length === 0" x-cloak class="rounded-2xl border border-dashed border-slate-300 bg-white/70">
                            <x-empty-state icon="printer" title="Belum ada barang dipilih" description="Centang minimal satu barang pada panel kiri untuk melihat preview stiker." />
                        </div>

                        {{-- Thermal preview --}}
                        <div x-show="selected.length > 0 && paper === 'thermal'" class="print-area">
                            <div class="grid gap-3 sm:grid-cols-2">
                                <template x-for="item in selectedItems.slice(0, 6)" :key="item.code">
                                    <div class="sticker-thermal rounded-lg border border-dashed border-slate-300 bg-white p-2.5 shadow-sm">
                                        <div class="flex h-full items-center gap-2">
                                            <div x-show="codeType === 'qr'" class="h-12 w-12 shrink-0 rounded bg-white p-0.5">
                                                <img :src="item.qr" alt="" class="h-full w-full object-contain">
                                            </div>
                                            <div x-show="codeType === 'barcode'" class="w-[52%] shrink-0 rounded bg-white p-0.5">
                                                <img :src="item.barcode" alt="" class="h-9 w-full object-contain">
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[6px] font-bold uppercase tracking-[0.16em] text-slate-400">Inventori BNBR</p>
                                                <p class="mt-0.5 truncate font-mono text-[9px] font-bold tracking-wide text-navy-950" x-text="item.code"></p>
                                                <p x-show="showName" class="mt-0.5 truncate text-[8px] font-semibold leading-3 text-slate-700" x-text="item.name"></p>
                                                <p x-show="showRoom" class="mt-0.5 truncate text-[6px] leading-3 text-slate-400" x-text="item.room + ' · ' + item.category"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <p x-show="selected.length > 6" class="mt-3 text-center text-[10px] text-slate-400">Menampilkan 6 dari <span x-text="selected.length"></span> stiker. PDF batch mengikuti jumlah item terpilih.</p>
                        </div>

                        {{-- A4 preview --}}
                        <div x-show="selected.length > 0 && paper === 'a4'" x-cloak class="print-area">
                            <div class="print-a4 a4-sheet mx-auto w-full max-w-[620px] overflow-hidden rounded-sm border border-slate-200 bg-white shadow-lg">
                                <div class="a4-grid">
                                    <template x-for="(cell, index) in a4Cells" :key="index">
                                        <div class="min-w-0 overflow-hidden rounded-[2px] border border-dashed border-slate-300 p-1">
                                            <template x-if="cell">
                                                <div class="flex h-full items-center gap-1">
                                                    <div x-show="codeType === 'qr'" class="h-7 w-7 shrink-0">
                                                        <img :src="cell.qr" alt="" class="h-full w-full object-contain">
                                                    </div>
                                                    <div x-show="codeType === 'barcode'" class="w-[48%] shrink-0">
                                                        <img :src="cell.barcode" alt="" class="h-5 w-full object-contain">
                                                    </div>
                                                    <div class="min-w-0 flex-1">
                                                        <p class="truncate font-mono text-[5.5px] font-bold leading-none text-navy-950" x-text="cell.code"></p>
                                                        <p x-show="showName" class="truncate text-[5px] leading-none text-slate-600" x-text="cell.name"></p>
                                                        <p x-show="showRoom" class="truncate text-[4.5px] leading-none text-slate-400" x-text="cell.room"></p>
                                                    </div>
                                                </div>
                                            </template>
                                            <template x-if="!cell">
                                                <div class="flex h-full items-center justify-center">
                                                    <span class="text-[5px] uppercase tracking-widest text-slate-200">cut</span>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <p class="mt-3 text-center text-[10px] text-slate-400">Preview diskala. Grid A4 memuat maksimal 24 stiker per halaman.</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-[10px] leading-5 text-slate-400">
                            PDF dibuat di server dengan DomPDF. QR mengarah ke halaman scan barang.
                        </p>
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-secondary" @click="window.print()">
                                <x-icon name="printer" class="h-4 w-4" />
                                Print Browser
                            </button>
                            <button type="button" class="btn btn-primary" @click="printPdf()">
                                <x-icon name="download" class="h-4 w-4" />
                                Generate PDF
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="card p-4">
                        <div class="flex items-center gap-2 text-slate-900">
                            <x-icon name="qr-code" class="h-4 w-4 text-emerald-600" />
                            <p class="text-xs font-bold">Payload QR</p>
                        </div>
                        <p class="mt-2 text-[11px] leading-5 text-slate-500">QR mengarah ke halaman scan detail barang: <span class="font-mono text-[10px] text-slate-700">/items/scan/{item_code}</span>.</p>
                    </div>
                    <div class="card p-4">
                        <div class="flex items-center gap-2 text-slate-900">
                            <x-icon name="printer" class="h-4 w-4 text-emerald-600" />
                            <p class="text-xs font-bold">Ukuran cetak</p>
                        </div>
                        <p class="mt-2 text-[11px] leading-5 text-slate-500">Thermal <span class="font-semibold">50×30mm</span> untuk stiker fisik, A4 grid <span class="font-semibold">3×8</span> dengan garis potong putus-putus.</p>
                    </div>
                </div>
            </div>
        </div>

        <form x-ref="printForm" method="POST" action="{{ route('labels.print') }}" target="_blank" class="hidden">
            @csrf
            <template x-for="item in selectedItems" :key="item.id">
                <input type="hidden" name="item_ids[]" :value="item.id">
            </template>
            <input type="hidden" name="code_type" :value="codeType">
            <input type="hidden" name="paper_size" :value="paper === 'thermal' ? 'thermal_50x30' : 'a4_grid'">
            <input type="hidden" name="show_name" :value="showName ? 1 : 0">
            <input type="hidden" name="show_room" :value="showRoom ? 1 : 0">
        </form>
    </div>
@endsection
