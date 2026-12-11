<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0b1b33">
    <title>@yield('title', 'Dashboard') · Inventori BNBR</title>

    <script>
        window.__authUser = {
            name: @json(auth()->user()?->name),
            role: @json(auth()->user()?->role),
            roleLabel: @json(auth()->user()?->roleLabel()),
            initials: @json(auth()->user()?->initials()),
        };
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
<body
    class="min-h-full font-sans text-slate-800 antialiased"
    x-data="{ sidebarOpen: false }"
    x-init="if (window.__flash?.message) $store.toast.push(window.__flash.message, window.__flash.type ?? 'info')"
    x-on:keydown.escape.window="sidebarOpen = false"
>
    <a href="#main-content" class="sr-only z-[80] rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
        Lewati ke konten
    </a>

    @php($lowStockAlertCount = \App\Support\InventoryData::lowStockCount())

    {{-- Global toast --}}
    <div
        x-data
        x-cloak
        x-show="$store.toast.open"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="fixed inset-x-4 top-4 z-[70] flex justify-end sm:inset-x-auto sm:right-6"
        aria-live="polite"
    >
        <div class="flex w-full max-w-sm items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-pop animate-toast-in">
            <span
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                :class="$store.toast.type === 'error' ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600'"
            >
                <x-icon name="check-circle" class="h-5 w-5" x-show="$store.toast.type !== 'error'" />
                <x-icon name="alert-circle" class="h-5 w-5" x-show="$store.toast.type === 'error'" x-cloak />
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

    {{-- Desktop sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-navy-950 md:flex">
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/10 px-5">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 text-navy-950 shadow-lg shadow-emerald-500/20">
                <x-icon name="box" class="h-5 w-5" />
            </span>
            <div class="min-w-0">
                <p class="truncate text-sm font-bold tracking-tight text-white">Inventori BNBR</p>
                <p class="truncate text-[10px] font-medium uppercase tracking-[0.16em] text-white/40">Asset Management</p>
            </div>
        </div>

        <x-nav-menu :low-stock-count="$lowStockAlertCount" />

        <div class="shrink-0 border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/[0.04] p-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-xs font-bold text-emerald-300" x-text="$store.demo.initials">AG</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-white" x-text="$store.demo.userName">Admin GA / IT</p>
                    <p class="truncate text-[10px] text-white/40" x-text="$store.demo.roleLabel">Admin GA / IT</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-white/40 transition hover:text-white" aria-label="Keluar">
                        <x-icon name="logout" class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile drawer --}}
    <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-50 md:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi">
        <div
            x-show="sidebarOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-navy-950/60 backdrop-blur-sm"
            @click="sidebarOpen = false"
        ></div>

        <aside
            x-show="sidebarOpen"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 flex w-72 max-w-[85vw] flex-col bg-navy-950"
        >
            <div class="flex h-16 shrink-0 items-center justify-between gap-3 border-b border-white/10 px-5">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500 text-navy-950">
                        <x-icon name="box" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-white">Inventori BNBR</p>
                        <p class="text-[10px] uppercase tracking-[0.16em] text-white/40">Fase 4 · Finance & reporting</p>
                    </div>
                </div>
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-white/60 hover:bg-white/10 hover:text-white" @click="sidebarOpen = false" aria-label="Tutup menu">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <x-nav-menu :low-stock-count="$lowStockAlertCount" />

            <div class="shrink-0 border-t border-white/10 p-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-white/35">Akun aktif</p>
                <div class="mt-2 flex items-center gap-2 rounded-lg border border-white/10 px-3 py-2">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-400/15 text-[10px] font-bold text-emerald-200" x-text="$store.demo.initials"></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[11px] font-semibold text-white" x-text="$store.demo.userName"></p>
                        <p class="truncate text-[10px] text-white/40" x-text="$store.demo.roleLabel"></p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-white/10 px-3 py-2 text-xs font-semibold text-white/60 transition hover:bg-white/5 hover:text-white">
                        <x-icon name="logout" class="h-4 w-4" />
                        Keluar
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <div class="md:pl-64">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur">
            {{-- Mobile topbar --}}
            <div class="flex h-16 items-center gap-3 px-4 md:hidden">
                <button type="button" class="icon-btn shrink-0" @click="sidebarOpen = true" aria-label="Buka menu">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-emerald-600">Inventori BNBR</p>
                    <p class="truncate text-sm font-bold text-slate-900">@yield('topbar-title', 'Dashboard')</p>
                </div>
                <a href="{{ route('items.index') }}" class="icon-btn shrink-0" aria-label="Cari barang">
                    <x-icon name="search" class="h-5 w-5" />
                </a>
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-navy-900 text-xs font-bold text-white" x-text="$store.demo.initials">AG</span>
            </div>

            {{-- Desktop topbar --}}
            <div class="hidden h-16 items-center justify-between gap-6 px-8 md:flex">
                <div class="min-w-0">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">Inventori BNBR</p>
                    <p class="truncate text-sm font-bold text-slate-900">@yield('topbar-title', 'Dashboard')</p>
                </div>

                <div class="flex flex-1 items-center justify-end gap-3">
                    <form action="{{ route('items.index') }}" method="GET" class="relative w-full max-w-xs">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <x-icon name="search" class="h-4 w-4" />
                        </span>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama / kode barang..." class="input h-10 pl-9 text-xs" aria-label="Cari barang">
                    </form>

                    <a
                        href="{{ $lowStockAlertCount > 0 ? route('items.index', ['type' => 'consumable', 'low_stock' => 1]) : route('dashboard') }}"
                        class="icon-btn relative h-10 w-10"
                        aria-label="{{ $lowStockAlertCount > 0 ? $lowStockAlertCount.' barang stok menipis' : 'Notifikasi' }}"
                        title="{{ $lowStockAlertCount > 0 ? $lowStockAlertCount.' barang stok menipis' : 'Tidak ada notifikasi baru' }}"
                    >
                        <x-icon name="bell" class="h-5 w-5" />
                        @if ($lowStockAlertCount > 0)
                            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white"></span>
                        @endif
                    </a>

                    <div x-data="{ open: false }" class="relative">
                        <button type="button" class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1.5 pl-1.5 pr-3 shadow-sm transition hover:border-slate-300" @click="open = !open">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-navy-900 text-[11px] font-bold text-white" x-text="$store.demo.initials">AG</span>
                            <span class="hidden text-left lg:block">
                                <span class="block text-xs font-semibold leading-4 text-slate-900" x-text="$store.demo.userName">Admin GA / IT</span>
                                <span class="block text-[10px] leading-4 text-slate-400" x-text="$store.demo.roleLabel">Admin GA / IT</span>
                            </span>
                            <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                        </button>

                        <div
                            x-cloak
                            x-show="open"
                            x-transition
                            @click.outside="open = false"
                            class="absolute right-0 mt-2 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-pop"
                        >
                            <div class="border-b border-slate-100 px-4 py-3">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Akun aktif</p>
                                <p class="mt-1 text-xs font-semibold text-slate-900" x-text="$store.demo.userName"></p>
                                <p class="mt-0.5 text-[10px] text-slate-400" x-text="$store.demo.roleLabel"></p>
                            </div>
                            <div class="p-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                                        <x-icon name="logout" class="h-4 w-4" />
                                        Keluar dari sistem
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main id="main-content" class="mx-auto w-full max-w-7xl px-4 pb-28 pt-6 sm:px-6 md:px-8 md:pb-12 md:pt-8">
            @yield('content')

            <footer class="mt-10 flex flex-col gap-1 border-t border-slate-200/70 pt-4 text-[11px] text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>Fase 4 · Penyusutan, alert stok, dan laporan Excel/PDF.</p>
                <p>Laravel 13 · Tailwind CSS · Alpine.js</p>
            </footer>
        </main>
    </div>

    {{-- Mobile bottom nav --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur md:hidden safe-bottom" aria-label="Navigasi utama mobile">
        <div class="grid h-[64px] grid-cols-5 items-end">
            <a href="{{ route('dashboard') }}" class="flex h-full flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-slate-400' }}">
                <x-icon name="dashboard" class="h-5 w-5" />
                Dashboard
            </a>

            <a href="{{ route('items.index') }}" class="flex h-full flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('items.*') ? 'text-emerald-600' : 'text-slate-400' }}">
                <x-icon name="box" class="h-5 w-5" />
                Barang
            </a>

            <div class="relative flex h-full items-end justify-center">
                <a href="{{ route('scan.index') }}" class="-mb-5 flex h-14 w-14 flex-col items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg shadow-emerald-600/30 ring-4 ring-slate-100" aria-label="Scan QR">
                    <x-icon name="scan" class="h-6 w-6" />
                </a>
                <span class="absolute bottom-2 text-[10px] font-semibold text-slate-500">Scan</span>
            </div>

            <a href="{{ route('labels.index') }}" x-show="$store.demo.can('labels')" x-cloak class="flex h-full flex-col items-center justify-center gap-1 text-[10px] font-semibold {{ request()->routeIs('labels.*') ? 'text-emerald-600' : 'text-slate-400' }}">
                <x-icon name="printer" class="h-5 w-5" />
                Label
            </a>

            <button type="button" @click="sidebarOpen = true" class="flex h-full flex-col items-center justify-center gap-1 text-[10px] font-semibold text-slate-400">
                <x-icon name="menu" class="h-5 w-5" />
                Menu
            </button>
        </div>
    </nav>

    @stack('modals')
    @stack('scripts')
</body>
</html>
