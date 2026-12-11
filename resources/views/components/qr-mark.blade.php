@props(['code' => 'ITEM', 'class' => 'h-28 w-28'])

@php
    $size = 21;
    $modules = array_fill(0, $size, array_fill(0, $size, 0));
    $reserved = array_fill(0, $size, array_fill(0, $size, 0));
    $seed = crc32((string) $code) ?: 1;

    $random = function () use (&$seed) {
        $seed = (int) ((1103515245 * $seed + 12345) % 2147483648);

        return $seed / 2147483648;
    };

    $reserveFinder = function (int $top, int $left) use (&$modules, &$reserved, $size): void {
        for ($row = -1; $row <= 7; $row++) {
            for ($column = -1; $column <= 7; $column++) {
                $targetRow = $top + $row;
                $targetColumn = $left + $column;

                if ($targetRow < 0 || $targetRow >= $size || $targetColumn < 0 || $targetColumn >= $size) {
                    continue;
                }

                $reserved[$targetRow][$targetColumn] = 1;

                if ($row < 0 || $row > 6 || $column < 0 || $column > 6) {
                    $modules[$targetRow][$targetColumn] = 0;

                    continue;
                }

                $isBorder = $row === 0 || $row === 6 || $column === 0 || $column === 6;
                $isCenter = $row >= 2 && $row <= 4 && $column >= 2 && $column <= 4;

                $modules[$targetRow][$targetColumn] = ($isBorder || $isCenter) ? 1 : 0;
            }
        }
    };

    $reserveFinder(0, 0);
    $reserveFinder(0, $size - 7);
    $reserveFinder($size - 7, 0);

    for ($index = 8; $index < $size - 8; $index++) {
        $reserved[6][$index] = 1;
        $reserved[$index][6] = 1;
        $modules[6][$index] = $index % 2 === 0 ? 1 : 0;
        $modules[$index][6] = $index % 2 === 0 ? 1 : 0;
    }

    for ($row = 0; $row < $size; $row++) {
        for ($column = 0; $column < $size; $column++) {
            if (! $reserved[$row][$column]) {
                $modules[$row][$column] = $random() < 0.46 ? 1 : 0;
            }
        }
    }

    $rects = '';

    for ($row = 0; $row < $size; $row++) {
        for ($column = 0; $column < $size; $column++) {
            if ($modules[$row][$column]) {
                $rects .= '<rect x="'.($column + 2).'" y="'.($row + 2).'" width="1" height="1"/>';
            }
        }
    }
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 25 25" role="img" aria-label="QR prototipe untuk {{ $code }}">
    <rect width="25" height="25" fill="#ffffff" />
    <g fill="#0b1b33" shape-rendering="crispEdges">{!! $rects !!}</g>
</svg>
