<?php

namespace App\Support;

use App\Models\Category;
use App\Models\InventoryTransaction;
use App\Models\Room;
use App\Services\DepreciationService;
use Carbon\Carbon;
use InvalidArgumentException;
use Throwable;

/**
 * Read-model datasets for the Fase 4 reports and their Excel/PDF exports.
 *
 * Every dataset exposes the same shape so a single Blade table and a single
 * generic worksheet export can render all reports:
 *   key, title, description, filename, period_label, filter_summary,
 *   filters, filter_options, columns, rows, totals_row, summary, export_rows.
 */
class ReportData
{
    public const REPORTS = ['assets', 'mutations', 'depreciation'];

    public function __construct(private readonly DepreciationService $depreciation) {}

    public function overview(): array
    {
        $items = InventoryData::items();
        $assets = array_values(array_filter($items, fn (array $item) => $item['item_type'] === 'asset'));
        $depreciable = array_values(array_filter(
            $assets,
            fn (array $item) => $item['monthly_depreciation'] !== null,
        ));
        $lowStock = InventoryData::lowStockItems();

        $stats = [
            'total_items' => count($items),
            'total_assets' => count($assets),
            'book_value' => array_sum(array_map(
                fn (array $item) => (float) ($item['book_value'] ?? 0),
                $assets,
            )),
            'monthly_depreciation' => array_sum(array_map(
                fn (array $item) => (float) ($item['monthly_depreciation'] ?? 0),
                $depreciable,
            )),
            'depreciable' => count($depreciable),
            'transfers' => InventoryTransaction::query()
                ->where('transaction_type', 'TRANSFER')
                ->count(),
            'low_stock' => count($lowStock),
        ];

        return [
            'stats' => $stats,
            'reports' => [
                [
                    'key' => 'assets',
                    'title' => 'Laporan Aset & Barang',
                    'description' => 'Daftar seluruh aset tetap dan barang habis pakai, lengkap dengan harga perolehan dan nilai buku saat ini.',
                    'icon' => 'box',
                    'tone' => 'navy',
                    'meta' => number_format($stats['total_items'], 0, ',', '.').' baris',
                    'route' => route('reports.assets'),
                ],
                [
                    'key' => 'mutations',
                    'title' => 'Mutasi Ruangan',
                    'description' => 'Riwayat perpindahan aset antar ruangan beserta ruangan asal, tujuan, dan petugas yang mencatat.',
                    'icon' => 'transfer',
                    'tone' => 'sky',
                    'meta' => number_format($stats['transfers'], 0, ',', '.').' mutasi',
                    'route' => route('reports.mutations'),
                ],
                [
                    'key' => 'depreciation',
                    'title' => 'Penyusutan Aset',
                    'description' => 'Kalkulasi straight-line: penyusutan bulanan, akumulasi, nilai buku, dan sisa umur setiap aset.',
                    'icon' => 'currency',
                    'tone' => 'emerald',
                    'meta' => number_format($stats['depreciable'], 0, ',', '.').' aset disusutkan',
                    'route' => route('reports.depreciation'),
                ],
            ],
            'lowStock' => $lowStock,
        ];
    }

    /**
     * Build the complete dataset for one report.
     */
    public function dataset(string $report, array $filters = []): array
    {
        $filters = $this->normaliseFilters($filters);

        return match ($report) {
            'assets' => $this->assetsDataset($filters),
            'mutations' => $this->mutationsDataset($filters),
            'depreciation' => $this->depreciationDataset($filters),
            default => throw new InvalidArgumentException('Jenis laporan tidak dikenal.'),
        };
    }

