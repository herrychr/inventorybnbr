<?php

use Carbon\Carbon;

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $value, bool $withPrefix = true): string
    {
        $number = (float) ($value ?? 0);
        $formatted = number_format($number, 0, ',', '.');

        return $withPrefix ? 'Rp '.$formatted : $formatted;
    }
}

if (! function_exists('angka')) {
    function angka(float|int|string|null $value): string
    {
        return number_format((float) ($value ?? 0), 0, ',', '.');
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(?string $date, string $format = 'd M Y'): string
    {
        if (blank($date)) {
            return '-';
        }

        try {
            return Carbon::parse($date)->locale('id')->translatedFormat($format);
        } catch (Throwable) {
            return $date;
        }
    }
}

if (! function_exists('waktu_id')) {
    function waktu_id(?string $date): string
    {
        return tanggal_id($date, 'd M Y, H:i');
    }
}

if (! function_exists('condition_label')) {
    function condition_label(?string $condition): string
    {
        return match ($condition) {
            'baik' => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat' => 'Rusak Berat',
            'hilang' => 'Hilang',
            default => 'Tidak diketahui',
        };
    }
}

if (! function_exists('maintenance_status_label')) {
    function maintenance_status_label(?string $status): string
    {
        return match ($status) {
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $status),
        };
    }
}

if (! function_exists('transaction_type_label')) {
    function transaction_type_label(?string $type): string
    {
        return match ($type) {
            'IN' => 'Barang Masuk',
            'OUT' => 'Barang Keluar',
            'TRANSFER' => 'Mutasi Ruangan',
            'ADJUSTMENT' => 'Penyesuaian',
            default => (string) $type,
        };
    }
}

if (! function_exists('item_type_label')) {
    function item_type_label(?string $type): string
    {
        return $type === 'consumable' ? 'Consumable' : 'Asset';
    }
}

if (! function_exists('depreciation_percent')) {
    function depreciation_percent(array $item): float
    {
        $price = (float) ($item['price'] ?? 0);
        $salvage = (float) ($item['salvage_value'] ?? 0);
        $book = (float) ($item['book_value'] ?? $price);

        if ($price <= $salvage) {
            return 100.0;
        }

        return min(100, max(0, (($price - $book) / ($price - $salvage)) * 100));
    }
}

if (! function_exists('report_value')) {
    /**
     * Format a raw report cell for display in Blade/PDF views.
     */
    function report_value(?string $format, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return match ($format) {
            'money' => rupiah((float) $value),
            'number' => angka((float) $value),
            'percent' => number_format((float) $value, 1, ',', '.').'%',
            'date' => tanggal_id((string) $value),
            'datetime' => waktu_id((string) $value),
            default => (string) $value,
        };
    }
}
