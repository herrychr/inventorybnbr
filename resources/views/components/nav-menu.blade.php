@php
    $groups = [
        [
            'label' => 'Utama',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'dashboard', 'active' => 'dashboard', 'permission' => 'dashboard'],
                ['label' => 'Barang', 'icon' => 'box', 'route' => 'items.index', 'active' => 'items.*', 'permission' => 'items.view'],
                ['label' => 'Cetak Label', 'icon' => 'printer', 'route' => 'labels.index', 'active' => 'labels.*', 'permission' => 'labels'],
                ['label' => 'Scan QR', 'icon' => 'scan', 'route' => 'scan.index', 'active' => 'scan.*', 'permission' => 'scan'],
            ],
        ],
        [
            'label' => 'Data Master',
            'permission' => 'master',
            'items' => [
                ['label' => 'Lokasi', 'icon' => 'building', 'route' => 'master.locations', 'active' => 'master.locations', 'permission' => 'master'],
                ['label' => 'Ruangan', 'icon' => 'door', 'route' => 'master.rooms', 'active' => 'master.rooms', 'permission' => 'master'],
                ['label' => 'Kategori', 'icon' => 'category', 'route' => 'master.categories', 'active' => 'master.categories', 'permission' => 'master'],
                ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'master.users', 'active' => 'master.users', 'permission' => 'master'],
            ],
        ],
        [
            'label' => 'Pemeliharaan',
            'items' => [
                ['label' => 'Service', 'icon' => 'wrench', 'route' => 'maintenances.index', 'active' => 'maintenances.*', 'permission' => 'service.view'],
            ],
        ],
    ];
@endphp

<nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5 scrollbar-thin">
    @foreach ($groups as $group)
        <div @isset($group['permission']) x-show="$store.demo.can('{{ $group['permission'] }}')" x-cloak @endisset>
            <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-white/35">{{ $group['label'] }}</p>

            <div class="space-y-0.5">
                @foreach ($group['items'] as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        x-show="$store.demo.can('{{ $item['permission'] }}')"
                        x-cloak
                        @class([
                            'nav-link',
                            'nav-link-active' => request()->routeIs($item['active']),
                        ])
                        @if (request()->routeIs($item['active'])) aria-current="page" @endif
                    >
                        <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0 opacity-80" />
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="mx-1 rounded-xl border border-white/10 bg-white/[0.04] p-3">
        <div class="flex items-center gap-2 text-emerald-300">
            <x-icon name="sparkles" class="h-4 w-4" />
            <span class="text-[11px] font-semibold uppercase tracking-wider">Fase 2</span>
        </div>
        <p class="mt-1.5 text-[11px] leading-5 text-white/45">
            Data tersimpan di database MySQL dengan autentikasi dan RBAC.
        </p>
    </div>
</nav>
