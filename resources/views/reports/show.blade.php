@extends('layouts.app')

@section('title', $dataset['title'])
@section('topbar-title', $dataset['title'])

@php
    $reportRoute = 'reports.'.$dataset['key'];
    $filters = $dataset['filters'];
    $exportBase = array_merge(['report' => $dataset['key']], $exportFilters);
@endphp

@section('content')
    <div class="space-y-5">
        <x-page-header
            eyebrow="Laporan Fase 4"
            :title="$dataset['title']"
            :subtitle="$dataset['description']"
        >
            <x-slot:actions>
                <a
                    href="{{ route('reports.export', array_merge($exportBase, ['format' => 'xlsx'])) }}"
                    class="btn btn-secondary"
                >
                    <x-icon name="download" class="h-4 w-4" />
                    Excel
                </a>
                <a
                    href="{{ route('reports.export', array_merge($exportBase, ['format' => 'pdf'])) }}"
                    class="btn btn-primary"
                >
                    <x-icon name="external" class="h-4 w-4" />
                    PDF
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="card p-4">
            <form method="GET" action="{{ route($reportRoute) }}" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="q" class="label">Pencarian</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama atau kode barang..." class="input pl-9">
                    </div>
                </div>

                @if ($dataset['key'] !== 'mutations')
                    <div class="md:col-span-2">
                        <label for="category" class="label">Kategori</label>
                        <select id="category" name="category" class="select">
                            <option value="">Semua</option>
                            @foreach ($dataset['filter_options']['categories'] as $category)
                                <option value="{{ $category['id'] }}" @selected((string) ($filters['category'] ?? '') === (string) $category['id'])>{{ $category['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="md:col-span-2">
                    <label for="room" class="label">Ruangan</label>
                    <select id="room" name="room" class="select">
                        <option value="">Semua</option>
                        @foreach ($dataset['filter_options']['rooms'] as $room)
                            <option value="{{ $room['id'] }}" @selected((string) ($filters['room'] ?? '') === (string) $room['id'])>{{ $room['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                @if ($dataset['key'] === 'assets')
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
                @endif

                @if ($dataset['key'] === 'mutations')
                    <div class="md:col-span-2">
                        <label for="date_from" class="label">Dari Tanggal</label>
                        <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}" class="input">
                    </div>

                    <div class="md:col-span-2">
                        <label for="date_to" class="label">Sampai Tanggal</label>
                        <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}" class="input">
                    </div>
                @endif

                <div class="flex flex-wrap items-end gap-2 md:col-span-12">
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="filter" class="h-4 w-4" />
                        Terapkan Filter
                    </button>
                    <a href="{{ route($reportRoute) }}" class="btn btn-ghost">Reset</a>
                    <span class="ml-auto inline-flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <x-badge tone="slate">{{ $dataset['period_label'] }}</x-badge>
                        <span>Filter: {{ $dataset['filter_summary'] }}</span>
                    </span>
                </div>
            </form>
        </div>

        <div class="card p-5">
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-5">
                @foreach ($dataset['summary'] as $summary)
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $summary['label'] }}</p>
                        <p class="mt-1 text-sm font-bold tracking-tight text-slate-900 tabular-nums">{{ report_value($summary['format'], $summary['value']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($dataset['rows'] === [])
            <div class="card">
                <x-empty-state
                    icon="search"
                    title="Belum ada data"
                    description="Tidak ada baris yang cocok dengan filter laporan ini. Coba reset filter atau ubah rentang tanggal."
                >
                    <x-slot:action>
                        <a href="{{ route($reportRoute) }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <p class="text-[11px] text-slate-400 md:hidden">Geser tabel ke samping untuk melihat seluruh kolom.</p>

            <div class="card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                @foreach ($dataset['columns'] as $column)
                                    <th @class(['table-th', 'text-right' => ($column['align'] ?? 'left') === 'right'])>{{ $column['label'] }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($dataset['rows'] as $row)
                                <tr class="transition hover:bg-slate-50/70">
                                    @foreach ($dataset['columns'] as $column)
                                        @php
                                            $value = $row[$column['key']] ?? null;
                                            $isItemCode = $column['key'] === 'item_code' && $dataset['key'] !== 'mutations';
                                        @endphp
                                        <td @class(['table-td', 'text-right tabular-nums' => ($column['align'] ?? 'left') === 'right'])>
                                            @if ($isItemCode && $value)
                                                <a href="{{ route('items.show', ['item_code' => $value]) }}" class="font-mono text-xs font-semibold text-emerald-700 hover:text-emerald-800">{{ $value }}</a>
                                            @else
                                                {{ report_value($column['format'] ?? 'text', $value) }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        @if ($dataset['totals_row'] !== null)
                            <tfoot class="bg-slate-50/90">
                                <tr class="font-bold text-slate-900">
                                    @foreach ($dataset['columns'] as $column)
                                        <td @class(['table-td', 'text-right tabular-nums' => ($column['align'] ?? 'left') === 'right'])>
                                            {{ ($dataset['totals_row'][$column['key']] ?? null) !== null ? report_value($column['format'] ?? 'text', $dataset['totals_row'][$column['key']]) : '' }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <p class="text-[11px] leading-5 text-slate-400">
                Export Excel dan PDF mengikuti filter aktif di atas. Laporan dibuat
                {{ waktu_id($dataset['generated_at']) }}.
            </p>
        @endif

        <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-500 hover:text-slate-900">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
            Kembali ke ringkasan laporan
        </a>
    </div>
@endsection
