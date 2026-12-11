<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Generic .xlsx worksheet for every Fase 4 report dataset.
 *
 * Headers, rows, totals row, and numeric formats all come from the dataset
 * produced by App\Support\ReportData, so a new report needs no exporter class.
 */
class ReportExport implements FromArray, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithStyles, WithTitle
{
    public function __construct(private readonly array $dataset) {}

    public function array(): array
    {
        return array_map(
            fn (array $row) => array_map(
                fn (array $column) => $row[$column['key']] ?? null,
                $this->dataset['columns'],
            ),
            $this->dataset['export_rows'],
        );
    }

    public function headings(): array
    {
        return array_column($this->dataset['columns'], 'label');
    }

    public function title(): string
    {
        return mb_substr($this->dataset['title'], 0, 31);
    }

    public function columnFormats(): array
    {
        $formats = [];

        foreach ($this->dataset['columns'] as $index => $column) {
            $letter = Coordinate::stringFromColumnIndex($index + 1);

            $format = match ($column['format'] ?? 'text') {
                'money', 'number' => '#,##0',
                'percent' => '0.0',
                default => null,
            };

            if ($format !== null) {
                $formats[$letter] = $format;
            }
        }

        return $formats;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastColumn = Coordinate::stringFromColumnIndex(count($this->dataset['columns']));
        $header = 'A1:'.$lastColumn.'1';

        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);
        $sheet->getStyle($header)->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle($header)->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FF0B1B33');
        $sheet->getStyle($header)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        if ($this->dataset['totals_row'] !== null) {
            $totalRow = count($this->dataset['rows']) + 2;
            $range = 'A'.$totalRow.':'.$lastColumn.$totalRow;

            $sheet->getStyle($range)->getFont()->setBold(true);
            $sheet->getStyle($range)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFF1F5F9');
        }

        return [];
    }
}
