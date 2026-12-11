@extends('layouts.app')

@section('title', 'Akun Admin')
@section('topbar-title', 'Akun Admin')

@section('content')
    <div>
        <x-page-header
            eyebrow="Master data"
            title="Akun Admin"
            subtitle="Akun login Admin GA/IT. Data karyawan dan pemegang aset dikelola di menu Karyawan."
        >
            <x-slot:actions>
                <a href="{{ route('master.employees') }}" class="btn btn-secondary">
                    <x-icon name="users" class="h-4 w-4" />
                    Kelola Karyawan
                </a>
                <button type="button" class="btn btn-primary" @click="$dispatch('open-modal', 'user-form')" x-show="$store.demo.can('master')" x-cloak>
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Akun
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

        <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
            <div class="card flex items-center gap-3 p-4">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-navy-50 text-navy-700"><x-icon name="shield" class="h-5 w-5" /></span>
                <div><p class="text-[10px] uppercase tracking-wider text-slate-400">Akun aktif</p><p class="text-lg font-bold text-slate-900">{{ count($users) }}</p></div>
            </div>
            <div class="card col-span-2 flex items-center gap-3 p-4 sm:col-span-2">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="info" class="h-5 w-5" /></span>
                <p class="text-[11px] leading-5 text-slate-500">Semua akun login di aplikasi ini memakai akses <span class="font-semibold text-slate-700">Admin GA/IT</span>. Karyawan tidak perlu akun login.</p>
            </div>
        </div>

        @if (count($users) === 0)
            <div class="card">
                <x-empty-state icon="users" title="Belum ada akun admin" description="Tambahkan minimal satu akun Admin GA/IT untuk mengelola aplikasi." />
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
                                    <td class="table-td text-xs">{{ $user['department'] ?: '-' }}</td>
                                    <td class="table-td"><x-role-badge :role="$user['role']" /></td>
                                    <td class="table-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'user-edit-{{ $user['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $user['name'] }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </button>
                                            @if (auth()->id() !== $user['id'])
                                                <form method="POST" action="{{ route('master.users.destroy', $user['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus akun admin ini?')">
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
                                    <p class="mt-0.5 text-[10px] text-slate-400">{{ $user['department'] ?: '-' }}</p>
                                </div>
                            </div>
                            <x-role-badge :role="$user['role']" />
                        </div>
                        <div class="mt-3 flex items-center justify-end gap-1.5 border-t border-slate-100 pt-3">
                            <button type="button" class="icon-btn h-8 w-8" @click="$dispatch('open-modal', 'user-edit-{{ $user['id'] }}')" x-show="$store.demo.can('master')" x-cloak aria-label="Edit {{ $user['name'] }}">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            @if (auth()->id() !== $user['id'])
                                <form method="POST" action="{{ route('master.users.destroy', $user['id']) }}" class="inline-flex" onsubmit="return confirm('Hapus akun admin ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn h-8 w-8 hover:border-rose-200 hover:text-rose-600" x-show="$store.demo.can('master')" x-cloak aria-label="Hapus {{ $user['name'] }}">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <x-modal
            name="user-form"
            title="Tambah Akun Admin"
            subtitle="Akun ini otomatis memakai akses Admin GA/IT."
            :auto-open="$errors->any() && old('_entity') === 'user'"
        >
            <form id="user-form" method="POST" action="{{ route('master.users.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="_entity" value="user">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="user_name">Nama Lengkap</label>
                        <input id="user_name" name="name" type="text" value="{{ old('name') }}" class="input" placeholder="Nama admin" required>
                        @error('name')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="label" for="user_department">Departemen</label>
                        <input id="user_department" name="department" type="text" value="{{ old('department') }}" class="input" placeholder="General Affairs / IT">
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
                <div>
                    <label class="label" for="user_password">Password</label>
                    <input id="user_password" name="password" type="password" class="input" placeholder="Minimal 8 karakter">
                    @error('password')
                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
            <x-slot:footer>
                <button type="button" class="btn btn-secondary" @click="$dispatch('close-modal', 'user-form')">Batal</button>
                <button type="submit" form="user-form" class="btn btn-primary">Simpan Akun</button>
            </x-slot:footer>
        </x-modal>

        @foreach ($users as $user)
            <x-modal
                name="user-edit-{{ $user['id'] }}"
                title="Edit {{ $user['name'] }}"
                subtitle="Perbarui data akun Admin GA/IT."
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
                    <div>
                        <label class="label" for="user_password_{{ $user['id'] }}">Password Baru</label>
                        <input id="user_password_{{ $user['id'] }}" name="password" type="password" class="input" placeholder="Kosongkan jika tidak diubah">
                        @error('password')
                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                        @enderror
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
