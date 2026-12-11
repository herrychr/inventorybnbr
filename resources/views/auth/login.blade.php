@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <script type="application/json" id="login-email-data">@json(old('email', 'admin@inventori.test'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

    <div
        x-data="{
            showPassword: false,
            submitting: false,
            selected: 'admin',
            email: JSON.parse(document.getElementById('login-email-data').textContent),
            password: 'demo12345',
            fill(role) {
                const accounts = {
                    admin: ['admin@inventori.test', 'demo12345'],
                    finance: ['siti.finance@inventori.test', 'demo12345'],
                    staff: ['budi.it@inventori.test', 'demo12345'],
                };

                if (! accounts[role]) {
                    return;
                }

                this.selected = role;
                this.email = accounts[role][0];
                this.password = accounts[role][1];
            },
        }"
    >
        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-emerald-600">Selamat datang kembali</p>
        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Masuk ke dashboard</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Gunakan akun yang terdaftar. Menu dan aksi mengikuti role akun Anda.
        </p>

        <div class="card mt-6 p-5 sm:p-6">
            <p class="label mb-2">Akun demo cepat</p>

            <div class="grid grid-cols-3 gap-2">
                @foreach (['admin' => ['Admin', 'shield'], 'finance' => ['Finance', 'currency'], 'staff' => ['Staff', 'user']] as $roleKey => [$roleLabel, $roleIcon])
                    <button
                        type="button"
                        @click="fill('{{ $roleKey }}')"
                        :aria-pressed="selected === '{{ $roleKey }}'"
                        :class="selected === '{{ $roleKey }}'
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
                <p class="text-[11px] leading-5 text-slate-500">
                    Akun seed memakai password <span class="font-mono font-semibold text-slate-700">demo12345</span>. Klik salah satu peran untuk mengisi email demo.
                </p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4" @submit="submitting = true">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-[11px] leading-5 text-rose-700">
                        <p class="font-semibold">Gagal masuk</p>
                        <ul class="mt-1 list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label for="email" class="label">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        x-model="email"
                        autocomplete="username"
                        required
                        class="input"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="password" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</label>
                        <button type="button" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700" @click="$store.toast.push('Reset password mandiri belum tersedia. Hubungi Admin GA / IT.')">
                            Lupa password?
                        </button>
                    </div>

                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            x-model="password"
                            :type="showPassword ? 'text' : 'password'"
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
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" checked>
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn btn-primary w-full touch-target" :disabled="submitting">
                    <span x-show="! submitting">Masuk ke Dashboard</span>
                    <span x-show="submitting" x-cloak class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                        </svg>
                        Memverifikasi akun...
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4" x-show="! submitting" />
                </button>
            </form>

            <div class="mt-5 flex items-center justify-between gap-3 border-t border-slate-100 pt-4 text-[11px]">
                <span class="inline-flex items-center gap-1.5 text-slate-400">
                    <x-icon name="shield" class="h-3.5 w-3.5" />
                    Autentikasi aktif
                </span>
                <span class="inline-flex items-center gap-1 font-semibold text-emerald-600">
                    <x-icon name="users" class="h-3.5 w-3.5" />
                    RBAC Admin · Finance · Staff
                </span>
            </div>
        </div>

        <p class="mt-4 text-center text-[11px] leading-5 text-slate-400">
            Kredensial demo hanya untuk lingkungan lokal. Ganti password default sebelum dipakai di produksi.
        </p>
    </div>
@endsection
