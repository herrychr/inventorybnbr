@extends('layouts.app')

@section('title', 'Scan QR')
@section('topbar-title', 'Scan QR')

@section('content')
    <script type="application/json" id="scan-samples-data">@json($samples, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
    <script type="application/json" id="scan-recent-data">@json($recentScans, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

    <div x-data="scanPage(
        JSON.parse(document.getElementById('scan-samples-data').textContent),
        JSON.parse(document.getElementById('scan-recent-data').textContent),
        '{{ route('items.scan', ['item_code' => '__CODE__']) }}'
    )">
        <x-page-header
            eyebrow="Scan-to-view"
            title="Scan QR Barang"
            subtitle="Arahkan kamera ke QR code pada stiker, atau masukkan kode barang secara manual untuk membuka detail."
        >
            <x-slot:actions>
                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                    <x-icon name="box" class="h-4 w-4" />
                    Daftar Barang
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="grid gap-5 xl:grid-cols-5">
            {{-- Camera --}}
            <div class="xl:col-span-3">
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Kamera Scanner</h2>
                            <p class="mt-0.5 text-[11px] text-slate-400">Kamera scanner · decoding QR via html5-qrcode</p>
                        </div>
                        <x-badge tone="emerald">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" x-show="status === 'active'" x-cloak></span>
                            <span x-text="status === 'active' ? 'Kamera aktif' : (status === 'loading' ? 'Menghubungkan...' : 'Siap')"></span>
                        </x-badge>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-navy-950 sm:aspect-video">
                            <div
                                id="scan-reader"
                                x-ref="reader"
                                x-show="status === 'active' || status === 'loading'"
                                class="absolute inset-0 h-full w-full overflow-hidden bg-navy-950"
                            ></div>

                            {{-- Idle / error states --}}
                            <div x-show="status !== 'active'" class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br from-navy-900 via-navy-950 to-navy-950 px-6 text-center">
                                <template x-if="status === 'idle' || status === 'denied' || status === 'unsupported'">
                                    <div class="flex flex-col items-center">
                                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl border border-white/10 bg-white/5 text-white/70">
                                            <x-icon :name="'camera'" class="h-7 w-7" />
                                        </span>
                                        <p class="mt-4 text-sm font-semibold text-white" x-text="status === 'denied' ? 'Akses kamera ditolak' : (status === 'unsupported' ? 'Kamera tidak didukung' : 'Kamera belum aktif')"></p>
                                        <p class="mt-1 max-w-xs text-[11px] leading-5 text-white/45" x-text="status === 'idle' ? 'Aktifkan kamera untuk melihat preview scanner. Izin kamera hanya dipakai di browser Anda.' : (error || 'Gunakan input kode manual di bawah.')"></p>
                                        <button type="button" class="btn btn-primary mt-4" @click="startCamera()">
                                            <x-icon name="camera" class="h-4 w-4" />
                                            <span x-text="status === 'idle' ? 'Aktifkan Kamera' : 'Coba Lagi'"></span>
                                        </button>
                                        <p class="mt-3 text-[10px] text-white/25">Butuh HTTPS atau localhost</p>
                                    </div>
                                </template>

                                <template x-if="status === 'loading'">
                                    <div class="flex flex-col items-center">
                                        <span class="inline-flex h-16 w-16 items-center justify-center rounded-2xl border border-emerald-400/20 bg-emerald-400/10 text-emerald-300">
                                            <svg class="h-7 w-7 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
                                            </svg>
                                        </span>
                                        <p class="mt-4 text-sm font-semibold text-white">Menghubungkan kamera...</p>
                                        <p class="mt-1 text-[11px] text-white/40">Izinkan akses kamera pada dialog browser.</p>
                                    </div>
                                </template>
                            </div>

                            {{-- Active overlay --}}
                            <div x-show="status === 'active'" x-cloak class="absolute inset-0">
                                <div class="absolute inset-0 bg-navy-950/30"></div>
                                <div class="absolute left-[12%] right-[12%] top-1/2 h-0.5 -translate-y-1/2 animate-pulse bg-emerald-400 shadow-[0_0_18px_rgba(52,211,153,0.9)]"></div>
                                <span class="absolute left-[12%] top-[20%] h-8 w-8 rounded-tl-lg border-l-2 border-t-2 border-emerald-300"></span>
                                <span class="absolute right-[12%] top-[20%] h-8 w-8 rounded-tr-lg border-r-2 border-t-2 border-emerald-300"></span>
                                <span class="absolute bottom-[22%] left-[12%] h-8 w-8 rounded-bl-lg border-b-2 border-l-2 border-emerald-300"></span>
                                <span class="absolute bottom-[22%] right-[12%] h-8 w-8 rounded-br-lg border-b-2 border-r-2 border-emerald-300"></span>
                                <div class="absolute inset-x-0 bottom-4 flex justify-center">
                                    <span class="rounded-full bg-navy-950/70 px-3 py-1.5 text-[10px] font-medium text-white/80 backdrop-blur">Arahkan kamera ke QR code pada stiker</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <button type="button" class="btn btn-secondary" @click="stopCamera()" x-show="status === 'active'" x-cloak>
                                <x-icon name="stop" class="h-4 w-4" />
                                Hentikan
                            </button>
                            <button type="button" class="btn btn-primary" @click="simulateScan()">
                                <x-icon name="scan" class="h-4 w-4" />
                                Buka Barang Contoh
                            </button>
                            <span class="ml-auto text-[10px] text-slate-400">Membuka barang contoh pertama dan mencatat scan.</span>
                        </div>

                        <form class="mt-4 rounded-xl border border-slate-100 bg-slate-50/60 p-3" @submit.prevent="openManualCode()">
                            <label for="manual_code" class="label">Input kode manual</label>
                            <div class="flex gap-2">
                                <input
                                    id="manual_code"
                                    type="text"
                                    x-model="manualCode"
                                    placeholder="Contoh: LPT-2024-0001"
                                    class="input h-11 font-mono text-xs uppercase"
                                    autocomplete="off"
                                    autocapitalize="characters"
                                >
                                <button type="submit" class="btn btn-secondary touch-target shrink-0">
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                    Buka
                                </button>
                            </div>
                            <p class="mt-1.5 text-[10px] text-slate-400">Kode barang tersedia pada panel "Contoh Barang" di samping.</p>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-5 xl:col-span-2">
                <div class="card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Contoh Barang</h2>
                            <p class="mt-0.5 text-[11px] text-slate-400">Klik untuk membuka detail</p>
                        </div>
                        <x-badge tone="slate">{{ count($quickSamples) }} contoh</x-badge>
                    </div>

                    <div class="mt-3 space-y-2">
                        @foreach ($quickSamples as $sample)
                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-xl border border-slate-100 px-3 py-2.5 text-left transition hover:bg-slate-50 touch-target"
                                @click="simulateScan(samples[{{ $loop->index }}])"
                            >
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-white p-1">
                                    <x-qr-mark :code="$sample['code']" :payload="$sample['url']" class="h-full w-full" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold text-slate-800">{{ $sample['name'] }}</span>
                                    <span class="mt-0.5 block truncate font-mono text-[9px] text-slate-400">{{ $sample['code'] }} · {{ $sample['room'] }}</span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="card p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-sm font-bold text-slate-900">Scan Terakhir</h2>
                        <span class="text-[10px] text-slate-400">Server</span>
                    </div>

                    <template x-if="recent.length === 0">
                        <div class="py-8 text-center">
                            <span class="mx-auto inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-300">
                                <x-icon name="clock" class="h-5 w-5" />
                            </span>
                            <p class="mt-2 text-xs font-medium text-slate-500">Belum ada scan</p>
                            <p class="mt-0.5 text-[10px] text-slate-400">Scan manual atau kamera akan tercatat untuk akun ini.</p>
                        </div>
                    </template>

                    <div class="mt-2 space-y-1" x-show="recent.length > 0" x-cloak>
                        <template x-for="entry in recent" :key="entry.code + entry.scanned_at">
                            <a :href="entry.url" class="flex items-center gap-3 rounded-xl px-2 py-2.5 transition hover:bg-slate-50">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <x-icon name="check" class="h-4 w-4" />
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-xs font-semibold text-slate-800" x-text="entry.name"></span>
                                    <span class="block truncate font-mono text-[9px] text-slate-400" x-text="entry.code + ' · ' + formatScanTime(entry.scanned_at)"></span>
                                </span>
                                <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300" />
                            </a>
                        </template>
                    </div>
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                    <div class="flex items-start gap-2">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                        <div class="text-[11px] leading-5 text-emerald-900">
                            <p class="font-semibold">Catatan implementasi</p>
                            <ul class="mt-1.5 space-y-1 text-emerald-800/80">
                                <li>Kamera memakai getUserMedia dan butuh HTTPS/localhost.</li>
                                <li>Setiap scan QR dicatat di tabel <span class="font-mono">scan_logs</span>.</li>
                                <li>Riwayat scan di sini tersimpan di server untuk akun yang login.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
