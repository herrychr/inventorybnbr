@extends('layouts.app')

@section('title', 'Transaksi & Mutasi')
@section('topbar-title', 'Transaksi & Mutasi')

@section('content')
    <div>
        <x-page-header
            eyebrow="Tracking lifecycle"
            title="Transaksi & Mutasi"
            subtitle="Riwayat barang masuk, barang keluar, mutasi ruangan, dan penyesuaian stok hasil opname."
        >
            <x-slot:actions>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <x-icon name="box" class="h-4 w-4" />
                    Daftar Barang
                </a>
                @if (auth()->user()->isAdmin())
                    <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'transaction-form')">
                        <x-icon name="plus" class="h-4 w-4" />
                        Catat Transaksi
                    </button>
                @endif
            </x-slot:actions>
        </x-page-header>

        <div class="card mb-4 p-4">
            <form method="GET" action="{{ route('transactions.index') }}" class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-5">
                    <label for="q" class="label">Pencarian</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Nama barang, kode, atau catatan..." class="input pl-9">
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="type" class="label">Jenis Transaksi</label>
                    <select id="type" name="type" class="select">
                        <option value="">Semua</option>
                        @foreach (['IN' => 'Barang Masuk', 'OUT' => 'Barang Keluar', 'TRANSFER' => 'Mutasi Ruangan', 'ADJUSTMENT' => 'Penyesuaian'] as $typeValue => $typeText)
                            <option value="{{ $typeValue }}" @selected(($filters['type'] ?? '') === $typeValue)>{{ $typeText }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label for="room" class="label">Ruangan</label>
                    <select id="room" name="room" class="select">
                        <option value="">Semua</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room['id'] }}" @selected((string) ($filters['room'] ?? '') === (string) $room['id'])>{{ $room['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end md:col-span-1">
                    <button type="submit" class="btn btn-primary w-full" aria-label="Terapkan filter">
                        <x-icon name="filter" class="h-4 w-4" />
                    </button>
                </div>
            </form>
        </div>

        <div class="mb-3 flex flex-wrap items-center gap-2 text-[11px] text-slate-400">
            <x-icon name="info" class="h-3.5 w-3.5" />
            <span>{{ $resultCount }} transaksi tercatat. Mutasi ruangan dilakukan dari halaman detail barang.</span>
        </div>

        @if ($transactions->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="transfer"
                    title="Belum ada transaksi"
                    description="Transaksi barang masuk, keluar, mutasi, dan stok opname akan muncul di sini."
                >
                    <x-slot:action>
                        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="table-th pl-5">Waktu</th>
                                <th class="table-th">Barang</th>
                                <th class="table-th">Jenis</th>
                                <th class="table-th">Detail</th>
                                <th class="table-th text-right">Qty</th>
                                <th class="table-th">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($transactions as $transaction)
                                @php
                                    $typeTone = match ($transaction['transaction_type']) {
                                        'IN' => ['bg-emerald-50 text-emerald-600', 'arrow-right'],
                                        'OUT' => ['bg-rose-50 text-rose-600', 'arrow-left'],
                                        'TRANSFER' => ['bg-sky-50 text-sky-600', 'transfer'],
                                        default => ['bg-violet-50 text-violet-600', 'refresh'],
                                    };
                                @endphp
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="table-td pl-5">
                                        <span class="block text-xs font-semibold tabular-nums text-slate-700">{{ waktu_id($transaction['transaction_date']) }}</span>
                                    </td>
                                    <td class="table-td">
                                        <a href="{{ $transaction['item_route'] }}" class="block max-w-[240px]">
                                            <span class="block truncate text-xs font-semibold text-slate-900 hover:text-emerald-700">{{ $transaction['item_name'] }}</span>
                                            <span class="mt-0.5 block truncate font-mono text-[9px] text-slate-400">{{ $transaction['item_code'] }}</span>
                                        </a>
                                    </td>
                                    <td class="table-td">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg {{ $typeTone[0] }}">
                                                <x-icon :name="$typeTone[1]" class="h-3.5 w-3.5" />
                                            </span>
                                            <span class="text-xs font-semibold text-slate-700">{{ $transaction['type_label'] }}</span>
                                        </span>
                                    </td>
                                    <td class="table-td">
                                        @if ($transaction['transaction_type'] === 'TRANSFER')
                                            <span class="text-xs text-slate-600">{{ $transaction['from_room_name'] ?? '-' }} <span class="mx-1 text-slate-300">→</span> {{ $transaction['to_room_name'] ?? '-' }}</span>
                                        @elseif ($transaction['transaction_type'] === 'IN')
                                            <span class="text-xs text-slate-600">Masuk ke {{ $transaction['to_room_name'] ?? '-' }}</span>
                                        @elseif ($transaction['transaction_type'] === 'OUT')
                                            <span class="text-xs text-slate-600">Keluar dari {{ $transaction['from_room_name'] ?? '-' }}</span>
                                        @else
                                            <span class="text-xs text-slate-600">Stok disesuaikan menjadi {{ angka($transaction['quantity']) }}</span>
                                        @endif
                                        @if ($transaction['notes'])
                                            <span class="mt-0.5 block max-w-[260px] truncate text-[10px] text-slate-400">{{ $transaction['notes'] }}</span>
                                        @endif
                                    </td>
                                    <td class="table-td text-right text-xs font-semibold tabular-nums text-slate-700">{{ angka($transaction['quantity']) }}</td>
                                    <td class="table-td text-xs text-slate-500">{{ $transaction['user_name'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <x-pagination-links :paginator="$transactions" label="transaksi" />
            </div>

            <div class="space-y-3 md:hidden">
                @foreach ($transactions as $transaction)
                    @php
                        $typeTone = match ($transaction['transaction_type']) {
                            'IN' => ['bg-emerald-50 text-emerald-600', 'arrow-right'],
                            'OUT' => ['bg-rose-50 text-rose-600', 'arrow-left'],
                            'TRANSFER' => ['bg-sky-50 text-sky-600', 'transfer'],
                            default => ['bg-violet-50 text-violet-600', 'refresh'],
                        };
                    @endphp
                    <div class="card p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-start gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $typeTone[0] }}">
                                    <x-icon :name="$typeTone[1]" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $transaction['item_name'] }}</p>
                                    <p class="mt-0.5 truncate font-mono text-[9px] text-slate-400">{{ $transaction['item_code'] }} · {{ $transaction['type_label'] }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 text-[10px] tabular-nums text-slate-400">{{ waktu_id($transaction['transaction_date']) }}</span>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2 border-t border-slate-100 pt-2.5 text-[10px] text-slate-500">
                            <span class="truncate">
                                @if ($transaction['transaction_type'] === 'TRANSFER')
                                    {{ $transaction['from_room_name'] ?? '-' }} → {{ $transaction['to_room_name'] ?? '-' }}
                                @elseif ($transaction['transaction_type'] === 'IN')
                                    Masuk ke {{ $transaction['to_room_name'] ?? '-' }}
                                @elseif ($transaction['transaction_type'] === 'OUT')
                                    Keluar dari {{ $transaction['from_room_name'] ?? '-' }}
                                @else
                                    Stok menjadi {{ angka($transaction['quantity']) }}
                                @endif
                            </span>
                            <span class="shrink-0 font-semibold tabular-nums text-slate-600">qty {{ angka($transaction['quantity']) }}</span>
                        </div>
                    </div>
                @endforeach

                <x-pagination-links :paginator="$transactions" label="transaksi" />
            </div>
        @endif

        @if (auth()->user()->isAdmin())
            <x-modal
                name="transaction-form"
                title="Catat Transaksi Stok"
                subtitle="Berlaku untuk barang habis pakai. Mutasi aset dilakukan dari detail barang."
                :auto-open="$errors->hasAny(['stock_item_id', 'stock_type', 'stock_quantity', 'stock_date', 'stock_notes'])"
            >
                <form id="transaction-form" method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="redirect_to" value="transactions">
                    <div>
                        <label class="label" for="stock_item_id">Barang</label>
                        <select id="stock_item_id" name="stock_item_id" class="select" required>
                            <option value="">Pilih barang habis pakai</option>
                            @foreach ($consumables as $consumable)
                                <option value="{{ $consumable['id'] }}" @selected((string) old('stock_item_id') === (string) $consumable['id'])>{{ $consumable['name'] }} · stok {{ $consumable['stock'] }} {{ $consumable['unit'] }}</option>
                            @endforeach
                        </select>
                        @error('stock_item_id')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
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
                            <p class="mt-1 text-[10px] text-slate-400">Stok opname memakai stok akhir hasil hitung fisik.</p>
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
                        <textarea id="stock_notes" name="stock_notes" rows="2" class="textarea" placeholder="Keterangan pembelian, pemakaian, atau hasil opname...">{{ old('stock_notes') }}</textarea>
                        @error('stock_notes')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'transaction-form')">Batal</button>
                    <button type="submit" form="transaction-form" class="btn btn-primary">Simpan Transaksi</button>
                </x-slot:footer>
            </x-modal>
        @endif
    </div>
@endsection
