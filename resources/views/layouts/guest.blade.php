<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1b33">
    <title>@yield('title', 'Masuk') · Inventori BNBR</title>

    <script>
        window.__flash = @json(
            session('status')
                ? ['type' => 'info', 'message' => session('status')]
                : (session('error') ? ['type' => 'error', 'message' => session('error')] : null)
        );
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-800 antialiased" x-data x-init="if (window.__flash?.message) $store.toast.push(window.__flash.message, window.__flash.type ?? 'info')">
    <div
        x-data
        x-cloak
        x-show="$store.toast.open"
        class="fixed inset-x-4 top-4 z-[70] flex justify-end sm:inset-x-auto sm:right-6"
        aria-live="polite"
    >
        <div class="flex w-full max-w-sm items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-pop animate-toast-in">
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <x-icon name="info" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-slate-900" x-text="$store.toast.type === 'error' ? 'Perhatian' : 'Berhasil'"></p>
                <p class="mt-0.5 text-xs leading-5 text-slate-600" x-text="$store.toast.message"></p>
            </div>
            <button type="button" class="icon-btn h-8 w-8 shrink-0 border-0 bg-transparent shadow-none" @click="$store.toast.open = false" aria-label="Tutup notifikasi">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    </div>

    <div class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
        {{-- Brand panel --}}
        <section class="relative hidden overflow-hidden bg-navy-950 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14">
            <div class="absolute inset-0 bg-dot-grid opacity-60"></div>
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-500/10 blur-3xl"></div>
            <div class="absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-sky-500/10 blur-3xl"></div>

            <div class="relative">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500 text-navy-950 shadow-lg shadow-emerald-500/20">
                        <x-icon name="box" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-base font-bold tracking-tight">Inventori BNBR</p>
                        <p class="text-[10px] font-medium uppercase tracking-[0.2em] text-white/45">Asset Management System</p>
                    </div>
                </div>

                <div class="mt-14 max-w-lg">
                    <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-300">
                        <x-icon name="sparkles" class="h-3.5 w-3.5" />
                        Fase 2 · Terhubung MySQL
                    </p>
                    <h1 class="text-4xl font-extrabold leading-[1.12] tracking-tight xl:text-[44px]">
                        Satu tempat untuk seluruh
                        <span class="text-emerald-400">aset perusahaan.</span>
                    </h1>
                    <p class="mt-4 max-w-md text-sm leading-7 text-white/55">
                        Kelola aset tetap dan barang habis pakai, lacak ruangan dan pemegang aset, catat riwayat service, serta cetak label QR/Barcode langsung dari satu sistem.
                    </p>
                </div>

                <ul class="mt-8 space-y-3 text-sm text-white/65">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Pelacakan lokasi, ruangan, dan pemegang aset
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Riwayat service, mutasi, dan nilai penyusutan
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/10 text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5" /></span>
                        Label QR/Barcode thermal 50×30mm &amp; A4 grid
                    </li>
                </ul>
            </div>

            <div class="relative mt-10 grid grid-cols-3 gap-3">
                @foreach ([['14', 'Aset aktif'], ['6', 'Kategori'], ['3', 'Lokasi']] as [$value, $label])
                    <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                        <p class="text-2xl font-bold tracking-tight text-white">{{ $value }}</p>
                        <p class="mt-1 text-[10px] font-medium uppercase tracking-[0.14em] text-white/40">{{ $label }}</p>
                    </div>
                @endforeach
            </div>

            <div class="relative mt-6 flex items-center justify-between rounded-2xl border border-white/10 bg-white/[0.04] p-4">
                <div>
                    <p class="text-xs font-semibold text-white">Preview label aset</p>
                    <p class="mt-1 text-[10px] text-white/40">Thermal 50 × 30 mm · QR prototipe</p>
                </div>
                <div class="flex items-center gap-3 rounded-xl bg-white p-2.5 text-navy-950 shadow-lg">
                    <x-qr-mark code="LPT-2024-0001" class="h-12 w-12" />
                    <div class="pr-1">
                        <p class="text-[8px] font-bold uppercase tracking-[0.16em] text-slate-400">Kode Aset</p>
                        <p class="font-mono text-[10px] font-bold">LPT-2024-0001</p>
                        <p class="mt-0.5 text-[8px] text-slate-400">Ruang IT · Lt. 3</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Form panel --}}
        <main class="flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="w-full max-w-md">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-navy-950 text-white">
                        <x-icon name="box" class="h-6 w-6" />
                    </span>
                    <div>
                        <p class="text-base font-bold tracking-tight text-slate-900">Inventori BNBR</p>
                        <p class="text-[10px] font-medium uppercase tracking-[0.18em] text-slate-400">Asset Management</p>
                    </div>
                </div>

                @yield('content')

                <p class="mt-8 text-center text-[11px] leading-5 text-slate-400">
                    Fase 2 · Autentikasi &amp; RBAC aktif · Data tersimpan di MySQL
                </p>
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
