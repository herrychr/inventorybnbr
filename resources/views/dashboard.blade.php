@extends('layouts.app')

@section('title', 'Dashboard')
@section('topbar-title', 'Dashboard')

@section('content')
    <div class="space-y-5">
        <x-page-header
            eyebrow="Ringkasan operasional"
            title="Dashboard"
            subtitle="Pantau aset, stok habis pakai, dan pekerjaan service per {{ tanggal_id(now()->toDateString(), 'd F Y') }}."
        >
            <x-slot:actions>
                <button
                    type="button"
                    x-show="$store.demo.can('items.create')"
                    x-cloak
                    class="btn btn-secondary"
                    @click="$dispatch('open-modal', 'quick-add-info')"
                >
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Barang
                </button>
                <a href="{{ route('labels.index') }}" x-show="$store.demo.can('labels')" x-cloak class="btn btn-primary">
                    <x-icon name="printer" class="h-4 w-4" />
                    Cetak Label
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-stat-card
                label="Total Aset"
                :value="angka($stats['total_assets'])"
                icon="box"
                tone="navy"
                hint="Unit aset tetap terdaftar"
            />
            <x-stat-card
                label="Stok Consumable"
                :value="angka($stats['consumable_stock'])"
                icon="tag"
                tone="emerald"
                hint="{{ $stats['consumable_types'] }} jenis barang habis pakai"
            />
            <x-stat-card
                label="Stok Menipis"
                :value="angka($stats['low_stock'])"
                icon="warning"
                tone="amber"
                hint="Sudah menyentuh batas minimum"
            />
            <x-stat-card
                label="Sedang Service"
                :value="angka($stats['in_service'])"
                icon="wrench"
                tone="rose"
                hint="Status pending & in progress"
            />
        </div>

        @if ($stats['low_stock'] > 0)
            <div class="flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <x-icon name="warning" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-amber-900">{{ angka($stats['low_stock']) }} barang habis pakai perlu restock</p>
                    <p class="mt-0.5 text-xs text-amber-800">Stok sudah menyentuh atau berada di bawah batas minimum. Segera catat transaksi barang masuk.</p>
                </div>
                <a href="{{ route('items.index', ['type' => 'consumable', 'low_stock' => 1]) }}" class="btn btn-secondary shrink-0">
                    Lihat Stok Menipis
                </a>
            </div>
        @endif

        <div class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:gap-8">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <x-icon name="currency" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nilai buku aset</p>
                    <p class="mt-0.5 text-lg font-bold tracking-tight text-slate-900 tabular-nums">{{ rupiah($stats['book_value']) }}</p>
                </div>
            </div>

            <div class="hidden h-9 w-px bg-slate-100 sm:block"></div>

            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="user" class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Aset dipegang</p>
                    <p class="mt-0.5 text-lg font-bold tracking-tight text-slate-900 tabular-nums">{{ angka($stats['assigned']) }} unit</p>
                </div>
            </div>

            <div class="sm:ml-auto">
                <a href="{{ route('reports.depreciation') }}" x-show="$store.demo.can('reports')" x-cloak class="badge bg-violet-50 text-violet-700 transition hover:bg-violet-100">
                    Laporan penyusutan
                    <x-icon name="arrow-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            {{-- Aset per kategori --}}
            <div class="card xl:col-span-2" x-data="{ view: 'chart' }">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Aset per Kategori</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Jumlah unit aset tetap · satu seri data</p>
                    </div>
                    <div class="flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                        <button type="button" class="rounded-md px-2.5 py-1.5 text-[11px] font-semibold transition" :class="view === 'chart' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="view = 'chart'">Grafik</button>
                        <button type="button" class="rounded-md px-2.5 py-1.5 text-[11px] font-semibold transition" :class="view === 'table' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-400 hover:text-slate-700'" @click="view = 'table'">Tabel</button>
                    </div>
                </div>

                <div class="p-5">
                    <div x-show="view === 'chart'" class="space-y-4">
                        @foreach ($categoryBreakdown as $category)
                            @php
                                $width = $categoryMax > 0 ? ($category['count'] / $categoryMax) * 100 : 0;
                            @endphp
                            <div class="group relative">
                                <div class="mb-1.5 flex items-center justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[9px] font-bold tracking-wider text-slate-500">{{ $category['code'] }}</span>
                                        <span class="truncate text-xs font-medium text-slate-600">{{ $category['name'] }}</span>
                                    </div>
                                    <span class="shrink-0 text-xs font-bold tabular-nums text-slate-900">{{ $category['count'] }}</span>
                                </div>
                                <div class="h-2.5 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-emerald-500 transition-all duration-500 group-hover:bg-emerald-600" style="width: {{ $width }}%"></div>
                                </div>
                                <div class="pointer-events-none absolute -top-9 left-1/2 z-10 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-navy-950 px-2.5 py-1.5 text-[10px] font-medium text-white shadow-lg group-hover:block">
                                    {{ $category['count'] }} unit · nilai buku {{ rupiah($category['book_value']) }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div x-show="view === 'table'" x-cloak class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead>
                                <tr class="border-b border-slate-100">
                                    <th class="table-th pl-0">Kategori</th>
                                    <th class="table-th">Kode</th>
                                    <th class="table-th text-right">Unit</th>
                                    <th class="table-th text-right">Nilai Buku</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach ($categoryBreakdown as $category)
                                    <tr>
                                        <td class="table-td pl-0 font-medium text-slate-800">{{ $category['name'] }}</td>
                                        <td class="table-td font-mono text-xs text-slate-500">{{ $category['code'] }}</td>
                                        <td class="table-td text-right tabular-nums">{{ $category['count'] }}</td>
                                        <td class="table-td text-right tabular-nums text-slate-500">{{ rupiah($category['book_value']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Kondisi aset --}}
            <div class="card">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-bold text-slate-900">Kondisi Aset</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Distribusi {{ $stats['total_assets'] }} unit aset</p>
                </div>
                <div class="space-y-4 p-5">
                    @foreach ($conditionCounts as $condition)
                        @php
                            $tone = match ($condition['key']) {
                                'baik' => ['bg-emerald-500', 'text-emerald-600', 'bg-emerald-50', 'check-circle'],
                                'rusak_ringan' => ['bg-amber-500', 'text-amber-600', 'bg-amber-50', 'warning'],
                                'rusak_berat' => ['bg-orange-500', 'text-orange-600', 'bg-orange-50', 'alert-circle'],
                                default => ['bg-rose-500', 'text-rose-600', 'bg-rose-50', 'info'],
                            };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-md {{ $tone[2] }} {{ $tone[1] }}">
                                        <x-icon :name="$tone[3]" class="h-3.5 w-3.5" />
                                    </span>
                                    <span class="text-xs font-medium text-slate-600">{{ $condition['label'] }}</span>
                                </div>
                                <span class="text-xs font-bold tabular-nums text-slate-900">{{ $condition['count'] }}</span>
                            </div>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full {{ $tone[0] }}" style="width: {{ $condition['percent'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-slate-100 px-5 py-3">
                    <a href="{{ route('items.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                        Lihat semua barang
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            {{-- Low stock --}}
            <div class="card xl:col-span-2">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Stok Menipis</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Barang habis pakai yang perlu segera di-restock</p>
                    </div>
                    <x-badge tone="amber">{{ $stats['low_stock'] }} item</x-badge>
                </div>

                @if (count($lowStock) === 0)
                    <x-empty-state icon="check-circle" title="Semua stok aman" description="Tidak ada barang habis pakai yang menyentuh batas minimum." />
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($lowStock as $item)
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
                                <a
                                    href="{{ route('items.show', $item['item_code']) }}"
                                    x-show="$store.demo.can('items.edit')"
                                    x-cloak
                                    class="icon-btn h-8 w-8 shrink-0"
                                    aria-label="Catat transaksi stok {{ $item['name'] }}"
                                >
                                    <x-icon name="plus" class="h-4 w-4" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Service aktif --}}
            <div class="card">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Service Aktif</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Pending & in progress</p>
                    </div>
                    <a href="{{ route('maintenances.index') }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">Semua</a>
                </div>

                @if (count($activeServices) === 0)
                    <x-empty-state icon="check-circle" title="Tidak ada service aktif" description="Semua laporan kerusakan sudah selesai." />
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach (array_slice($activeServices, 0, 4) as $maintenance)
                            <div class="px-5 py-3.5">
                                <div class="flex items-start justify-between gap-2">
                                    <a href="{{ route('items.show', $maintenance['item_code']) }}" class="text-xs font-semibold text-slate-800 hover:text-emerald-700">{{ $maintenance['item_name'] }}</a>
                                    <x-badge :tone="$maintenance['status'] === 'pending' ? 'amber' : 'sky'">{{ $maintenance['status_label'] }}</x-badge>
                                </div>
                                <p class="mt-1 line-clamp-2 text-[11px] leading-5 text-slate-500">{{ $maintenance['issue_description'] }}</p>
                                <p class="mt-1 text-[10px] text-slate-400">{{ tanggal_id($maintenance['service_date']) }} · {{ $maintenance['vendor_name'] ?? 'Vendor belum ditentukan' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="grid gap-4 xl:grid-cols-3">
            {{-- Aktivitas terbaru --}}
            <div class="card xl:col-span-2">
                <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Aktivitas Terbaru</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Mutasi dan transaksi terakhir</p>
                    </div>
                    <a href="{{ route('items.index') }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">Lihat barang</a>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($recentTransactions as $transaction)
                        @php
                            $typeTone = match ($transaction['transaction_type']) {
                                'IN' => ['bg-emerald-50 text-emerald-600', 'arrow-right'],
                                'OUT' => ['bg-rose-50 text-rose-600', 'arrow-left'],
                                'TRANSFER' => ['bg-sky-50 text-sky-600', 'transfer'],
                                default => ['bg-violet-50 text-violet-600', 'refresh'],
                            };
                        @endphp
                        <div class="flex items-center gap-3 px-5 py-3.5">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $typeTone[0] }}">
                                <x-icon :name="$typeTone[1]" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('items.show', $transaction['item_code']) }}" class="truncate text-xs font-semibold text-slate-800 hover:text-emerald-700">{{ $transaction['item_name'] }}</a>
                                    <x-badge tone="slate">{{ $transaction['type_label'] }}</x-badge>
                                </div>
                                <p class="mt-0.5 truncate text-[10px] text-slate-400">
                                    {{ $transaction['from_room_name'] ?? 'Luar sistem' }}
                                    @if ($transaction['transaction_type'] === 'TRANSFER')
                                        <span class="px-1">→</span> {{ $transaction['to_room_name'] ?? '-' }}
                                    @endif
                                    · oleh {{ $transaction['user_name'] }}
                                </p>
                            </div>
                            <p class="shrink-0 text-[10px] text-slate-400">{{ waktu_id($transaction['transaction_date']) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Aset dipegang + aksi cepat --}}
            <div class="card">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-sm font-bold text-slate-900">Aset Dipegang</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Assignment aktif karyawan</p>
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach (array_slice($activeAssignments, 0, 4) as $assignment)
                        <div class="flex items-center gap-3 px-5 py-3">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[10px] font-bold text-navy-700">{{ strtoupper(substr($assignment['employee_name'], 0, 1)) }}</span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('items.show', $assignment['item_code']) }}" class="truncate text-xs font-semibold text-slate-800 hover:text-emerald-700">{{ $assignment['item_name'] }}</a>
                                <p class="truncate text-[10px] text-slate-400">{{ $assignment['employee_name'] }} · sejak {{ tanggal_id($assignment['assigned_date'], 'd M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-slate-100 p-4">
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('items.create') }}" x-show="$store.demo.can('items.create')" x-cloak class="flex min-h-[44px] flex-col items-center justify-center gap-1 rounded-xl bg-slate-50 text-[10px] font-semibold text-slate-600 transition hover:bg-slate-100">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah
                        </a>
                        <a href="{{ route('scan.index') }}" x-show="$store.demo.can('scan')" x-cloak class="flex min-h-[44px] flex-col items-center justify-center gap-1 rounded-xl bg-slate-50 text-[10px] font-semibold text-slate-600 transition hover:bg-slate-100">
                            <x-icon name="scan" class="h-4 w-4" />
                            Scan
                        </a>
                        <a href="{{ route('maintenances.index') }}" x-show="$store.demo.can('service.view')" x-cloak class="flex min-h-[44px] flex-col items-center justify-center gap-1 rounded-xl bg-slate-50 text-[10px] font-semibold text-slate-600 transition hover:bg-slate-100">
                            <x-icon name="wrench" class="h-4 w-4" />
                            Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="quick-add-info" title="Tambah Barang" max-width="max-w-md">
        <div class="flex items-start gap-3 rounded-xl bg-emerald-50 p-4">
            <x-icon name="sparkles" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
            <div class="text-xs leading-6 text-emerald-900">
                Form input barang sudah terhubung ke database. Klik tombol di bawah untuk menambah barang baru.
            </div>
        </div>
        <x-slot:footer>
            <a href="{{ route('items.create') }}" class="btn btn-primary">Buka Form Tambah Barang</a>
        </x-slot:footer>
    </x-modal>
@endsection