    protected function assetsDataset(array $filters): array
    {
        $rows = array_map(
            fn (array $item) => [
                'item_code' => $item['item_code'],
                'name' => $item['name'],
                'category' => $item['category_name'],
                'room' => $item['room_name'],
                'location' => $item['location_name'],
                'type' => item_type_label($item['item_type']),
                'condition' => condition_label($item['item_condition']),
                'purchase_date' => $item['purchase_date'],
                'price' => (float) $item['price'],
                'book_value' => $item['book_value'],
            ],
            InventoryData::filterItems($filters),
        );

        $totalPrice = array_sum(array_map(fn (array $row) => (float) $row['price'], $rows));
        $totalBook = array_sum(array_map(fn (array $row) => (float) ($row['book_value'] ?? 0), $rows));

        return $this->package([
            'key' => 'assets',
            'title' => 'Laporan Aset & Barang',
            'description' => 'Daftar aset tetap dan barang habis pakai beserta harga perolehan dan nilai buku.',
            'filename' => 'laporan-aset',
            'filters' => $filters,
            'columns' => [
                ['label' => 'Kode Barang', 'key' => 'item_code', 'format' => 'text', 'align' => 'left', 'width' => 10],
                ['label' => 'Nama Barang', 'key' => 'name', 'format' => 'text', 'align' => 'left', 'width' => 18],
                ['label' => 'Kategori', 'key' => 'category', 'format' => 'text', 'align' => 'left', 'width' => 10],
                ['label' => 'Ruangan', 'key' => 'room', 'format' => 'text', 'align' => 'left', 'width' => 11],
                ['label' => 'Lokasi', 'key' => 'location', 'format' => 'text', 'align' => 'left', 'width' => 10],
                ['label' => 'Tipe', 'key' => 'type', 'format' => 'text', 'align' => 'left', 'width' => 6],
                ['label' => 'Kondisi', 'key' => 'condition', 'format' => 'text', 'align' => 'left', 'width' => 8],
                ['label' => 'Tgl Beli', 'key' => 'purchase_date', 'format' => 'date', 'align' => 'left', 'width' => 9],
                ['label' => 'Harga', 'key' => 'price', 'format' => 'money', 'align' => 'right', 'width' => 9],
                ['label' => 'Nilai Buku', 'key' => 'book_value', 'format' => 'money', 'align' => 'right', 'width' => 9],
            ],
            'rows' => $rows,
            'totals_row' => [
                'item_code' => 'TOTAL',
                'name' => count($rows).' barang',
                'price' => $totalPrice,
                'book_value' => $totalBook,
            ],
            'summary' => [
                ['label' => 'Jumlah baris', 'value' => count($rows), 'format' => 'number'],
                ['label' => 'Total harga perolehan', 'value' => $totalPrice, 'format' => 'money'],
                ['label' => 'Total nilai buku', 'value' => $totalBook, 'format' => 'money'],
            ],
        ]);
    }

    protected function mutationsDataset(array $filters): array
    {
        $rows = array_map(
            fn (array $transaction) => [
                'transaction_date' => $transaction['transaction_date'],
                'item_code' => $transaction['item_code'],
                'item_name' => $transaction['item_name'],
                'from_room' => $transaction['from_room_name'] ?? 'Luar sistem',
                'to_room' => $transaction['to_room_name'] ?? '-',
                'quantity' => (int) $transaction['quantity'],
                'user_name' => $transaction['user_name'],
                'notes' => $transaction['notes'] ?? null,
            ],
            InventoryData::mutationReport($filters),
        );

        $totalQuantity = array_sum(array_map(fn (array $row) => (int) $row['quantity'], $rows));

        return $this->package([
            'key' => 'mutations',
            'title' => 'Laporan Mutasi Ruangan',
            'description' => 'Riwayat perpindahan aset antar ruangan (transaksi TRANSFER).',
            'filename' => 'laporan-mutasi',
            'filters' => $filters,
            'period' => $this->dateRangeLabel($filters),
            'columns' => [
                ['label' => 'Tanggal', 'key' => 'transaction_date', 'format' => 'datetime', 'align' => 'left', 'width' => 12],
                ['label' => 'Kode Barang', 'key' => 'item_code', 'format' => 'text', 'align' => 'left', 'width' => 10],
                ['label' => 'Nama Barang', 'key' => 'item_name', 'format' => 'text', 'align' => 'left', 'width' => 18],
                ['label' => 'Dari Ruangan', 'key' => 'from_room', 'format' => 'text', 'align' => 'left', 'width' => 13],
                ['label' => 'Ke Ruangan', 'key' => 'to_room', 'format' => 'text', 'align' => 'left', 'width' => 13],
                ['label' => 'Qty', 'key' => 'quantity', 'format' => 'number', 'align' => 'right', 'width' => 6],
                ['label' => 'Petugas', 'key' => 'user_name', 'format' => 'text', 'align' => 'left', 'width' => 12],
                ['label' => 'Catatan', 'key' => 'notes', 'format' => 'text', 'align' => 'left', 'width' => 16],
            ],
            'rows' => $rows,
            'totals_row' => [
                'transaction_date' => 'TOTAL',
                'item_name' => count($rows).' mutasi',
                'quantity' => $totalQuantity,
            ],
            'summary' => [
                ['label' => 'Jumlah mutasi', 'value' => count($rows), 'format' => 'number'],
                ['label' => 'Total unit dipindahkan', 'value' => $totalQuantity, 'format' => 'number'],
            ],
        ]);
    }

