@extends('layouts.app')

@section('title', 'Master Karyawan')
@section('topbar-title', 'Master Karyawan')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Karyawan"
            subtitle="Data karyawan pemegang aset. Karyawan tidak memiliki akun login; akun aplikasi dikelola di menu Akun Admin."
        >
            <x-slot:actions>
                <a href="{{ route('master.users') }}" class="btn btn-secondary">
                    <x-icon name="shield" class="h-4 w-4" />
                    Akun Admin
                </a>
                <a href="{{ route('master.employees.template') }}" class="btn btn-secondary">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh Template
                </a>
                <button type="button" class="btn btn-secondary" @click="$dispatch('open-modal', 'employee-import')">
                    <x-icon name="clipboard" class="h-4 w-4" />
                    Import Karyawan
                </button>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'employee-form')">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Karyawan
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

        @if (session('import_errors') && count(session('import_errors')) > 0)
            <div class="mb-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[11px] leading-5 text-amber-800">
                <p class="font-semibold">Sebagian baris import dilewati:</p>
                <ul class="mt-1 list-disc pl-4">
                    @foreach (session('import_errors') as $importError)
                        <li>{{ $importError }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-navy-50 text-navy-700"><x-icon name="users" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Total karyawan</p><p class="text-lg font-bold text-slate-900">{{ angka($totalEmployees) }}</p></div>
            </div>
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="user" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Memegang aset</p><p class="text-lg font-bold text-slate-900">{{ angka($assignedEmployees) }}</p></div>
            </div>
            <div class="card col-span-2 flex items-center gap-3 p-4 sm:col-span-1">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600"><x-icon name="clipboard" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Tanpa aset aktif</p><p class="text-lg font-bold text-slate-900">{{ angka(max($totalEmployees - $assignedEmployees, 0)) }}</p></div>
            </div>
        </div>

        <div class="card mb-4 p-4">
            <form method="GET" action="{{ route('master.employees') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="w-full sm:max-w-md">
                    <label for="q" class="label">Pencarian</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Nama atau email karyawan..." class="input pl-9">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <x-icon name="filter" class="h-4 w-4" />
                    Terapkan
                </button>
                <a href="{{ route('master.employees') }}" class="btn btn-ghost">Reset</a>
                <span class="text-xs text-slate-400 sm:ml-auto">{{ count($employees) }} karyawan ditampilkan</span>
            </form>
        </div>

        @if (count($employees) === 0)
            <div class="card">
                <x-empty-state icon="users" title="Belum ada karyawan" description="Tambahkan karyawan satu per satu atau import dari file Excel/CSV.">
                    <x-slot:action>
                        <button type="button" class="btn btn-secondary" @click="$dispatch('open-modal', 'employee-import')">Import Karyawan</button>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="table-th pl-5">Karyawan</th>
                                <th class="table-th">Email</th>
                                <th class="table-th">Aset Dipegang</th>
                                <th class="table-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($employees as $employee)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="table-td pl-5">
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[10px] font-bold text-navy-700">{{ strtoupper(substr($employee['name'], 0, 1)) }}</span>
                                            <span class="text-xs font-semibold text-slate-900">{{ $employee['name'] }}</span>
                                        </div>
                                    </td>
                                    <td class="table-td text-xs text-slate-600">{{ $employee['email'] }}</td>
                                    <td class="table-td">
                                        @if ($employee['assigned_count'] > 0)
                                            <span class="text-xs font-semibold text-slate-700">{{ $employee['assigned_count'] }} unit</span>
                                            <span class="mt-1 flex max-w-[260px] flex-wrap gap-1">
                                                @foreach ($employee['assigned_items'] as $assignedItem)
                                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[8px] text-slate-500" title="{{ $assignedItem['item_name'] }}">{{ $assignedItem['item_code'] }}</span>
                                                @endforeach
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'employee-edit-{{ $employee['id'] }}')" aria-label="Edit {{ $employee['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            <form method="POST" action="{{ route('master.employees.destroy', $employee['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus karyawan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" aria-label="Hapus {{ $employee['name'] }}">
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
                @foreach ($employees as $employee)
                    <div class="card p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[11px] font-bold text-navy-700">{{ strtoupper(substr($employee['name'], 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $employee['name'] }}</p>
                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $employee['email'] }}</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500">{{ $employee['assigned_count'] }} aset</span>
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'employee-edit-{{ $employee['id'] }}')" aria-label="Edit {{ $employee['name'] }}">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('master.employees.destroy', $employee['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus karyawan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" aria-label="Hapus {{ $employee['name'] }}">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal
            name="employee-form"
            title="Tambah Karyawan"
            subtitle="Karyawan tidak memiliki akun login. Cukup nama dan email."
            :auto-open="$errors->hasAny(['name', 'email']) && old('_entity') === 'employee'"
        >
            <form id="employee-form" method="POST" action="{{ route('master.employees.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="employee">

                <div>
                    <label class="label" for="employee_name">Nama Lengkap</label>
                    <input id="employee_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Nama karyawan" required>
                    @error('name')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label" for="employee_email">Email</label>
                    <input id="employee_email" name="email" type="email" value="{{ old('email') }}" class="input" placeholder="nama@perusahaan.com" required>
                    @error('email')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'employee-form')">Batal</button>
                <button type="submit" form="employee-form" class="btn btn-primary">Simpan Karyawan</button>
            </x-slot:footer>
        </x-modal>

        <x-modal
            name="employee-import"
            title="Import Karyawan"
            subtitle="Unggah file Excel (.xlsx) atau CSV dengan kolom nama dan email."
            :auto-open="$errors->hasAny(['file'])"
        >
            <form id="employee-import-form" method="POST" action="{{ route('master.employees.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="label" for="employee_file">File Import</label>
                    <input id="employee_file" name="file" type="file" accept=".xlsx,.xls,.csv" class="input file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-700" required>
                    @error('file')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 text-[11px] leading-5 text-slate-500">
                    <p class="font-semibold text-slate-700">Format file</p>
                    <ul class="mt-1 list-disc pl-4">
                        <li>Baris pertama adalah heading: <span class="font-mono">nama</span>, <span class="font-mono">email</span> (bisa juga di baris setelah judul laporan).</li>
                        <li>Email yang sudah ada akan memperbarui nama karyawan.</li>
                        <li>Maksimal 5.000 baris dan ukuran file 5 MB.</li>
                        <li><strong>Tutup file di Excel sebelum upload</strong> agar file tidak terkunci.</li>
                        <li>Gunakan tombol <strong>Unduh Template</strong> untuk contoh format.</li>
                    </ul>
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'employee-import')">Batal</button>
                <button type="submit" form="employee-import-form" class="btn btn-primary">Import Sekarang</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($employees as $employee)
            <x-modal
                name="employee-edit-{{ $employee['id'] }}"
                title="Edit {{ $employee['name'] }}"
                subtitle="Perbarui nama atau email karyawan."
                :auto-open="$errors->hasAny(['name', 'email']) && old('_entity') === 'employee-'.$employee['id']"
            >
                <form id="employee-edit-form-{{ $employee['id'] }}" method="POST" action="{{ route('master.employees.update', $employee['id']) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_entity" value="employee-{{ $employee['id'] }}">

                    <div>
                        <label class="label" for="employee_name_{{ $employee['id'] }}">Nama Lengkap</label>
                        <input id="employee_name_{{ $employee['id'] }}" name="name" type="text" value="{{ old('name', $employee['name']) }}" class="input" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="employee_email_{{ $employee['id'] }}">Email</label>
                        <input id="employee_email_{{ $employee['id'] }}" name="email" type="email" value="{{ old('email', $employee['email']) }}" class="input" required>
                        @error('email')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'employee-edit-{{ $employee['id'] }}')">Batal</button>
                    <button type="submit" form="employee-edit-form-{{ $employee['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                </x-slot:footer>
            </x-modal>
        @endforeach
    </div>
@endsection
