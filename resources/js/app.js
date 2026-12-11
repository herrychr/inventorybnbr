import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* -------------------------------------------------------------------------- */
/*  Storage helpers                                                           */
/* -------------------------------------------------------------------------- */

function readStorage(key, fallback = null) {
    try {
        return window.localStorage.getItem(key) ?? fallback;
    } catch {
        return fallback;
    }
}

function writeStorage(key, value) {
    try {
        window.localStorage.setItem(key, value);
    } catch {
        // Demo-only convenience; the page must work without storage.
    }
}

function readStorageJson(key, fallback) {
    try {
        const raw = window.localStorage.getItem(key);
        return raw ? JSON.parse(raw) : fallback;
    } catch {
        return fallback;
    }
}

function writeStorageJson(key, value) {
    try {
        window.localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Ignore storage failures in private windows / blocked storage.
    }
}

/* -------------------------------------------------------------------------- */
/*  Global formatting helpers used by the Blade views                         */
/* -------------------------------------------------------------------------- */

window.formatRupiah = (value) =>
    'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value) || 0);

window.formatNumber = (value) => new Intl.NumberFormat('id-ID').format(Number(value) || 0);

window.notifyPrototype = (message = 'Mode Prototype - data tidak disimpan.') => {
    if (window.Alpine?.store('toast')) {
        window.Alpine.store('toast').push(message, 'info');
    }
};

window.prototypeSubmit = (event, message) => {
    event.preventDefault();
    window.notifyPrototype(message);
};

/* -------------------------------------------------------------------------- */
/*  Prototype QR / barcode renderers (deterministic, not real encoders)        */
/* -------------------------------------------------------------------------- */

function hashCode(value) {
    let hash = 0;
    const text = String(value);

    for (let index = 0; index < text.length; index += 1) {
        hash = (Math.imul(31, hash) + text.charCodeAt(index)) | 0;
    }

    return Math.abs(hash) || 1;
}

function seededRandom(seed) {
    let state = seed >>> 0;

    return () => {
        state = (Math.imul(state, 1103515245) + 12345) >>> 0;
        return state / 4294967296;
    };
}

window.qrSvg = function qrSvg(code) {
    const size = 21;
    const modules = Array.from({ length: size }, () => Array(size).fill(0));
    const reserved = Array.from({ length: size }, () => Array(size).fill(0));
    const random = seededRandom(hashCode(code));

    const reserveFinder = (top, left) => {
        for (let row = -1; row <= 7; row += 1) {
            for (let column = -1; column <= 7; column += 1) {
                const targetRow = top + row;
                const targetColumn = left + column;

                if (targetRow < 0 || targetRow >= size || targetColumn < 0 || targetColumn >= size) {
                    continue;
                }

                reserved[targetRow][targetColumn] = 1;

                if (row < 0 || row > 6 || column < 0 || column > 6) {
                    modules[targetRow][targetColumn] = 0;
                    continue;
                }

                const isBorder = row === 0 || row === 6 || column === 0 || column === 6;
                const isCenter = row >= 2 && row <= 4 && column >= 2 && column <= 4;
                modules[targetRow][targetColumn] = isBorder || isCenter ? 1 : 0;
            }
        }
    };

    reserveFinder(0, 0);
    reserveFinder(0, size - 7);
    reserveFinder(size - 7, 0);

    for (let index = 8; index < size - 8; index += 1) {
        reserved[6][index] = 1;
        reserved[index][6] = 1;
        modules[6][index] = index % 2 === 0 ? 1 : 0;
        modules[index][6] = index % 2 === 0 ? 1 : 0;
    }

    for (let row = 0; row < size; row += 1) {
        for (let column = 0; column < size; column += 1) {
            if (!reserved[row][column]) {
                modules[row][column] = random() < 0.46 ? 1 : 0;
            }
        }
    }

    let rects = '';

    for (let row = 0; row < size; row += 1) {
        for (let column = 0; column < size; column += 1) {
            if (modules[row][column]) {
                rects += `<rect x="${column + 2}" y="${row + 2}" width="1" height="1"/>`;
            }
        }
    }

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 25 25" class="h-full w-full" role="img" aria-label="QR prototipe"><rect width="25" height="25" fill="#ffffff"/><g fill="#0b1b33" shape-rendering="crispEdges">${rects}</g></svg>`;
};

window.barcodeSvg = function barcodeSvg(code) {
    const random = seededRandom(hashCode(code) + 7919);
    const bars = [];
    let x = 0;

    for (let index = 0; index < 54; index += 1) {
        const width = 1 + Math.floor(random() * 3);
        const isDark = index % 2 === 0;

        if (isDark) {
            bars.push(`<rect x="${x}" y="5" width="${width}" height="38"/>`);
        }

        x += width;
    }

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${x + 4} 48" class="h-full w-full" preserveAspectRatio="none" role="img" aria-label="Barcode prototipe"><rect width="${x + 4}" height="48" fill="#ffffff"/><g fill="#0b1b33" shape-rendering="crispEdges" transform="translate(2,0)">${bars.join('')}</g></svg>`;
};

