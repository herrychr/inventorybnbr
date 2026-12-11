import './bootstrap';
import Alpine from 'alpinejs';
import { Html5Qrcode } from 'html5-qrcode';

window.Alpine = Alpine;

/* -------------------------------------------------------------------------- */
/*  Global formatting helpers used by the Blade views                         */
/* -------------------------------------------------------------------------- */

window.formatRupiah = (value) =>
    'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(value) || 0);

window.formatNumber = (value) => new Intl.NumberFormat('id-ID').format(Number(value) || 0);

/* -------------------------------------------------------------------------- */
/*  Alpine stores + components                                                */
/* -------------------------------------------------------------------------- */

const ROLE_MATRIX = {
    admin: [
        'dashboard',
        'items.view',
        'items.create',
        'items.edit',
        'transactions.view',
        'transactions.manage',
        'assignments.manage',
        'labels',
        'scan',
        'master',
        'service.view',
        'service.manage',
        'reports',
    ],
    finance: ['dashboard', 'items.view', 'transactions.view', 'service.view', 'reports'],
    staff: ['dashboard', 'items.view', 'transactions.view', 'scan', 'service.view', 'service.report'],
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
    // The authenticated user is injected by layouts/app.blade.php. The store keeps
    // the existing permission-gated UI in sync with the real server-side role.
    const authUser = window.__authUser ?? null;

    Alpine.store('demo', {
        role: authUser?.role && ROLE_MATRIX[authUser.role] ? authUser.role : 'staff',

        can(permission) {
            return (ROLE_MATRIX[this.role] ?? []).includes(permission);
        },

        get roleLabel() {
            return authUser?.roleLabel ?? ROLE_META[this.role].label;
        },

        get userName() {
            return authUser?.name ?? ROLE_META[this.role].name;
        },

        get initials() {
            return authUser?.initials ?? ROLE_META[this.role].initials;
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

    Alpine.data('scanPage', (samples = [], recent = [], scanRouteTemplate = '/items/scan/__CODE__') => ({
        status: 'idle',
        error: '',
        manualCode: '',
        samples,
        recent,
        scanRouteTemplate,
        scanner: null,
        redirecting: false,

        async startCamera() {
            this.error = '';

            if (!navigator.mediaDevices?.getUserMedia) {
                this.status = 'unsupported';
                this.error = 'Browser ini tidak mendukung akses kamera. Gunakan input kode manual.';
                return;
            }

            if (this.status === 'loading' || this.status === 'active') {
                return;
            }

            this.status = 'loading';
            await this.$nextTick();

            try {
                if (!this.scanner) {
                    this.scanner = new Html5Qrcode(this.$refs.reader.id, { verbose: false });
                }

                await this.scanner.start(
                    { facingMode: { ideal: 'environment' } },
                    {
                        fps: 10,
                        qrbox: (viewfinderWidth, viewfinderHeight) => {
                            const edge = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72);

                            return { width: edge, height: edge };
                        },
                    },
                    (decodedText) => this.onScanSuccess(decodedText),
                    () => {},
                );

                this.status = 'active';
            } catch (error) {
                await this.stopCamera();
                this.status = 'denied';
                this.error = this.describeCameraError(error);
            }
        },

        async stopCamera() {
            if (this.scanner) {
                try {
                    await this.scanner.stop();
                } catch {
                    // The scanner may not have started yet; clearing is still safe.
                }

                try {
                    this.scanner.clear();
                } catch {
                    // Ignore cleanup errors from an already-detached container.
                }

                this.scanner = null;
            }

            this.status = 'idle';
        },

        onScanSuccess(decodedText) {
            if (this.redirecting) {
                return;
            }

            const code = this.resolveCode(decodedText);

            if (!code) {
                this.error = 'QR tidak dikenali sebagai kode barang Inventori BNBR.';
                return;
            }

            this.redirecting = true;
            window.Alpine?.store('toast')?.push(`QR terbaca: ${code}`, 'info');
            window.location.href = this.scanCodeUrl(code);
        },

        resolveCode(text) {
            const value = String(text ?? '').trim();

            if (!value) {
                return null;
            }

            try {
                const url = new URL(value, window.location.origin);
                const match = url.pathname.match(/\/items\/scan\/([^/?#]+)/i);

                if (match) {
                    return decodeURIComponent(match[1]);
                }
            } catch {
                // Not a URL; fall through to the plain-code check.
            }

            if (/^[A-Z0-9][A-Z0-9-]{2,}$/i.test(value)) {
                return value.toUpperCase();
            }

            return null;
        },

        scanCodeUrl(code) {
            return this.scanRouteTemplate.replace('__CODE__', encodeURIComponent(code));
        },

        describeCameraError(error) {
            if (error?.name === 'NotAllowedError') {
                return 'Izin kamera ditolak. Aktifkan izin kamera di browser lalu coba lagi.';
            }

            if (error?.name === 'NotFoundError' || error?.name === 'OverconstrainedError') {
                return 'Kamera tidak ditemukan. Gunakan input kode manual di bawah.';
            }

            return 'Kamera tidak dapat diakses. Pastikan perangkat memiliki kamera dan halaman dibuka via HTTPS atau localhost.';
        },

        simulateScan(sample = null) {
            const target = sample ?? this.samples[0];

            if (!target) {
                window.Alpine?.store('toast')?.push('Belum ada contoh barang untuk dibuka.');
                return;
            }

            window.location.href = target.url;
        },

        openManualCode() {
            const code = this.manualCode.trim().toUpperCase();

            if (!code) {
                return;
            }

            window.location.href = this.scanCodeUrl(code);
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

        destroy() {
            this.stopCamera();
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

        printPdf() {
            if (this.selected.length === 0) {
                window.Alpine?.store('toast')?.push('Pilih minimal satu barang untuk dicetak.', 'error');
                return;
            }

            this.$refs.printForm.submit();
        },
    }));
});

Alpine.start();
