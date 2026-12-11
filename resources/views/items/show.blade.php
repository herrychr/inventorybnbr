@extends('layouts.app')

@section('title', $item['name'])
@section('topbar-title', 'Detail Barang')

@section('content')
    @php
        $activeAssignment = collect($assignments)->firstWhere('is_active', true);
    @endphp

    <div x-data="{ tab: 'ringkasan' }">
        <a href="{{ route('items.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-slate-900">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke daftar barang
        </a>

        {{-- Header --}}
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="flex items-start gap-3.5">
                <span class="inline-flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-navy-950 text-white shadow-lg shadow-navy-900/20">
                    <x-icon :name="$item['item_type'] === 'asset' ? 'box' : 'tag'" class="h-6 w-6" />
                </span>
                <div class="min-w-0">
                    <div class="mb-1.5 flex flex-wrap items-center gap-1.5">
                        <x-badge :tone="$item['item_type'] === 'asset' ? 'navy' : 'emerald'">{{ item_type_label($item['item_type']) }}</x-badge>
                        <x-condition-badge :condition="$item['item_condition']" />
                        @if ($item['in_service'])
                            <x-badge tone="rose">Dalam service</x-badge>
                        @endif
                        @if ($item['is_low_stock'])
                            <x-badge tone="amber">Stok menipis</x-badge>
                        @endif
                    </div>
                    <h1 class="truncate text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $item['name'] }}</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                        <span class="font-mono font-semibold text-slate-700">{{ $item['item_code'] }}</span>
                        <span class="text-slate-300">·</span>
                        <span>{{ $item['category_name'] }}</span>
                        <span class="text-slate-300">·</span>
                        <span>{{ $item['room_name'] }}</span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                <a href="{{ route('items.edit', $item['item_code']) }}" x-show="$store.demo.can('items.edit')" x-cloak class="btn btn-secondary touch-target">
                    <x-icon name="pencil" class="h-4 w-4" />
                    Edit
                </a>
                <button type="button" class="btn btn-secondary touch-target" @click="$dispatch('open-modal', 'transfer')" x-show="$store.demo.can('items.edit')" x-cloak>
                    <x-icon name="transfer" class="h-4 w-4" />
                    Pindah Ruangan
                </button>
                @if ($item['item_type'] === 'asset')
                    <button type="button" class="btn btn-secondary touch-target" @click="$dispatch('open-modal', 'service')" x-show="$store.demo.can('service.manage') || $store.demo.can('service.report')" x-cloak>
                        <x-icon name="wrench" class="h-4 w-4" />
                        Lapor Service
                    </button>
                @else
                    <button type="button" class="btn btn-secondary touch-target" @click="$dispatch('open-modal', 'stock')" x-show="$store.demo.can('items.edit')" x-cloak>
                        <x-icon name="refresh" class="h-4 w-4" />
                        Catat Stok
                    </button>
                @endif
                <a href="{{ route('labels.index', ['items' => $item['item_code']]) }}" class="btn btn-primary touch-target" x-show="$store.demo.can('labels')" x-cloak>
                    <x-icon name="printer" class="h-4 w-4" />
                    Cetak Ulang
                </a>
            </div>
        </div>

        <div class="grid gap-5 xl:grid-cols-3">
            {{-- Main tabs --}}
            <div class="xl:col-span-2">
                <div class="card overflow-hidden">
                    <div class="overflow-x-auto border-b border-slate-100">
                        <nav class="flex min-w-max px-2" role="tablist" aria-label="Detail barang">
                            @php
                                $tabs = [
                                    ['key' => 'ringkasan', 'label' => 'Ringkasan & Penyusutan', 'count' => null],
                                    ['key' => 'pemegang', 'label' => 'Riwayat Pemegang', 'count' => count($assignments)],
                                    ['key' => 'service', 'label' => 'Riwayat Service', 'count' => count($maintenances)],
                                    ['key' => 'mutasi', 'label' => 'Mutasi Ruangan', 'count' => count($transactions)],
                                ];
                            @endphp

                            @foreach ($tabs as $tabItem)
                                <button
                                    type="button"
                                    role="tab"
                                    @click="tab = '{{ $tabItem['key'] }}'"
                                    :aria-selected="tab === '{{ $tabItem['key'] }}'"
                                    class="flex items-center gap-2 border-b-2 px-3 py-3.5 text-xs font-semibold transition sm:px-4"
                                    :class="tab === '{{ $tabItem['key'] }}' ? 'border-emerald-500 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-900'"
                                >
                                    {{ $tabItem['label'] }}
                                    @if ($tabItem['count'] !== null)
                                        <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] tabular-nums text-slate-500" :class="tab === '{{ $tabItem['key'] }}' ? 'bg-emerald-100 text-emerald-700' : ''">{{ $tabItem['count'] }}</span>
                                    @endif
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    {{-- Ringkasan --}}
                    <div x-show="tab === 'ringkasan'" class="p-5" role="tabpanel">
                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @php
                                $infoItems = [
                                    ['Kode Barang', $item['item_code'], true],
                                    ['Serial Number', $item['serial_number'] ?: '-', true],
                                    ['Kategori', $item['category_code'].' · '.$item['category_name'], false],
                                    ['Ruangan', $item['room_name'], false],
                                    ['Lokasi', $item['location_name'], false],
                                    ['Pemegang', $item['holder_name'] ?: 'Belum di-assign', false],
                                    ['Kondisi', condition_label($item['item_condition']), false],
                                    ['Harga Perolehan', rupiah($item['price']), false],
                                    ['Tanggal Pembelian', tanggal_id($item['purchase_date']), false],
                                ];
                            @endphp

                            @foreach ($infoItems as [$label, $value, $mono])
                                <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3.5">
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                                    <p class="mt-1 truncate text-xs font-semibold text-slate-800 {{ $mono ? 'font-mono tracking-wide' : '' }}">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>

                        @if ($item['item_type'] === 'asset' && $item['book_value'] !== null)
                            <div class="mt-5 rounded-2xl border border-emerald-100 bg-emerald-50/40 p-4 sm:p-5">
                                <div class="flex flex-wrap items-end justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-700/70">Nilai buku saat ini</p>
                                        <p class="mt-1 text-2xl font-bold tracking-tight text-emerald-800 tabular-nums">{{ rupiah($item['book_value']) }}</p>
                                    </div>
                                    <p class="text-[11px] text-emerald-700/70">{{ $item['elapsed_months'] }} dari {{ $item['useful_life_months'] }} bulan</p>
                                </div>

                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-emerald-100">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, max(0, $item['depreciation_percent'] ?? 0)) }}%"></div>
                                </div>

                                <dl class="mt-4 grid gap-3 sm:grid-cols-3">
                                    <div>
                                        <dt class="text-[10px] uppercase tracking-wider text-emerald-700/60">Penyusutan / bulan</dt>
                                        <dd class="mt-0.5 text-xs font-semibold tabular-nums text-slate-800">{{ rupiah($item['monthly_depreciation']) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[10px] uppercase tracking-wider text-emerald-700/60">Akumulasi penyusutan</dt>
                                        <dd class="mt-0.5 text-xs font-semibold tabular-nums text-slate-800">{{ rupiah($item['accumulated_depreciation']) }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-[10px] uppercase tracking-wider text-emerald-700/60">Sisa umur</dt>
                                        <dd class="mt-0.5 text-xs font-semibold tabular-nums text-slate-800">{{ angka($item['remaining_life_months']) }} bulan</dd>
                                    </div>
                                </dl>

                                <p class="mt-3 text-[10px] leading-5 text-emerald-700/60">
                                    Dihitung otomatis oleh DepreciationService (straight-line) per {{ tanggal_id(now()->toDateString(), 'd F Y') }}.
                                    Nilai residu {{ rupiah($item['salvage_value']) }}.
                                </p>
                            </div>
                        @endif

                        @if ($item['item_type'] === 'consumable')
                            <div class="mt-5 rounded-2xl border border-amber-100 bg-amber-50/40 p-4 sm:p-5">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase tracking-wider text-amber-700/70">Stok saat ini</p>
                                        <p class="mt-1 text-2xl font-bold tracking-tight text-amber-800 tabular-nums">{{ $item['stock'] }} <span class="text-sm font-semibold">{{ $item['unit'] }}</span></p>
                                    </div>
                                    <x-badge :tone="$item['is_low_stock'] ? 'rose' : 'emerald'">{{ $item['is_low_stock'] ? 'Perlu restock' : 'Stok aman' }}</x-badge>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-amber-100">
                                    <div class="h-full rounded-full {{ $item['is_low_stock'] ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $item['min_stock'] > 0 ? min(100, ($item['stock'] / max($item['min_stock'] * 2, 1)) * 100) : 100 }}%"></div>
                                </div>
                                <p class="mt-2 text-[11px] text-amber-800/70">Stok minimum: {{ $item['min_stock'] }} {{ $item['unit'] }}. Peringatan muncul saat stok menyentuh batas ini.</p>
                            </div>
                        @endif

                        @if ($item['notes'])
                            <div class="mt-4 rounded-xl border border-slate-100 p-4">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Catatan</p>
                                <p class="mt-1 text-xs leading-6 text-slate-600">{{ $item['notes'] }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- Riwayat pemegang --}}
                    <div x-show="tab === 'pemegang'" x-cloak class="p-5" role="tabpanel">
                        @if (count($assignments) === 0)
                            <x-empty-state icon="users" title="Belum ada riwayat pemegang" description="Serah terima aset ke karyawan belum pernah dicatat." />
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100">
                                    <thead>
                                        <tr>
                                            <th class="table-th pl-0">Karyawan</th>
                                            <th class="table-th">Tanggal Serah</th>
                                            <th class="table-th">Tanggal Kembali</th>
                                            <th class="table-th">Kondisi</th>
                                            <th class="table-th">Status</th>
                                            @if (auth()->user()->isAdmin())
                                                <th class="table-th text-right">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-50">
                                        @foreach ($assignments as $assignment)
                                            <tr>
                                                <td class="table-td pl-0">
                                                    <span class="block text-xs font-semibold text-slate-900">{{ $assignment['employee_name'] }}</span>
                                                    <span class="mt-0.5 block text-[10px] text-slate-400">{{ $assignment['employee_email'] }}</span>
                                                    @if ($assignment['notes'])
                                                        <span class="mt-1 block max-w-xs whitespace-pre-line text-[10px] leading-4 text-slate-400">{{ $assignment['notes'] }}</span>
                                                    @endif
                                                </td>
                                                <td class="table-td text-xs tabular-nums">{{ tanggal_id($assignment['assigned_date']) }}</td>
                                                <td class="table-td text-xs tabular-nums">{{ $assignment['returned_date'] ? tanggal_id($assignment['returned_date']) : '-' }}</td>
                                                <td class="table-td">
                                                    <x-condition-badge :condition="$assignment['returned_date'] ? ($assignment['condition_on_return'] ?: 'baik') : ($assignment['condition_on_assign'] ?: 'baik')" />
                                                </td>
                                                <td class="table-td">
                                                    <x-badge :tone="$assignment['is_active'] ? 'emerald' : 'slate'">{{ $assignment['is_active'] ? 'Aktif' : 'Selesai' }}</x-badge>
                                                </td>
                                                @if (auth()->user()->isAdmin())
                                                    <td class="table-td text-right">
                                                        @if ($assignment['is_active'])
                                                            <button
                                                                type="button"
                                                                class="icon-btn h-8 w-8"
                                                                aria-label="Kembalikan aset dari {{ $assignment['employee_name'] }}"
                                                                @click="$dispatch('open-modal', 'return-assignment')"
                                                            >
                                                                <x-icon name="arrow-left" class="h-4 w-4" />
                                                            </button>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>

                    {{-- Riwayat service --}}
                    <div x-show="tab === 'service'" x-cloak class="p-5" role="tabpanel">
                        @if (count($maintenances) === 0)
                            <x-empty-state icon="wrench" title="Belum ada riwayat service" description="Laporan kerusakan dan perbaikan akan muncul di sini.">
                                <x-slot:action>
                                    <button type="button" class="btn btn-secondary" @click="$dispatch('open-modal', 'service')" x-show="$store.demo.can('service.manage') || $store.demo.can('service.report')" x-cloak>
                                        <x-icon name="plus" class="h-4 w-4" />
                                        Lapor Service
                                    </button>
                                </x-slot:action>
                            </x-empty-state>
                        @else
                            <div class="space-y-3">
                                @foreach ($maintenances as $maintenance)
                                    @php
                                        $serviceTone = match ($maintenance['status']) {
                                            'pending' => 'amber',
                                            'in_progress' => 'sky',
                                            'completed' => 'emerald',
                                            default => 'slate',
                                        };
                                    @endphp
                                    <div class="rounded-xl border border-slate-100 p-4">
                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-slate-900">{{ $maintenance['issue_description'] }}</p>
                                                <p class="mt-1 text-[10px] text-slate-400">
                                                    {{ tanggal_id($maintenance['service_date']) }}
                                                    @if ($maintenance['vendor_name']) · {{ $maintenance['vendor_name'] }} @endif
                                                    · dilaporkan {{ $maintenance['reporter_name'] }}
                                                </p>
                                            </div>
                                            <x-badge :tone="$serviceTone">{{ $maintenance['status_label'] }}</x-badge>
                                        </div>

                                        @if ($maintenance['action_taken'])
                                            <p class="mt-2 line-clamp-2 text-[11px] leading-5 text-slate-500">{{ $maintenance['action_taken'] }}</p>
                                        @endif

                                        <div class="mt-2 flex items-center justify-between gap-3 text-[10px] text-slate-400">
                                            <span>Selesai: {{ $maintenance['completion_date'] ? tanggal_id($maintenance['completion_date']) : '-' }}</span>
                                            <span class="font-semibold tabular-nums text-slate-600">{{ rupiah($maintenance['cost']) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Mutasi --}}
                    <div x-show="tab === 'mutasi'" x-cloak class="p-5" role="tabpanel">
                        @if (count($transactions) === 0)
                            <x-empty-state icon="transfer" title="Belum ada mutasi" description="Perpindahan dan transaksi barang akan tercatat di sini." />
                        @else
                            <div>
                                @foreach ($transactions as $transaction)
                                    @php
                                        $typeTone = match ($transaction['transaction_type']) {
                                            'IN' => ['bg-emerald-50 text-emerald-600', 'arrow-right'],
                                            'OUT' => ['bg-rose-50 text-rose-600', 'arrow-left'],
                                            'TRANSFER' => ['bg-sky-50 text-sky-600', 'transfer'],
                                            default => ['bg-violet-50 text-violet-600', 'refresh'],
                                        };
                                    @endphp
                                    <div class="relative flex gap-3 pb-5 last:pb-0">
                                        <div class="flex flex-col items-center">
                                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $typeTone[0] }}">
                                                <x-icon :name="$typeTone[1]" class="h-4 w-4" />
                                            </span>
                                            @if (! $loop->last)
                                                <span class="mt-1 w-px flex-1 bg-slate-200"></span>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1 rounded-xl border border-slate-100 p-3.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <x-badge tone="slate">{{ $transaction['type_label'] }}</x-badge>
                                                <span class="text-[10px] text-slate-400">{{ waktu_id($transaction['transaction_date']) }}</span>
                                            </div>
                                            @if ($transaction['transaction_type'] === 'TRANSFER')
                                                <p class="mt-2 text-xs font-semibold text-slate-800">
                                                    {{ $transaction['from_room_name'] ?? '-' }}
                                                    <span class="mx-1 text-slate-300">→</span>
                                                    {{ $transaction['to_room_name'] ?? '-' }}
                                                </p>
                                            @elseif ($transaction['transaction_type'] === 'IN')
                                                <p class="mt-2 text-xs font-semibold text-slate-800">Masuk ke {{ $transaction['to_room_name'] ?? '-' }}</p>
                                            @elseif ($transaction['transaction_type'] === 'OUT')
                                                <p class="mt-2 text-xs font-semibold text-slate-800">Keluar dari {{ $transaction['from_room_name'] ?? '-' }}</p>
                                            @else
                                                <p class="mt-2 text-xs font-semibold text-slate-800">Stok disesuaikan menjadi {{ angka($transaction['quantity']) }} {{ $item['unit'] }}</p>
                                            @endif
                                            @if ($transaction['notes'])
                                                <p class="mt-1 text-[11px] leading-5 text-slate-500">{{ $transaction['notes'] }}</p>
                                            @endif
                                            <p class="mt-1.5 text-[10px] text-slate-400">Oleh {{ $transaction['user_name'] }} · qty {{ $transaction['quantity'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Aside --}}
            <div class="space-y-5">
                <div class="card p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">Label &amp; QR</h2>
                        <x-badge tone="emerald">QR aktif</x-badge>
                    </div>

                    <div class="mt-4 flex flex-col items-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-5">
                        <x-qr-mark :code="$item['item_code']" :payload="$item['scan_url']" class="h-36 w-36" />
                        <p class="mt-3 font-mono text-sm font-bold tracking-wide text-slate-900">{{ $item['item_code'] }}</p>
                        <p class="mt-0.5 text-[10px] text-slate-400">Scan untuk membuka detail barang</p>
                    </div>

                    <div class="mt-4">
                        <label class="label" for="scan_url">Scan URL</label>
                        <div class="flex gap-2">
                            <input id="scan_url" type="text" readonly value="{{ $item['scan_url'] }}" class="input truncate bg-slate-50 font-mono text-[10px]">
                            <button
                                type="button"
                                class="icon-btn h-10 w-10 shrink-0"
                                aria-label="Salin scan URL"
                                data-scan-url="{{ $item['scan_url'] }}"
                                @click="navigator.clipboard.writeText($el.dataset.scanUrl).then(() => $store.toast.push('Link scan disalin.')).catch(() => $store.toast.push('Gagal menyalin link.'))"
                            >
                                <x-icon name="clipboard" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <a href="{{ route('labels.index', ['items' => $item['item_code']]) }}" class="btn btn-secondary mt-3 w-full" x-show="$store.demo.can('labels')" x-cloak>
                        <x-icon name="printer" class="h-4 w-4" />
                        Buka Preview Label
                    </a>
                </div>

                <div class="card p-5">
                    <h2 class="text-sm font-bold text-slate-900">Aksi Cepat</h2>
                    <div class="mt-3 space-y-2">
                        <button type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 touch-target" @click="$dispatch('open-modal', 'transfer')" x-show="$store.demo.can('items.edit')" x-cloak>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600"><x-icon name="transfer" class="h-4 w-4" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-semibold text-slate-900">Pindah Ruangan</span>
                                <span class="block text-[10px] text-slate-400">Catat mutasi lokasi barang</span>
                            </span>
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                        </button>

                        @if ($item['item_type'] === 'asset')
                            <button type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 touch-target" @click="$dispatch('open-modal', 'assign')" x-show="$store.demo.can('items.edit')" x-cloak>
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><x-icon name="user" class="h-4 w-4" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-semibold text-slate-900">Serahkan Aset</span>
                                    <span class="block text-[10px] text-slate-400">Assign ke karyawan</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                            </button>

                            @if ($activeAssignment && auth()->user()->isAdmin())
                                <button type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 touch-target" @click="$dispatch('open-modal', 'return-assignment')">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><x-icon name="arrow-left" class="h-4 w-4" /></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-semibold text-slate-900">Kembalikan Aset</span>
                                        <span class="block text-[10px] text-slate-400">Dari {{ $activeAssignment['employee_name'] }}</span>
                                    </span>
                                    <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                                </button>
                            @endif
                        @else
                            <button type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 touch-target" @click="$dispatch('open-modal', 'stock')" x-show="$store.demo.can('items.edit')" x-cloak>
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-50 text-violet-600"><x-icon name="refresh" class="h-4 w-4" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-semibold text-slate-900">Catat Transaksi Stok</span>
                                    <span class="block text-[10px] text-slate-400">Masuk, keluar, atau stok opname</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                            </button>
                        @endif

                        <button type="button" class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-3 text-left transition hover:bg-slate-50 touch-target" @click="$dispatch('open-modal', 'service')" x-show="$store.demo.can('service.manage') || $store.demo.can('service.report')" x-cloak>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><x-icon name="wrench" class="h-4 w-4" /></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-xs font-semibold text-slate-900">Lapor Service</span>
                                <span class="block text-[10px] text-slate-400">Catat kerusakan &amp; perbaikan</span>
                            </span>
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                        </button>
                    </div>
                </div>

                <div class="card p-5">
                    <h2 class="text-sm font-bold text-slate-900">Penempatan &amp; Pemegang</h2>
                    <dl class="mt-3 space-y-3 text-xs">
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-400">Ruangan</dt>
                            <dd class="text-right font-semibold text-slate-800">{{ $item['room_name'] }}@if ($item['floor']) <span class="block text-[10px] font-normal text-slate-400">{{ $item['floor'] }}</span>@endif</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-400">Lokasi</dt>
                            <dd class="text-right font-semibold text-slate-800">{{ $item['location_name'] }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-400">Pemegang</dt>
                            <dd class="text-right font-semibold text-slate-800">
                                {{ $item['holder_name'] ?: 'Belum di-assign' }}
                                @if ($item['assigned_since'])
                                    <span class="block text-[10px] font-normal text-slate-400">sejak {{ tanggal_id($item['assigned_since']) }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-400">Kategori</dt>
                            <dd class="text-right font-semibold text-slate-800">{{ $item['category_name'] }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <dt class="text-slate-400">Serial</dt>
                            <dd class="text-right font-mono text-[11px] font-semibold text-slate-800">{{ $item['serial_number'] ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        {{-- Modals --}}
        <x-modal
            name="transfer"
            title="Pindah Ruangan"
            subtitle="Mutasi lokasi barang akan tercatat sebagai transaksi TRANSFER."
            :auto-open="$errors->hasAny(['transfer_room_id', 'transfer_date', 'transfer_notes'])"
        >
            <form id="transfer-form" method="POST" action="{{ route('items.transfer', $item['id']) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_to" value="item">
                <div>
                    <label class="label">Dari Ruangan</label>
                    <input type="text" readonly value="{{ $item['room_name'] }}" class="input bg-slate-50 text-slate-500">
                </div>
                <div>
                    <label class="label" for="transfer_room_id">Ke Ruangan</label>
                    <select id="transfer_room_id" name="transfer_room_id" class="select" required>
                        <option value="">Pilih ruangan tujuan</option>
                        @foreach ($rooms as $room)
                            @continue($room['id'] === $item['room_id'])
                            <option value="{{ $room['id'] }}" @selected((string) old('transfer_room_id') === (string) $room['id'])>{{ $room['name'] }} · {{ $room['room_code'] }}</option>
                        @endforeach
                    </select>
                    @error('transfer_room_id')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="transfer_date">Tanggal Mutasi</label>
                    <input id="transfer_date" name="transfer_date" type="date" value="{{ old('transfer_date', now()->toDateString()) }}" class="input">
                    @error('transfer_date')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="transfer_notes">Catatan</label>
                    <textarea id="transfer_notes" name="transfer_notes" rows="2" class="textarea" placeholder="Alasan perpindahan, PIC, atau informasi lain...">{{ old('transfer_notes') }}</textarea>
                    @error('transfer_notes')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'transfer')">Batal</button>
                <button type="submit" form="transfer-form" class="btn btn-primary">Simpan Mutasi</button>
            </x-slot:footer>
        </x-modal>

        @if ($item['item_type'] === 'asset')
            <x-modal
                name="service"
                title="Lapor Service"
                subtitle="Catat kerusakan dan proses perbaikan barang."
                :auto-open="$errors->hasAny(['maintenance_item_id', 'service_date', 'service_status', 'service_issue', 'service_vendor', 'service_cost'])"
            >
                <form id="service-form" method="POST" action="{{ route('maintenances.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="maintenance_item_id" value="{{ $item['id'] }}">
                    <input type="hidden" name="redirect_to" value="item">
                    <div>
                        <label class="label">Barang</label>
                        <input type="text" readonly value="{{ $item['name'] }} · {{ $item['item_code'] }}" class="input bg-slate-50 text-slate-500">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="service_date">Tanggal Lapor</label>
                            <input id="service_date" name="service_date" type="date" value="{{ old('service_date', now()->toDateString()) }}" class="input" required>
                            @error('service_date')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="service_status">Status</label>
                            <select id="service_status" name="service_status" class="select" required>
                                <option value="pending" @selected(old('service_status') === 'pending')>Pending</option>
                                <option value="in_progress" @selected(old('service_status') === 'in_progress')>In Progress</option>
                            </select>
                            @error('service_status')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="service_issue">Keluhan / Kerusakan</label>
                        <textarea id="service_issue" name="service_issue" rows="3" class="textarea" placeholder="Jelaskan gejala kerusakan..." required>{{ old('service_issue') }}</textarea>
                        @error('service_issue')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="service_vendor">Vendor Perbaikan</label>
                            <input id="service_vendor" name="service_vendor" type="text" value="{{ old('service_vendor') }}" class="input" placeholder="Opsional">
                            @error('service_vendor')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="service_cost">Estimasi Biaya (Rp)</label>
                            <input id="service_cost" name="service_cost" type="number" min="0" step="1000" value="{{ old('service_cost', 0) }}" class="input tabular-nums" placeholder="0">
                            @error('service_cost')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'service')">Batal</button>
                    <button type="submit" form="service-form" class="btn btn-primary">Simpan Laporan</button>
                </x-slot:footer>
            </x-modal>

            <x-modal
                name="assign"
                title="Serahkan Aset"
                subtitle="Tracking serah terima aset ke karyawan."
                :auto-open="$errors->hasAny(['assign_employee_id', 'assign_date', 'assign_condition', 'assign_notes'])"
            >
                <form id="assign-form" method="POST" action="{{ route('assignments.store', $item['id']) }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="redirect_to" value="item">
                    <div>
                        <label class="label">Barang</label>
                        <input type="text" readonly value="{{ $item['name'] }} · {{ $item['item_code'] }}" class="input bg-slate-50 text-slate-500">
                    </div>
                    <div>
                        <label class="label" for="assign_employee_id">Karyawan</label>
                        <select id="assign_employee_id" name="assign_employee_id" class="select" required>
                            <option value="">Pilih karyawan</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee['id'] }}" @selected((string) old('assign_employee_id') === (string) $employee['id'])>{{ $employee['name'] }} · {{ $employee['email'] }}</option>
                            @endforeach
                        </select>
                        @error('assign_employee_id')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="assign_date">Tanggal Serah</label>
                            <input id="assign_date" name="assign_date" type="date" value="{{ old('assign_date', now()->toDateString()) }}" class="input" required>
                            @error('assign_date')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="assign_condition">Kondisi Saat Serah</label>
                            <select id="assign_condition" name="assign_condition" class="select" required>
                                <option value="baik" @selected(old('assign_condition') === 'baik')>Baik</option>
                                <option value="rusak_ringan" @selected(old('assign_condition') === 'rusak_ringan')>Rusak Ringan</option>
                                <option value="rusak_berat" @selected(old('assign_condition') === 'rusak_berat')>Rusak Berat</option>
                            </select>
                            @error('assign_condition')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="assign_notes">Catatan</label>
                        <textarea id="assign_notes" name="assign_notes" rows="2" class="textarea" placeholder="Keperluan, durasi, atau catatan serah terima...">{{ old('assign_notes') }}</textarea>
                        @error('assign_notes')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'assign')">Batal</button>
                    <button type="submit" form="assign-form" class="btn btn-primary">Simpan Assignment</button>
                </x-slot:footer>
            </x-modal>

            @if ($activeAssignment && auth()->user()->isAdmin())
                <x-modal
                    name="return-assignment"
                    title="Kembalikan Aset"
                    subtitle="Catat pengembalian aset dari {{ $activeAssignment['employee_name'] }}."
                    :auto-open="$errors->hasAny(['return_date', 'return_condition', 'return_notes'])"
                >
                    <form id="return-form" method="POST" action="{{ route('assignments.return', $activeAssignment['id']) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="redirect_to" value="item">
                        <div>
                            <label class="label">Pemegang Saat Ini</label>
                            <input type="text" readonly value="{{ $activeAssignment['employee_name'] }} · {{ $activeAssignment['employee_email'] }}" class="input bg-slate-50 text-slate-500">
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label" for="return_date">Tanggal Kembali</label>
                                <input id="return_date" name="return_date" type="date" value="{{ old('return_date', now()->toDateString()) }}" class="input" required>
                                @error('return_date')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="label" for="return_condition">Kondisi Saat Kembali</label>
                                <select id="return_condition" name="return_condition" class="select" required>
                                    <option value="baik" @selected(old('return_condition') === 'baik')>Baik</option>
                                    <option value="rusak_ringan" @selected(old('return_condition') === 'rusak_ringan')>Rusak Ringan</option>
                                    <option value="rusak_berat" @selected(old('return_condition') === 'rusak_berat')>Rusak Berat</option>
                                    <option value="hilang" @selected(old('return_condition') === 'hilang')>Hilang</option>
                                </select>
                                @error('return_condition')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label class="label" for="return_notes">Catatan Pengembalian</label>
                            <textarea id="return_notes" name="return_notes" rows="2" class="textarea" placeholder="Kondisi akhir, kelengkapan, atau catatan lain...">{{ old('return_notes') }}</textarea>
                            @error('return_notes')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </form>
                    <x-slot:footer>
                        <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'return-assignment')">Batal</button>
                        <button type="submit" form="return-form" class="btn btn-primary">Catat Pengembalian</button>
                    </x-slot:footer>
                </x-modal>
            @endif
        @else
            <x-modal
                name="stock"
                title="Catat Transaksi Stok"
                subtitle="Barang masuk, keluar, atau penyesuaian hasil stock opname."
                :auto-open="$errors->hasAny(['stock_item_id', 'stock_type', 'stock_quantity', 'stock_date', 'stock_notes'])"
            >
                <form id="stock-form" method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="stock_item_id" value="{{ $item['id'] }}">
                    <input type="hidden" name="redirect_to" value="item">
                    <div>
                        <label class="label">Barang</label>
                        <input type="text" readonly value="{{ $item['name'] }} · stok {{ $item['stock'] }} {{ $item['unit'] }}" class="input bg-slate-50 text-slate-500">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="stock_type">Jenis Transaksi</label>
                            <select id="stock_type" name="stock_type" class="select" required>
                                <option value="IN" @selected(old('stock_type') === 'IN')>Barang Masuk (IN)</option>
                                <option value="OUT" @selected(old('stock_type') === 'OUT')>Barang Keluar (OUT)</option>
                                <option value="ADJUSTMENT" @selected(old('stock_type') === 'ADJUSTMENT')>Stok Opname (ADJUSTMENT)</option>
                            </select>
                            @error('stock_type')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="stock_quantity">Jumlah</label>
                            <input id="stock_quantity" name="stock_quantity" type="number" min="0" step="1" value="{{ old('stock_quantity', 1) }}" class="input tabular-nums" required>
                            <p class="mt-1 text-[10px] text-slate-400">Untuk stok opname, isi stok akhir hasil hitung fisik.</p>
                            @error('stock_quantity')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="stock_date">Tanggal Transaksi</label>
                        <input id="stock_date" name="stock_date" type="date" value="{{ old('stock_date', now()->toDateString()) }}" class="input">
                        @error('stock_date')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="stock_notes">Catatan</label>
                        <textarea id="stock_notes" name="stock_notes" rows="2" class="textarea" placeholder="Keterangan pemakaian, pembelian, atau hasil opname...">{{ old('stock_notes') }}</textarea>
                        @error('stock_notes')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'stock')">Batal</button>
                    <button type="submit" form="stock-form" class="btn btn-primary">Simpan Transaksi</button>
                </x-slot:footer>
            </x-modal>
        @endif
    </div>
@endsection
