@extends('layouts.app')

@section('title', 'Laporan & Export')
@section('topbar-title', 'Laporan & Export')

@section('content')
    <div class="space-y-5">
        <x-page-header
            eyebrow="Finance & reporting"
            title="Laporan & Export"
            subtitle="Laporan aset, mutasi ruangan, dan penyusutan. Setiap laporan dapat difilter lalu diunduh sebagai Excel atau PDF."
        >
            <x-slot:actions>
                <a href="{{ route('reports.depreciation') }}" class="btn btn-primary">
                    <x-icon name="currency" class="h-4 w-4" />
                    Laporan Penyusutan
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-stat-card
                label="Total Aset"
                :value="angka($stats['total_assets'])"
                icon="box"
                tone="navy"
                hint="{{ angka($stats['total_items']) }} baris barang terdaftar"
            />
            <x-stat-card
                label="Nilai Buku Aset"
                :value="rupiah($stats['book_value'])"
                icon="currency"
                tone="emerald"
                hint="Per {{ tanggal_id(now()->toDateString(), 'd F Y') }}"
            />
            <x-stat-card
                label="Penyusutan / Bulan"
                :value="rupiah($stats['monthly_depreciation'])"
                icon="chart"
                tone="sky"
                hint="{{ angka($stats['depreciable']) }} aset straight-line"
            />
            <x-stat-card
                label="Stok Menipis"
                :value="angka($stats['low_stock'])"
                icon="warning"
                tone="amber"
                hint="Consumable di batas minimum"
            />
        </div>

        @if ($stats['low_stock'] > 0)
            <div class="flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <x-icon name="warning" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-amber-900">{{ angka($stats['low_stock']) }} barang habis pakai perlu restock</p>
                    <p class="mt-0.5 text-xs text-amber-800">Stok sudah menyentuh atau berada di bawah batas minimum.</p>
                </div>
                <a href="{{ route('items.index', ['type' => 'consumable', 'low_stock' => 1]) }}" class="btn btn-secondary shrink-0">
                    Lihat Stok Menipis
                </a>
            </div>
        @endif

        <div class="grid gap-4 lg:grid-cols-3">
            @foreach ($reports as $report)
                <div class="card flex flex-col p-5">
                    <div class="flex items-start justify-between gap-3">
                        <span @class([
                            'inline-flex h-11 w-11 items-center justify-center rounded-2xl',
                            'bg-navy-50 text-navy-700' => $report['tone'] === 'navy',
                            'bg-sky-50 text-sky-600' => $report['tone'] === 'sky',
                            'bg-emerald-50 text-emerald-600' => $report['tone'] === 'emerald',
                        ])>
                            <x-icon :name="$report['icon']" class="h-5 w-5" />
                        </span>
                        <x-badge tone="slate">{{ $report['meta'] }}</x-badge>
                    </div>

                    <h2 class="mt-4 text-sm font-bold text-slate-900">{{ $report['title'] }}</h2>
                    <p class="mt-1 flex-1 text-xs leading-6 text-slate-500">{{ $report['description'] }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                        <a href="{{ $report['route'] }}" class="btn btn-primary btn-sm">
                            Buka Laporan
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                        <a
                            href="{{ route('reports.export', ['report' => $report['key'], 'format' => 'xlsx']) }}"
                            class="btn btn-secondary btn-sm"
                            title="Unduh Excel semua data"
                        >
                            <x-icon name="download" class="h-3.5 w-3.5" />
                            Excel
                        </a>
                        <a
                            href="{{ route('reports.export', ['report' => $report['key'], 'format' => 'pdf']) }}"
                            class="btn btn-secondary btn-sm"
                            title="Unduh PDF semua data"
                        >
                            <x-icon name="external" class="h-3.5 w-3.5" />
                            PDF
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            <div class="card xl:col-span-2">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Peringatan Stok Menipis</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Consumable yang sudah menyentuh batas minimum</p>
                    </div>
                    <a href="{{ route('items.index', ['type' => 'consumable', 'low_stock' => 1]) }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">Semua</a>
                </div>

                @if (count($lowStock) === 0)
                    <x-empty-state icon="check-circle" title="Semua stok aman" description="Tidak ada barang habis pakai di bawah batas minimum." />
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach (array_slice($lowStock, 0, 5) as $item)
                            <div class="flex items-center gap-3 px-5 py-3.5">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                    <x-icon name="tag" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('items.show', $item['item_code']) }}" class="truncate text-xs font-semibold text-slate-800 hover:text-emerald-700">{{ $item['name'] }}</a>
                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $item['item_code'] }} · {{ $item['room_name'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs font-bold tabular-nums {{ $item['stock'] < $item['min_stock'] ? 'text-rose-600' : 'text-amber-600' }}">{{ $item['stock'] }} {{ $item['unit'] }}</p>
                                    <p class="text-[10px] text-slate-400">min. {{ $item['min_stock'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-2 text-emerald-600">
                    <x-icon name="sparkles" class="h-4 w-4" />
                    <h2 class="text-sm font-bold text-slate-900">Fase 4 · Finance</h2>
                </div>
                <p class="mt-2 text-xs leading-6 text-slate-500">
                    Penyusutan memakai metode <span class="font-semibold text-slate-700">straight-line</span>. Export
                    mengikuti filter yang sedang aktif dan mencantumkan periode, ringkasan filter, serta baris total.
                </p>
                <dl class="mt-4 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Mutasi ruangan</dt>
                        <dd class="font-semibold tabular-nums text-slate-900">{{ angka($stats['transfers']) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Aset disusutkan</dt>
                        <dd class="font-semibold tabular-nums text-slate-900">{{ angka($stats['depreciable']) }}</dd>
                    </div>
                </dl>
                <a href="{{ route('reports.mutations') }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                    Lihat mutasi ruangan
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </div>
    </div>
@endsection
