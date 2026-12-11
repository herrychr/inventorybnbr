@extends('layouts.app')

@section('title', 'Service & Pemeliharaan')
@section('topbar-title', 'Service & Pemeliharaan')

@section('content')
    <div>
        <x-page-header
            eyebrow="Pemeliharaan aset"
            title="Service & Pemeliharaan"
            subtitle="Pantau laporan kerusakan, vendor perbaikan, biaya, dan status pekerjaan service."
        >
            <x-slot:actions>
                <a href="{{ route('items.index', ['type' => 'asset']) }}" class="btn btn-secondary">
                    <x-icon name="box" class="h-4 w-4" />
                    Daftar Aset
                </a>
                <button
                    type="button"
                    class="btn btn-primary"
                    @click="$dispatch('open-modal', 'maintenance-form')"
                    x-show="$store.demo.can('service.manage') || $store.demo.can('service.report')"
                    x-cloak
                >
                    <x-icon name="plus" class="h-4 w-4" />
                    Lapor Service
                </button>
            </x-slot:actions>
        </x-page-header>

        <div class="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">
            @php
                $summary = [
                    ['key' => 'pending', 'label' => 'Pending', 'tone' => 'amber', 'icon' => 'clock'],
                    ['key' => 'in_progress', 'label' => 'In Progress', 'tone' => 'sky', 'icon' => 'wrench'],
                    ['key' => 'completed', 'label' => 'Selesai', 'tone' => 'emerald', 'icon' => 'check-circle'],
                    ['key' => 'cancelled', 'label' => 'Dibatalkan', 'tone' => 'slate', 'icon' => 'x'],
                ];
                $toneClasses = [
                    'amber' => 'bg-amber-50 text-amber-600',
                    'sky' => 'bg-sky-50 text-sky-600',
                    'emerald' => 'bg-emerald-50 text-emerald-600',
                    'slate' => 'bg-slate-100 text-slate-500',
                ];
            @endphp

            @foreach ($summary as $item)
                <div class="card flex items-center gap-3 p-4">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $toneClasses[$item['tone']] }}">
                        <x-icon :name="$item['icon']" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $item['label'] }}</p>
                        <p class="mt-0.5 text-lg font-bold tabular-nums text-slate-900">{{ $counts[$item['key']] ?? 0 }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mb-4 flex flex-wrap items-center gap-1.5">
            @php
                $statusTabs = [
                    null => 'Semua',
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp

            @foreach ($statusTabs as $statusKey => $statusLabel)
                <a
                    href="{{ route('maintenances.index', $statusKey ? ['status' => $statusKey] : []) }}"
                    class="inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-xs font-semibold transition {{ (string) $status === (string) $statusKey ? 'border-navy-900 bg-navy-950 text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-slate-300 hover:text-slate-900' }}"
                >
                    {{ $statusLabel }}
                    @if ($statusKey)
                        <span class="rounded-full px-1.5 py-0.5 text-[9px] tabular-nums {{ (string) $status === (string) $statusKey ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $counts[$statusKey] ?? 0 }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        @if (count($maintenances) === 0)
            <div class="card">
                <x-empty-state icon="wrench" title="Tidak ada laporan service" description="Belum ada laporan dengan status yang dipilih.">
                    <x-slot:action>
                        <a href="{{ route('maintenances.index') }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="table-th pl-5">Barang</th>
                                <th class="table-th">Keluhan</th>
                                <th class="table-th">Vendor</th>
                                <th class="table-th">Tanggal</th>
                                <th class="table-th text-right">Biaya</th>
                                <th class="table-th">Status</th>
                                <th class="table-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($maintenances as $maintenance)
                                @php
                                    $statusTone = match ($maintenance['status']) {
                                        'pending' => 'amber',
                                        'in_progress' => 'sky',
                                        'completed' => 'emerald',
                                        default => 'slate',
                                    };
                                @endphp
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="table-td pl-5">
                                        <a href="{{ route('items.show', $maintenance['item_code']) }}" class="block max-w-[220px]">
                                            <span class="block truncate text-xs font-semibold text-slate-900 hover:text-emerald-700">{{ $maintenance['item_name'] }}</span>
                                            <span class="mt-0.5 block truncate font-mono text-[9px] text-slate-400">{{ $maintenance['item_code'] }} · {{ $maintenance['room_name'] }}</span>
                                        </a>
                                    </td>
                                    <td class="table-td">
                                        <p class="max-w-[260px] truncate text-xs text-slate-600">{{ $maintenance['issue_description'] }}</p>
                                        @if ($maintenance['action_taken'])
                                            <p class="mt-0.5 max-w-[260px] truncate text-[10px] text-slate-400">{{ $maintenance['action_taken'] }}</p>
                                        @endif
                                    </td>
                                    <td class="table-td text-xs">{{ $maintenance['vendor_name'] ?: '-' }}</td>
                                    <td class="table-td">
                                        <span class="block text-xs tabular-nums">{{ tanggal_id($maintenance['service_date']) }}</span>
                                        <span class="mt-0.5 block text-[10px] text-slate-400">Selesai: {{ $maintenance['completion_date'] ? tanggal_id($maintenance['completion_date']) : '-' }}</span>
                                    </td>
                                    <td class="table-td text-right text-xs font-semibold tabular-nums">{{ rupiah($maintenance['cost']) }}</td>
                                    <td class="table-td"><x-badge :tone="$statusTone">{{ $maintenance['status_label'] }}</x-badge></td>
                                    <td class="table-td text-right">
                                        @if (auth()->user()->isAdmin())
                                            <button
                                                type="button"
                                                class="icon-btn h-8 w-8"
                                                aria-label="Update service {{ $maintenance['item_name'] }}"
                                                @click="$dispatch('open-modal', 'maintenance-edit-{{ $maintenance['id'] }}')"
                                            >
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                        @endif
                                        <a href="{{ route('items.show', $maintenance['item_code']) }}" class="icon-btn h-8 w-8" aria-label="Lihat barang {{ $maintenance['item_name'] }}">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-3 md:hidden">
                @foreach ($maintenances as $maintenance)
                    @php
                        $statusTone = match ($maintenance['status']) {
                            'pending' => 'amber',
                            'in_progress' => 'sky',
                            'completed' => 'emerald',
                            default => 'slate',
                        };
                    @endphp
                    <div class="card p-4">
                        <a href="{{ route('items.show', $maintenance['item_code']) }}" class="block">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                                        <x-icon name="wrench" class="h-5 w-5" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $maintenance['item_name'] }}</p>
                                        <p class="mt-0.5 truncate font-mono text-[9px] text-slate-400">{{ $maintenance['item_code'] }} · {{ $maintenance['room_name'] }}</p>
                                    </div>
                                </div>
                                <x-badge :tone="$statusTone">{{ $maintenance['status_label'] }}</x-badge>
                            </div>
                            <p class="mt-3 line-clamp-2 text-[11px] leading-5 text-slate-600">{{ $maintenance['issue_description'] }}</p>
                            <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2.5 text-[10px] text-slate-400">
                                <span>{{ tanggal_id($maintenance['service_date']) }} · {{ $maintenance['vendor_name'] ?: 'Vendor belum ada' }}</span>
                                <span class="font-semibold tabular-nums text-slate-600">{{ rupiah($maintenance['cost']) }}</span>
                            </div>
                        </a>
                        @if (auth()->user()->isAdmin())
                            <div class="mt-3 flex justify-end border-t border-slate-100 pt-3">
                                <button
                                    type="button"
                                    class="btn btn-secondary touch-target"
                                    @click="$dispatch('open-modal', 'maintenance-edit-{{ $maintenance['id'] }}')"
                                >
                                    <x-icon name="pencil" class="h-4 w-4" />
                                    Update Status
                                </button>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal
            name="maintenance-form"
            title="Lapor Service"
            subtitle="Catat kerusakan barang dan kebutuhan perbaikan."
            :auto-open="$errors->hasAny(['maintenance_item_id', 'service_date', 'service_status', 'service_issue', 'service_vendor', 'service_cost'])"
        >
            <form id="maintenance-form" method="POST" action="{{ route('maintenances.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="redirect_to" value="maintenances">
                <div>
                    <label class="label" for="maintenance_item">Barang</label>
                    <select id="maintenance_item" name="maintenance_item_id" class="select" required>
                        <option value="">Pilih barang</option>
                        @foreach ($items as $asset)
                            <option value="{{ $asset['id'] }}" @selected((string) old('maintenance_item_id') === (string) $asset['id'])>{{ $asset['name'] }} · {{ $asset['item_code'] }}</option>
                        @endforeach
                    </select>
                    @error('maintenance_item_id')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="maintenance_date">Tanggal Lapor</label>
                        <input id="maintenance_date" name="service_date" type="date" value="{{ old('service_date', now()->toDateString()) }}" class="input" required>
                        @error('service_date')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="maintenance_status">Status Awal</label>
                        <select id="maintenance_status" name="service_status" class="select" required>
                            <option value="pending" @selected(old('service_status') === 'pending')>Pending</option>
                            <option value="in_progress" @selected(old('service_status') === 'in_progress')>In Progress</option>
                        </select>
                        @error('service_status')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="maintenance_issue">Keluhan / Kerusakan</label>
                    <textarea id="maintenance_issue" name="service_issue" rows="3" class="textarea" placeholder="Jelaskan gejala dan dampak kerusakan..." required>{{ old('service_issue') }}</textarea>
                    @error('service_issue')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="maintenance_vendor">Vendor</label>
                        <input id="maintenance_vendor" name="service_vendor" type="text" value="{{ old('service_vendor') }}" class="input" placeholder="Opsional">
                        @error('service_vendor')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="maintenance_cost">Estimasi Biaya (Rp)</label>
                        <input id="maintenance_cost" name="service_cost" type="number" min="0" step="1000" value="{{ old('service_cost', 0) }}" class="input tabular-nums" placeholder="0">
                        @error('service_cost')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'maintenance-form')">Batal</button>
                <button type="submit" form="maintenance-form" class="btn btn-primary">Simpan Laporan</button>
            </x-slot:footer>
        </x-modal>

        @if (auth()->user()->isAdmin())
            @foreach ($maintenances as $maintenance)
                <x-modal
                    name="maintenance-edit-{{ $maintenance['id'] }}"
                    title="Update Service"
                    subtitle="{{ $maintenance['item_name'] }} · {{ $maintenance['item_code'] }}"
                    :auto-open="$errors->hasAny(['update_status', 'update_completion_date', 'update_issue_description', 'update_service_date', 'update_cost']) && (string) old('editing_maintenance_id') === (string) $maintenance['id']"
                >
                    <form id="maintenance-edit-form-{{ $maintenance['id'] }}" method="POST" action="{{ route('maintenances.update', $maintenance['id']) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="editing_maintenance_id" value="{{ $maintenance['id'] }}">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label" for="update_service_date_{{ $maintenance['id'] }}">Tanggal Service</label>
                                <input id="update_service_date_{{ $maintenance['id'] }}" name="update_service_date" type="date" value="{{ old('update_service_date', $maintenance['service_date']) }}" class="input" required>
                                @error('update_service_date')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="label" for="update_completion_date_{{ $maintenance['id'] }}">Tanggal Selesai</label>
                                <input id="update_completion_date_{{ $maintenance['id'] }}" name="update_completion_date" type="date" value="{{ old('update_completion_date', $maintenance['completion_date']) }}" class="input">
                                @error('update_completion_date')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label class="label" for="update_issue_description_{{ $maintenance['id'] }}">Keluhan / Kerusakan</label>
                            <textarea id="update_issue_description_{{ $maintenance['id'] }}" name="update_issue_description" rows="3" class="textarea" required>{{ old('update_issue_description', $maintenance['issue_description']) }}</textarea>
                            @error('update_issue_description')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="update_action_taken_{{ $maintenance['id'] }}">Tindakan Perbaikan</label>
                            <textarea id="update_action_taken_{{ $maintenance['id'] }}" name="update_action_taken" rows="2" class="textarea" placeholder="Tindakan yang sudah dilakukan vendor...">{{ old('update_action_taken', $maintenance['action_taken']) }}</textarea>
                            @error('update_action_taken')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label" for="update_vendor_name_{{ $maintenance['id'] }}">Vendor</label>
                                <input id="update_vendor_name_{{ $maintenance['id'] }}" name="update_vendor_name" type="text" value="{{ old('update_vendor_name', $maintenance['vendor_name']) }}" class="input">
                                @error('update_vendor_name')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="label" for="update_cost_{{ $maintenance['id'] }}">Biaya (Rp)</label>
                                <input id="update_cost_{{ $maintenance['id'] }}" name="update_cost" type="number" min="0" step="1000" value="{{ old('update_cost', (int) $maintenance['cost']) }}" class="input tabular-nums">
                                @error('update_cost')
                                    <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label class="label" for="update_status_{{ $maintenance['id'] }}">Status</label>
                            <select id="update_status_{{ $maintenance['id'] }}" name="update_status" class="select" required>
                                @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $statusValue => $statusText)
                                    <option value="{{ $statusValue }}" @selected(old('update_status', $maintenance['status']) === $statusValue)>{{ $statusText }}</option>
                                @endforeach
                            </select>
                            @error('update_status')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </form>
                    <x-slot:footer>
                        <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'maintenance-edit-{{ $maintenance['id'] }}')">Batal</button>
                        <button type="submit" form="maintenance-edit-form-{{ $maintenance['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                    </x-slot:footer>
                </x-modal>
            @endforeach
        @endif
    </div>
@endsection