/* -------------------------------------------------------------------------- */
/*  Alpine stores + components                                                */
/* -------------------------------------------------------------------------- */

const ROLE_MATRIX = {
    admin: [
        'dashboard',
        'items.view',
        'items.create',
        'items.edit',
        'labels',
        'scan',
        'master',
        'service.view',
        'service.manage',
    ],
    finance: ['dashboard', 'items.view', 'service.view'],
    staff: ['dashboard', 'items.view', 'scan', 'service.view', 'service.report'],
};

const ROLE_META = {
    admin: {
        label: 'Admin GA / IT',
        name: 'Admin GA / IT',
        initials: 'AG',
        description: 'Akses penuh ke master data, barang, mutasi, service, dan cetak label.',
    },
    finance: {
        label: 'Finance',
        name: 'Siti Rahmawati',
        initials: 'SR',
        description: 'Akses baca ke daftar aset, nilai buku, dan riwayat service.',
    },
    staff: {
        label: 'Staff',
        name: 'Budi Santoso',
        initials: 'BS',
        description: 'Akses ke aset yang dipegang, scan QR, dan laporan kerusakan.',
    },
};

document.addEventListener('alpine:init', () => {
    Alpine.store('demo', {
        role: ROLE_MATRIX[readStorage('demo_role', 'admin')] ? readStorage('demo_role', 'admin') : 'admin',

        can(permission) {
            return (ROLE_MATRIX[this.role] ?? []).includes(permission);
        },

        setRole(role) {
            if (!ROLE_MATRIX[role]) {
                return;
            }

            this.role = role;
            writeStorage('demo_role', role);
        },

        get roleLabel() {
            return ROLE_META[this.role].label;
        },

        get userName() {
            return ROLE_META[this.role].name;
        },

        get initials() {
            return ROLE_META[this.role].initials;
        },

        get description() {
            return ROLE_META[this.role].description;
        },
    });

    Alpine.store('toast', {
        open: false,
        message: '',
        type: 'info',
        timer: null,

        push(message, type = 'info') {
            this.message = message;
            this.type = type;
            this.open = true;

            window.clearTimeout(this.timer);
            this.timer = window.setTimeout(() => {
                this.open = false;
            }, 4200);
        },
    });

    Alpine.data('itemForm', (initial = {}) => ({
        type: initial.type ?? 'asset',
        item_code: initial.item_code ?? '',
        category_id: String(initial.category_id ?? ''),
        location_id: String(initial.location_id ?? ''),
        room_id: String(initial.room_id ?? ''),
        purchase_date: initial.purchase_date ?? '',
        price: initial.price ?? 0,
        useful_life_months: initial.useful_life_months ?? 0,
        salvage_value: initial.salvage_value ?? 0,
        categories: initial.categories ?? [],
        locations: initial.locations ?? [],
        rooms: initial.rooms ?? [],

        get filteredRooms() {
            if (!this.location_id) {
                return this.rooms;
            }

            return this.rooms.filter((room) => String(room.location_id) === String(this.location_id));
        },

        get categoryCode() {
            const category = this.categories.find((entry) => String(entry.id) === String(this.category_id));

            return category?.code ?? 'XXX';
        },

        get codePreview() {
            if (this.item_code) {
                return this.item_code;
            }

            return `${this.categoryCode}-${new Date().getFullYear()}-0001`;
        },

        get monthlyDepreciation() {
            const months = Number(this.useful_life_months) || 0;

            if (months <= 0) {
                return 0;
            }

            return Math.max((Number(this.price) || 0) - (Number(this.salvage_value) || 0), 0) / months;
        },

        get elapsedMonths() {
            if (!this.purchase_date) {
                return 0;
            }

            const start = new Date(this.purchase_date);

            if (Number.isNaN(start.getTime())) {
                return 0;
            }

            const now = new Date();
            const months =
                (now.getFullYear() - start.getFullYear()) * 12 + (now.getMonth() - start.getMonth());

            return Math.max(0, Math.min(months, Number(this.useful_life_months) || 0));
        },

        get bookValue() {
            const price = Number(this.price) || 0;
            const salvage = Number(this.salvage_value) || 0;

            return Math.max(price - this.monthlyDepreciation * this.elapsedMonths, salvage);
        },

        get depreciationPercent() {
            const price = Number(this.price) || 0;
            const salvage = Number(this.salvage_value) || 0;

            if (price <= 0) {
                return 0;
            }

            if (salvage >= price) {
                return 100;
            }

            const value = ((price - this.bookValue) / (price - salvage)) * 100;

            return Math.min(100, Math.max(0, value));
        },

        resetRoom() {
            if (!this.filteredRooms.some((room) => String(room.id) === String(this.room_id))) {
                this.room_id = '';
            }
        },
    }));

    Alpine.data('scanPage', (samples = []) => ({
        status: 'idle',
        error: '',
        stream: null,
        manualCode: '',
        samples,
        recent: readStorageJson('demo_scans', []),

        async startCamera() {
            this.error = '';

            if (!navigator.mediaDevices?.getUserMedia) {
                this.status = 'unsupported';
                this.error = 'Browser ini tidak mendukung akses kamera. Gunakan input kode manual.';
                return;
            }

            this.status = 'loading';

            try {
                this.stream = await navigator.mediaDevices.getUserMedia({
                    audio: false,
                    video: { facingMode: { ideal: 'environment' } },
                });

                this.status = 'active';

                if (this.$refs.video) {
                    this.$refs.video.srcObject = this.stream;
                    this.$refs.video.play().catch(() => {});
                }
            } catch (error) {
                this.status = 'denied';
                this.error =
                    error?.name === 'NotAllowedError'
                        ? 'Izin kamera ditolak. Aktifkan izin kamera di browser lalu coba lagi.'
                        : 'Kamera tidak dapat diakses. Pastikan perangkat memiliki kamera dan halaman dibuka via HTTPS atau localhost.';
            }
        },

        stopCamera() {
            if (this.stream) {
                this.stream.getTracks().forEach((track) => track.stop());
            }

            this.stream = null;
            this.status = 'idle';

            if (this.$refs.video) {
                this.$refs.video.srcObject = null;
            }
        },

        simulateScan(sample = null) {
            const target = sample ?? this.samples[0];

            if (!target) {
                window.notifyPrototype('Belum ada contoh barang untuk simulasi scan.');
                return;
            }

            this.rememberScan(target);
            window.location.href = target.url;
        },

        openManualCode() {
            const code = this.manualCode.trim().toUpperCase();

            if (!code) {
                return;
            }

            const target = this.samples.find((sample) => sample.code.toUpperCase() === code);

            if (!target) {
                window.Alpine.store('toast').push(
                    `Kode "${code}" tidak ada di data demo. Coba salah satu kode yang tersedia di bawah.`,
                    'error',
                );
                return;
            }

            this.rememberScan(target);
            window.location.href = target.url;
        },

        rememberScan(sample) {
            const entry = { ...sample, scanned_at: new Date().toISOString() };

            this.recent = [entry, ...this.recent.filter((item) => item.code !== sample.code)].slice(0, 5);
            writeStorageJson('demo_scans', this.recent);
        },

        formatScanTime(value) {
            try {
                return new Intl.DateTimeFormat('id-ID', {
                    dateStyle: 'medium',
                    timeStyle: 'short',
                }).format(new Date(value));
            } catch {
                return value;
            }
        },
    }));

    Alpine.data('labelPicker', (items = [], preselected = []) => ({
        items,
        selected: (preselected.length ? preselected : items.slice(0, 6).map((item) => item.code)).filter(
            (code) => items.some((item) => item.code === code),
        ),
        query: '',
        typeFilter: 'all',
        codeType: 'qr',
        paper: 'thermal',
        showName: true,
        showRoom: true,

        get filteredItems() {
            const needle = this.query.toLowerCase().trim();

            return this.items.filter((item) => {
                const matchesType = this.typeFilter === 'all' || item.type === this.typeFilter;
                const matchesQuery =
                    !needle ||
                    item.name.toLowerCase().includes(needle) ||
                    item.code.toLowerCase().includes(needle) ||
                    (item.room ?? '').toLowerCase().includes(needle);

                return matchesType && matchesQuery;
            });
        },

        get selectedItems() {
            return this.selected
                .map((code) => this.items.find((item) => item.code === code))
                .filter(Boolean);
        },

        get a4Cells() {
            const chosen = this.selectedItems.slice(0, 24);

            return Array.from({ length: 24 }, (_, index) => chosen[index] ?? null);
        },

        get visibleSelectedCount() {
            return this.filteredItems.filter((item) => this.selected.includes(item.code)).length;
        },

        get allVisibleSelected() {
            return (
                this.filteredItems.length > 0 &&
                this.visibleSelectedCount === this.filteredItems.length
            );
        },

        isSelected(code) {
            return this.selected.includes(code);
        },

        toggle(code) {
            if (this.selected.includes(code)) {
                this.selected = this.selected.filter((entry) => entry !== code);
                return;
            }

            this.selected = [...this.selected, code];
        },

        toggleAllVisible() {
            const visibleCodes = this.filteredItems.map((item) => item.code);

            if (this.allVisibleSelected) {
                this.selected = this.selected.filter((code) => !visibleCodes.includes(code));
                return;
            }

            this.selected = Array.from(new Set([...this.selected, ...visibleCodes]));
        },

        clearSelection() {
            this.selected = [];
        },

        printPrototype() {
            window.notifyPrototype(
                'Cetak PDF akan aktif di Fase 3. Preview ini hanya untuk review desain stiker.',
            );
        },
    }));
});

Alpine.start();