    protected function depreciationDataset(array $filters): array
    {
        $items = array_values(array_filter(
            InventoryData::filterItems($filters),
            fn (array $item) => $item['item_type'] === 'asset' && $item['monthly_depreciation'] !== null,
        ));

        $rows = array_map(
            fn (array $item) => [
                'item_code' => $item['item_code'],
                'name' => $item['name'],
                'category' => $item['category_name'],
                'room' => $item['room_name'],
                'purchase_date' => $item['purchase_date'],
                'price' => (float) $item['price'],
                'useful_life_months' => (int) $item['useful_life_months'],
                'monthly_depreciation' => (float) $item['monthly_depreciation'],
                'elapsed_months' => (int) $item['elapsed_months'],
                'accumulated_depreciation' => (float) $item['accumulated_depreciation'],
                'book_value' => $item['book_value'],
                'depreciation_percent' => (float) $item['depreciation_percent'],
            ],
            $items,
        );

        $totalPrice = array_sum(array_map(fn (array $row) => (float) $row['price'], $rows));
        $totalMonthly = array_sum(array_map(fn (array $row) => (float) $row['monthly_depreciation'], $rows));
        $totalAccumulated = array_sum(array_map(fn (array $row) => (float) $row['accumulated_depreciation'], $rows));
        $totalBook = array_sum(array_map(fn (array $row) => (float) ($row['book_value'] ?? 0), $rows));

        return $this->package([
            'key' => 'depreciation',
            'title' => 'Laporan Penyusutan Aset',
            'description' => 'Perhitungan straight-line per hari ini untuk aset tetap yang memiliki masa manfaat.',
            'filename' => 'laporan-penyusutan',
            'filters' => $filters,
            'columns' => [
                ['label' => 'Kode Barang', 'key' => 'item_code', 'format' => 'text', 'align' => 'left', 'width' => 9],
                ['label' => 'Nama Barang', 'key' => 'name', 'format' => 'text', 'align' => 'left', 'width' => 14],
                ['label' => 'Kategori', 'key' => 'category', 'format' => 'text', 'align' => 'left', 'width' => 7],
                ['label' => 'Ruangan', 'key' => 'room', 'format' => 'text', 'align' => 'left', 'width' => 8],
                ['label' => 'Tgl Beli', 'key' => 'purchase_date', 'format' => 'date', 'align' => 'left', 'width' => 8],
                ['label' => 'Harga', 'key' => 'price', 'format' => 'money', 'align' => 'right', 'width' => 9],
                ['label' => 'Umur (bln)', 'key' => 'useful_life_months', 'format' => 'number', 'align' => 'right', 'width' => 6],
                ['label' => 'Susut / bln', 'key' => 'monthly_depreciation', 'format' => 'money', 'align' => 'right', 'width' => 9],
                ['label' => 'Berjalan', 'key' => 'elapsed_months', 'format' => 'number', 'align' => 'right', 'width' => 6],
                ['label' => 'Akumulasi', 'key' => 'accumulated_depreciation', 'format' => 'money', 'align' => 'right', 'width' => 9],
                ['label' => 'Nilai Buku', 'key' => 'book_value', 'format' => 'money', 'align' => 'right', 'width' => 9],
                ['label' => '% Susut', 'key' => 'depreciation_percent', 'format' => 'percent', 'align' => 'right', 'width' => 6],
            ],
            'rows' => $rows,
            'totals_row' => [
                'item_code' => 'TOTAL',
                'name' => count($rows).' aset',
                'price' => $totalPrice,
                'monthly_depreciation' => $totalMonthly,
                'accumulated_depreciation' => $totalAccumulated,
                'book_value' => $totalBook,
            ],
            'summary' => [
                ['label' => 'Aset disusutkan', 'value' => count($rows), 'format' => 'number'],
                ['label' => 'Total harga perolehan', 'value' => $totalPrice, 'format' => 'money'],
                ['label' => 'Akumulasi penyusutan', 'value' => $totalAccumulated, 'format' => 'money'],
                ['label' => 'Total nilai buku', 'value' => $totalBook, 'format' => 'money'],
                ['label' => 'Penyusutan / bulan', 'value' => $totalMonthly, 'format' => 'money'],
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function package(array $payload): array
    {
        $totalsRow = $payload['totals_row'] ?? null;

        return [
            'key' => $payload['key'],
            'title' => $payload['title'],
            'description' => $payload['description'],
            'filename' => $payload['filename'],
            'period_label' => $payload['period'] ?? 'Per '.tanggal_id(now()->toDateString(), 'd F Y'),
            'generated_at' => now()->toDateTimeString(),
            'filters' => $payload['filters'],
            'filter_summary' => $this->filterSummary($payload['key'], $payload['filters']),
            'filter_options' => [
                'categories' => InventoryData::categories(),
                'rooms' => InventoryData::rooms(),
            ],
            'columns' => $payload['columns'],
            'rows' => $payload['rows'],
            'totals_row' => $totalsRow,
            'summary' => $payload['summary'],
            'export_rows' => $totalsRow !== null
                ? [...$payload['rows'], $totalsRow]
                : $payload['rows'],
        ];
    }

    protected function normaliseFilters(array $filters): array
    {
        $clean = [];

        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $clean['q'] = $search;
        }

        foreach (['category', 'room'] as $key) {
            $value = $filters[$key] ?? null;

            if (is_numeric($value) && (int) $value > 0) {
                $clean[$key] = (int) $value;
            }
        }

        if (in_array($filters['type'] ?? null, ['asset', 'consumable'], true)) {
            $clean['type'] = $filters['type'];
        }

        if (in_array($filters['condition'] ?? null, ['baik', 'rusak_ringan', 'rusak_berat', 'hilang'], true)) {
            $clean['condition'] = $filters['condition'];
        }

        foreach (['date_from', 'date_to'] as $key) {
            $value = $filters[$key] ?? null;

            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            try {
                $clean[$key] = Carbon::parse($value)->toDateString();
            } catch (Throwable) {
                // Ignore an invalid date instead of breaking the report.
            }
        }

        return $clean;
    }

    protected function filterSummary(string $report, array $filters): string
    {
        $parts = [];

        if (! empty($filters['q'])) {
            $parts[] = 'Pencarian: "'.$filters['q'].'"';
        }

        if (! empty($filters['category'])) {
            $parts[] = 'Kategori: '.(Category::find($filters['category'])?->name ?? '-');
        }

        if (! empty($filters['room'])) {
            $parts[] = 'Ruangan: '.(Room::find($filters['room'])?->name ?? '-');
        }

        if (! empty($filters['type'])) {
            $parts[] = 'Tipe: '.item_type_label($filters['type']);
        }

        if (! empty($filters['condition'])) {
            $parts[] = 'Kondisi: '.condition_label($filters['condition']);
        }

        if ($report === 'mutations') {
            $parts[] = 'Tanggal: '.$this->dateRangeLabel($filters);
        }

        return $parts === [] ? 'Semua data' : implode(' · ', $parts);
    }

    protected function dateRangeLabel(array $filters): string
    {
        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        if ($from === null && $to === null) {
            return 'Semua tanggal';
        }

        return ($from !== null ? tanggal_id($from) : 'Awal')
            .' s/d '
            .($to !== null ? tanggal_id($to) : 'Sekarang');
    }
}
