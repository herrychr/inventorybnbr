@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div x-data="{ showPassword: false, submitting: false }">
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">Selamat datang kembali</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Masuk ke dashboard</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Gunakan akun demo untuk menjelajahi prototipe Fase 1. Tidak ada autentikasi nyata pada tahap ini.
        </p>

        <div class="card mt-6 p-5 sm:p-6">
            <p class="label mb-2">Pilih peran demo</p>

            <div class="grid grid-cols-3 gap-2">
                @foreach (['admin' => ['Admin', 'shield'], 'finance' => ['Finance', 'currency'], 'staff' => ['Staff', 'user']] as $roleKey => [$roleLabel, $roleIcon])
                    <button
                        type="button"
                        @click="$store.demo.setRole('{{ $roleKey }}')"
                        :aria-pressed="$store.demo.role === '{{ $roleKey }}'"
                        :class="$store.demo.role === '{{ $roleKey }}'
                            ? 'border-emerald-500 bg-emerald-50 text-emerald-700 ring-1 ring-emerald-500'
                            : 'border-slate-200 bg-white text-slate-500 hover:border-slate-300 hover:text-slate-800'"
                        class="flex flex-col items-center gap-1.5 rounded-xl border px-2 py-3 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                    >
                        <x-icon :name="$roleIcon" class="h-5 w-5" />
                        {{ $roleLabel }}
                    </button>
                @endforeach
            </div>

            <div class="mt-3 flex items-start gap-2 rounded-xl bg-slate-50 p-3">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                <p class="text-[11px] leading-5 text-slate-500" x-text="$store.demo.description">
                    Akses penuh ke master data, barang, mutasi, service, dan cetak label.
                </p>
            </div>

            <form
                class="mt-5 space-y-4"
                @submit.prevent="
                    submitting = true;
                    $store.toast.push('Login demo berhasil. Selamat datang, ' + $store.demo.userName + '!');
                    setTimeout(() => { window.location.href = '{{ route('dashboard') }}'; }, 450);
                "
            >
                <div>
                    <label for="email" class="label">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        autocomplete="username"
                        required
                        class="input"
                        :value="$store.demo.role === 'finance'
                            ? 'siti.finance@inventori.test'
                            : ($store.demo.role === 'staff' ? 'budi.it@inventori.test' : 'admin@inventori.test')"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="password" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</label>
                        <button type="button" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700" @click="$store.toast.push('Reset password akan tersedia di Fase 2.')">
                            Lupa password?
                        </button>
                    </div>

                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            value="demo12345"
                            autocomplete="current-password"
                            required
                            class="input pr-12"
                        >
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-xl text-slate-400 transition hover:text-slate-700"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                        >
                            <x-icon name="eye" class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-500">
                    <input type="checkbox" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" checked>
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary w-full touch-target" :disabled="submitting">
                    <span x-show="! submitting">Masuk sebagai <span x-text="$store.demo.roleLabel"></span></span>
                    <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                        </svg>
                        Membuka dashboard...
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4" x-show="! submitting" />
                </button>
            </form>

            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 text-[11px]">
                <span class="inline-flex items-center gap-1.5 text-slate-400">
                    <x-icon name="shield" class="h-3.5 w-3.5" />
                    Mode prototype
                </span>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 font-semibold text-emerald-600 hover:text-emerald-700">
                    Langsung lihat dashboard
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </div>

        <p class="mt-4 text-center text-[11px] leading-5 text-slate-400">
            Kredensial demo sudah terisi otomatis. Autentikasi asli dan pembatasan role diterapkan pada Fase 2.
        </p>
    </div>
@endsection
