<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Label Inventori BNBR</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", sans-serif;
            color: #0b1b33;
        }

        .brand {
            font-size: 5pt;
            letter-spacing: 1.4pt;
            text-transform: uppercase;
            color: #64748b;
        }

        .code {
            font-family: "DejaVu Sans Mono", monospace;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 0.3pt;
        }

        .name {
            font-size: 6.5pt;
            font-weight: bold;
        }

        .room {
            font-size: 5.5pt;
            color: #64748b;
        }

        .layout {
            border-collapse: collapse;
        }

        .layout td {
            padding: 0;
            vertical-align: middle;
        }

        @if ($paper === 'thermal_50x30')
            @page { size: 50mm 30mm; margin: 2mm; }

            .sticker {
                width: 46mm;
                height: 25mm;
                overflow: hidden;
            }

            .layout {
                width: 46mm;
                height: 25mm;
            }

            .code-cell {
                width: 19mm;
            }

            .code-cell img {
                width: 19mm;
                height: 19mm;
            }

            .text-cell {
                width: 25mm;
                padding-left: 2mm !important;
            }

            .text-cell .brand,
            .text-cell .code,
            .text-cell .name,
            .text-cell .room {
                white-space: nowrap;
                overflow: hidden;
            }

            .text-cell .code { margin-top: 0.8mm; }
            .text-cell .name { margin-top: 0.8mm; }
            .text-cell .room { margin-top: 0.5mm; }

            .barcode-wrap {
                height: 25mm;
            }

            .barcode-img {
                width: 40mm;
                margin: 1mm 0 0.8mm;
            }

            .barcode-wrap .code { margin-top: 0.3mm; }
        @else
            @page { size: A4 portrait; margin: 10mm; }

            .sheet {
                width: 190mm;
            }

            table.grid {
                width: 190mm;
                border-collapse: collapse;
                table-layout: fixed;
            }

            td.cell {
                width: 63.33mm;
                height: 34mm;
                border: 0.2mm dashed #94a3b8;
                padding: 1.4mm;
                vertical-align: middle;
                overflow: hidden;
            }

            td.cell .layout {
                width: 100%;
            }

            td.cell .code-cell {
                width: 17mm;
            }

            td.cell .code-cell img {
                width: 17mm;
                height: 17mm;
            }

            td.cell .text-cell {
                padding-left: 1.5mm !important;
            }

            td.cell .code { margin-top: 0.6mm; }
            td.cell .name { margin-top: 0.6mm; }
            td.cell .room { margin-top: 0.4mm; }

            .barcode-img {
                width: 58mm;
                margin-bottom: 0.8mm;
            }

            .barcode-wrap .code { margin-top: 0.2mm; }
        @endif
    </style>
</head>
<body>
    @if ($paper === 'thermal_50x30')
        @foreach ($items as $item)
            <div class="sticker" @if (! $loop->last) style="page-break-after: always;" @endif>
                @if ($codeType === 'qr')
                    <table class="layout">
                        <tr>
                            <td class="code-cell">
                                <img src="{{ $item['image'] }}" alt="QR {{ $item['code'] }}">
                            </td>
                            <td class="text-cell">
                                <div class="brand">Inventori BNBR</div>
                                <div class="code">{{ $item['code'] }}</div>
                                @if ($showName)
                                    <div class="name">{{ \Illuminate\Support\Str::limit($item['name'], 34) }}</div>
                                @endif
                                @if ($showRoom)
                                    <div class="room">{{ \Illuminate\Support\Str::limit($item['room'].' · '.$item['category'], 36) }}</div>
                                @endif
                            </td>
                        </tr>
                    </table>
                @else
                    <div class="barcode-wrap">
                        <div class="brand">Inventori BNBR</div>
                        <img class="barcode-img" src="{{ $item['image'] }}" alt="Barcode {{ $item['code'] }}">
                        <div class="code">{{ $item['code'] }}</div>
                        @if ($showName)
                            <div class="name">{{ \Illuminate\Support\Str::limit($item['name'], 34) }}</div>
                        @endif
                        @if ($showRoom)
                            <div class="room">{{ \Illuminate\Support\Str::limit($item['room'].' · '.$item['category'], 36) }}</div>
                        @endif
                    </div>
                @endif
            </div>
        @endforeach
    @else
        @foreach (array_chunk($items, 24) as $sheet)
            <div class="sheet" @if (! $loop->last) style="page-break-after: always;" @endif>
                <table class="grid">
                    @foreach (array_chunk($sheet, 3) as $row)
                        <tr>
                            @foreach ($row as $item)
                                <td class="cell">
                                    @if ($codeType === 'qr')
                                        <table class="layout">
                                            <tr>
                                                <td class="code-cell">
                                                    <img src="{{ $item['image'] }}" alt="QR {{ $item['code'] }}">
                                                </td>
                                                <td class="text-cell">
                                                    <div class="brand">Inventori BNBR</div>
                                                    <div class="code">{{ $item['code'] }}</div>
                                                    @if ($showName)
                                                        <div class="name">{{ \Illuminate\Support\Str::limit($item['name'], 30) }}</div>
                                                    @endif
                                                    @if ($showRoom)
                                                        <div class="room">{{ \Illuminate\Support\Str::limit($item['room'], 26) }}</div>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @else
                                        <div class="barcode-wrap">
                                            <img class="barcode-img" src="{{ $item['image'] }}" alt="Barcode {{ $item['code'] }}">
                                            <div class="code">{{ $item['code'] }}</div>
                                            @if ($showName)
                                                <div class="name">{{ \Illuminate\Support\Str::limit($item['name'], 30) }}</div>
                                            @endif
                                            @if ($showRoom)
                                                <div class="room">{{ \Illuminate\Support\Str::limit($item['room'], 26) }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            @endforeach

                            @for ($fill = count($row); $fill < 3; $fill++)
                                <td class="cell"></td>
                            @endfor
                        </tr>
                    @endforeach
                </table>
            </div>
        @endforeach
    @endif
</body>
</html>
