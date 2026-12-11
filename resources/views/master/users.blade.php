@extends('layouts.app')

@section('title', 'Master Pengguna')
@section('topbar-title', 'Master Pengguna')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Pengguna"
            subtitle="Kelola karyawan yang dapat mengakses sistem dan memegang aset perusahaan."
        >
            <x-slot:actions>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'user-form')" x-show="$store.demo.can('master')" x-cloak>
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Pengguna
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

        <div class="mb-4 flex flex-wrap items-center gap-1.5">
            @php
                $roleTabs = [
                    null => ['label' => 'Semua', 'count' => collect($roleCounts)->sum()],
                    'admin' => ['label' => 'Admin', 'count' => $roleCounts['admin'] ?? 0],
                    'finance' => ['label' => 'Finance', 'count' => $roleCounts['finance'] ?? 0],
                    'staff' => ['label' => 'Staff', 'count' => $roleCounts['staff'] ?? 0],
                ];
            @endphp

            @foreach ($roleTabs as $roleKey => $roleTab)
                <a
                    href="{{ route('master.users', $roleKey ? ['role' => $roleKey] : []) }}"
                    class="inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-xs font-semibold transition {{ (string) $role === (string) $roleKey ? 'border-navy-900 bg-navy-950 text-white' : 'border-slate-200 bg-white text-slate-500 hover:border-slate-300 hover:text-slate-900' }}"
                >
                    {{ $roleTab['label'] }}
                    <span class="rounded-full px-1.5 py-0.5 text-[9px] tabular-nums {{ (string) $role === (string) $roleKey ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $roleTab['count'] }}</span>
                </a>
            @endforeach
        </div>

        @if (count($users) === 0)
            <div class="card">
                <x-empty-state icon="users" title="Tidak ada pengguna" description="Belum ada pengguna dengan role yang dipilih.">
                    <x-slot:action>
                        <a href="{{ route('master.users') }}" class="btn btn-secondary">Reset Filter</a>
                    </x-slot:action>
                </x-empty-state>
            </div>
        @else
            <div class="card hidden overflow-hidden md:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="table-th pl-5">Pengguna</th>
                                <th class="table-th">Departemen</th>
                                <th class="table-th">Role</th>
                                <th class="table-th">Aset Dipegang</th>
                                <th class="table-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($users as $user)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="table-td pl-5">
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[10px] font-bold text-navy-700">{{ strtoupper(substr($user['name'], 0, 1)) }}</span>
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-semibold text-slate-900">{{ $user['name'] }}</p>
                                                <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $user['email'] }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="table-td text-xs">{{ $user['department'] }}</td>
                                    <td class="table-td"><x-role-badge :role="$user['role']" /></td>
                                    <td class="table-td">
                                        @if ($user['assigned_count'] > 0)
                                            <span class="text-xs font-semibold text-slate-700">{{ $user['assigned_count'] }} unit</span>
                                            <span class="mt-1 flex max-w-[220px] flex-wrap gap-1">
                                                @foreach ($user['assigned_items'] as $assignedCode)
                                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-[8px] text-slate-500">{{ $assignedCode }}</span>
                                                @endforeach
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'user-edit-{{ $user['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $user['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            @if (auth()->id() !== $user['id'])
                                                <form method="POST" action="{{ route('master.users.destroy', $user['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus pengguna ini? Riwayat assignment pengguna ikut terhapus.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $user['name'] }}">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-3 md:hidden">
                @foreach ($users as $user)
                    <div class="card p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-50 text-[11px] font-bold text-navy-700">{{ strtoupper(substr($user['name'], 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $user['name'] }}</p>
                                    <p class="mt-0.5 truncate text-[10px] text-slate-400">{{ $user['email'] }}</p>
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $user['department'] }}</p>
                                </div>
                            </div>
                            <x-role-badge :role="$user['role']" />
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                            <p class="text-[10px] text-slate-400">{{ $user['assigned_count'] }} aset dipegang</p>
                            <div class="flex items-center gap-1.5">
                                <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'user-edit-{{ $user['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $user['name'] }}">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </button>
                                @if (auth()->id() !== $user['id'])
                                    <form method="POST" action="{{ route('master.users.destroy', $user['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus pengguna ini? Riwayat assignment pengguna ikut terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $user['name'] }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal
            name="user-form"
            title="Tambah Pengguna"
            subtitle="Role menentukan hak akses pengguna."
            :auto-open="$errors->any() && old('_entity') === 'user'"
        >
            <form id="user-form" method="POST" action="{{ route('master.users.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="user">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="user_name">Nama Lengkap</label>
                        <input id="user_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Nama karyawan" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="user_department">Departemen</label>
                        <input id="user_department" name="department" type="text" value="{{ old('department') }}" class="input" placeholder="Finance / IT / GA">
                        @error('department')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div>
                    <label class="label" for="user_email">Email</label>
                    <input id="user_email" name="email" type="email" value="{{ old('email') }}" class="input" placeholder="nama@perusahaan.com" required>
                    @error('email')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="user_role">Role</label>
                        <select id="user_role" name="role" class="select">
                            <option value="admin" @selected(old('role') === 'admin')>Admin GA / IT</option>
                            <option value="finance" @selected(old('role') === 'finance')>Finance</option>
                            <option value="staff" @selected(old('role', 'staff') === 'staff')>Staff</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="user_password">Password</label>
                        <input id="user_password" name="password" type="password" class="input" placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'user-form')">Batal</button>
                <button type="submit" form="user-form" class="btn btn-primary">Simpan Pengguna</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($users as $user)
            <x-modal
                name="user-edit-{{ $user['id'] }}"
                title="Edit {{ $user['name'] }}"
                subtitle="Perbarui data pengguna dan hak akses."
                :auto-open="$errors->any() && old('_entity') === 'user-'.$user['id']"
            >
                <form id="user-edit-form-{{ $user['id'] }}" method="POST" action="{{ route('master.users.update', $user['id']) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_entity" value="user-{{ $user['id'] }}">

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="user_name_{{ $user['id'] }}">Nama Lengkap</label>
                            <input id="user_name_{{ $user['id'] }}" name="name" type="text" value="{{ old('name', $user['name']) }}" class="input" required>
                            @error('name')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="user_department_{{ $user['id'] }}">Departemen</label>
                            <input id="user_department_{{ $user['id'] }}" name="department" type="text" value="{{ old('department', $user['department']) }}" class="input">
                            @error('department')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="label" for="user_email_{{ $user['id'] }}">Email</label>
                        <input id="user_email_{{ $user['id'] }}" name="email" type="email" value="{{ old('email', $user['email']) }}" class="input" required>
                        @error('email')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="user_role_{{ $user['id'] }}">Role</label>
                            <select id="user_role_{{ $user['id'] }}" name="role" class="select">
                                <option value="admin" @selected(old('role', $user['role']) === 'admin')>Admin GA / IT</option>
                                <option value="finance" @selected(old('role', $user['role']) === 'finance')>Finance</option>
                                <option value="staff" @selected(old('role', $user['role']) === 'staff')>Staff</option>
                            </select>
                            @error('role')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="label" for="user_password_{{ $user['id'] }}">Password Baru</label>
                            <input id="user_password_{{ $user['id'] }}" name="password" type="password" class="input" placeholder="Kosongkan jika tidak diubah">
                            @error('password')
                                <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'user-edit-{{ $user['id'] }}')">Batal</button>
                    <button type="submit" form="user-edit-form-{{ $user['id'] }}" class="btn btn-primary">Simpan Perubahan</button>
                </x-slot:footer>
            </x-modal>
        @endforeach
    </div>
@endsection
