<?php

namespace App\Support;

use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;
use Picqer\Barcode\BarcodeGenerator;
use Picqer\Barcode\BarcodeGeneratorPNG;

/**
 * Real QR / Code128 encoders used by the UI and the DomPDF label output.
 * They emit PNG data URIs so both browsers and DomPDF can render them
 * without relying on SVG font paths.
 */
class LabelCode
{
    public static function qrDataUri(string $payload, int $size = 300): string
    {
        $renderer = new GDLibRenderer($size, 2);
        $png = (new Writer($renderer))->writeString($payload);

        return 'data:image/png;base64,'.base64_encode($png);
    }

    public static function barcodeDataUri(string $code, int $height = 70): string
    {
        $png = (new BarcodeGeneratorPNG)->getBarcode(
            $code,
            BarcodeGenerator::TYPE_CODE_128,
            2,
            $height,
        );

        return 'data:image/png;base64,'.base64_encode($png);
    }
}
