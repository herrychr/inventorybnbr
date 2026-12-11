@php
    $totals = $dataset['totals_row'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $dataset['title'] }}</title>
    <style>
        @page {
            margin: 12mm 10mm 14mm 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #0f172a;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 8.5px;
            line-height: 1.35;
        }

        .brand {
            color: #047857;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .printed {
            color: #64748b;
            font-size: 8px;
            text-align: right;
        }

        h1 {
            margin: 4px 0 2px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: -0.01em;
        }

        .description {
            margin: 0 0 6px;
            color: #475569;
            font-size: 8.5px;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .meta td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #334155;
            font-size: 8px;
            vertical-align: top;
        }

        .meta strong {
            color: #0f172a;
        }

        .data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data th,
        .data td {
            padding: 4px 5px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
            word-wrap: break-word;
        }

        .data thead th {
            background: #0b1b33;
            color: #ffffff;
            font-size: 7.5px;
            font-weight: bold;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .data tbody tr:nth-child(even) td {
            background: #fbfdff;
        }

        .data tbody tr {
            page-break-inside: avoid;
        }

        .data td.num,
        .data th.num {
            text-align: right;
        }

        .data tfoot td {
            background: #f1f5f9;
            font-weight: bold;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .summary td {
            padding: 5px 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .summary .label {
            color: #64748b;
            font-size: 7px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .summary .value {
            font-size: 10px;
            font-weight: bold;
        }

        .footer {
            margin-top: 12px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 7.5px;
        }
    </style>
</head>
<body>
    <table class="meta">
        <tr>
            <td class="brand" style="border: 0; background: transparent; padding: 0 0 4px;">
                Inventori BNBR · Sistem Manajemen Aset
            </td>
            <td class="printed" style="border: 0; background: transparent; padding: 0 0 4px;">
                Dicetak {{ waktu_id($dataset['generated_at']) }}
            </td>
        </tr>
    </table>

    <h1>{{ $dataset['title'] }}</h1>
    <p class="description">{{ $dataset['description'] }}</p>

    <table class="meta">
        <tr>
            <td style="width: 32%;"><strong>Periode:</strong> {{ $dataset['period_label'] }}</td>
            <td><strong>Filter:</strong> {{ $dataset['filter_summary'] }}</td>
        </tr>
    </table>

    <table class="data">
        <colgroup>
            @foreach ($dataset['columns'] as $column)
                <col style="width: {{ $column['width'] }}%;">
            @endforeach
        </colgroup>
        <thead>
            <tr>
                @foreach ($dataset['columns'] as $column)
                    <th @class(['num' => ($column['align'] ?? 'left') === 'right'])>{{ $column['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($dataset['rows'] as $row)
                <tr>
                    @foreach ($dataset['columns'] as $column)
                        <td @class(['num' => ($column['align'] ?? 'left') === 'right'])>
                            {{ report_value($column['format'] ?? 'text', $row[$column['key']] ?? null) }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($dataset['columns']) }}" style="text-align: center; color: #64748b;">
                        Tidak ada data untuk filter ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        @if ($totals !== null)
            <tfoot>
                <tr>
                    @foreach ($dataset['columns'] as $column)
                        <td @class(['num' => ($column['align'] ?? 'left') === 'right'])>
                            {{ ($totals[$column['key']] ?? null) !== null ? report_value($column['format'] ?? 'text', $totals[$column['key']]) : '' }}
                        </td>
                    @endforeach
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="summary">
        <tr>
            @foreach ($dataset['summary'] as $summary)
                <td>
                    <div class="label">{{ $summary['label'] }}</div>
                    <div class="value">{{ report_value($summary['format'], $summary['value']) }}</div>
                </td>
            @endforeach
        </tr>
    </table>

    <p class="footer">
        Laporan dibuat otomatis oleh Inventori BNBR. Nilai penyusutan memakai metode straight-line
        dan dihitung per {{ tanggal_id(now()->toDateString(), 'd F Y') }}.
    </p>
</body>
</html>
