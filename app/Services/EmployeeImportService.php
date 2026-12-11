<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

/**
 * Reads employee spreadsheets with PhpSpreadsheet directly.
 *
 * The previous Maatwebsite import path failed on a valid Excel-saved file while
 * PhpSpreadsheet itself could read the same file. Reading the uploaded temp file
 * directly avoids the extra temporary-file copy and package transaction layer,
 * and lets us detect the heading row and aliases ourselves.
 */
class EmployeeImportService
{
    private const MAX_DATA_ROWS = 5000;

    private const HEADER_SCAN_ROWS = 10;

    private const NAME_HEADERS = [
        'nama',
        'name',
        'nama karyawan',
        'nama lengkap',
    ];

    private const EMAIL_HEADERS = [
        'email',
        'e mail',
        'email karyawan',
        'alamat email',
    ];

    /**
     * @return array{created: int, updated: int, failed: int, total_rows: int, errors: array<int, string>}
     */
    public function import(string $path): array
    {
        $sheet = $this->worksheet($this->spreadsheet($path));

        if ($sheet === null) {
            throw new InvalidArgumentException('File tidak memiliki worksheet yang dapat dibaca.');
        }

        $rows = $sheet->toArray(null, false, false);
        $header = $this->findHeader($rows);

        if ($header === null) {
            throw new InvalidArgumentException(
                'Heading "nama" dan "email" tidak ditemukan pada '.self::HEADER_SCAN_ROWS.' baris pertama.'
            );
        }

        $dataRowCount = 0;

        foreach ($rows as $index => $row) {
            if ($index <= $header['row'] || $this->isEmptyRow($row)) {
                continue;
            }

            $dataRowCount++;

            if ($dataRowCount > self::MAX_DATA_ROWS) {
                throw new InvalidArgumentException(
                    'File berisi lebih dari '.angka(self::MAX_DATA_ROWS).' baris data. Pecah file lalu import ulang.'
                );
            }
        }

        $created = 0;
        $updated = 0;
        $failed = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 1;

            if ($index <= $header['row'] || $this->isEmptyRow($row)) {
                continue;
            }

            $name = trim((string) ($row[$header['name']] ?? ''));
            $email = strtolower(trim((string) ($row[$header['email']] ?? '')));

            $validator = Validator::make(
                ['name' => $name, 'email' => $email],
                [
                    'name' => ['required', 'string', 'max:100'],
                    'email' => ['required', 'email', 'max:100'],
                ],
            );

            if ($validator->fails()) {
                $failed++;
                $errors[] = 'Baris '.$rowNumber.': '.$validator->errors()->first();

                continue;
            }

            try {
                $employee = Employee::firstOrNew(['email' => $email]);
                $isNew = ! $employee->exists;
                $employee->name = $name;
                $employee->save();

                $isNew ? $created++ : $updated++;
            } catch (Throwable) {
                $failed++;
                $errors[] = 'Baris '.$rowNumber.': gagal disimpan. Periksa kembali data.';
            }
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'failed' => $failed,
            'total_rows' => $dataRowCount,
            'errors' => array_slice($errors, 0, 20),
        ];
    }

    private function spreadsheet(string $path): Spreadsheet
    {
        try {
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(true);

            return $reader->load($path);
        } catch (Throwable) {
            // Some Excel features are only available when styles are loaded.
            $reader = IOFactory::createReaderForFile($path);
            $reader->setReadDataOnly(false);

            return $reader->load($path);
        }
    }

    private function worksheet(Spreadsheet $spreadsheet): ?Worksheet
    {
        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {
            if ($worksheet->getHighestRow() > 0 && $worksheet->getHighestColumn() !== 'A') {
                return $worksheet;
            }
        }

        return $spreadsheet->getSheetCount() > 0 ? $spreadsheet->getSheet(0) : null;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @return array{row: int, name: int, email: int}|null
     */
    private function findHeader(array $rows): ?array
    {
        $limit = min(count($rows), self::HEADER_SCAN_ROWS);

        for ($index = 0; $index < $limit; $index++) {
            $nameColumn = null;
            $emailColumn = null;

            foreach (($rows[$index] ?? []) as $column => $value) {
                $heading = $this->normalizeHeading($value);

                if ($nameColumn === null && in_array($heading, self::NAME_HEADERS, true)) {
                    $nameColumn = $column;
                }

                if ($emailColumn === null && in_array($heading, self::EMAIL_HEADERS, true)) {
                    $emailColumn = $column;
                }
            }

            if ($nameColumn !== null && $emailColumn !== null && $nameColumn !== $emailColumn) {
                return ['row' => $index, 'name' => $nameColumn, 'email' => $emailColumn];
            }
        }

        return null;
    }

    private function normalizeHeading(mixed $value): string
    {
        $heading = strtolower(trim((string) $value));

        return preg_replace('/[\s_\-]+/', ' ', $heading) ?? $heading;
    }

    /**
     * @param  array<int, mixed>  $row
     */
    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }
}
