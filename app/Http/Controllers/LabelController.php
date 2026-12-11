<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Support\InventoryData;
use App\Support\LabelCode;
use Dompdf\Dompdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LabelController extends Controller
{
    public function index(Request $request): View
    {
        $items = InventoryData::labelItems();

        $requested = $request->query('items', []);
        $requested = is_array($requested) ? $requested : explode(',', (string) $requested);
        $preselected = array_values(array_filter(array_map('trim', $requested)));

        return view('labels.index', [
            'items' => $items,
            'preselected' => $preselected,
        ]);
    }

    public function print(Request $request): Response
    {
        $data = $request->validate([
            'item_ids' => ['required', 'array', 'min:1', 'max:100'],
            'item_ids.*' => ['integer', Rule::exists('items', 'id')->whereNull('deleted_at')],
            'code_type' => ['required', Rule::in(['qr', 'barcode'])],
            'paper_size' => ['required', Rule::in(['thermal_50x30', 'a4_grid'])],
            'show_name' => ['nullable', 'boolean'],
            'show_room' => ['nullable', 'boolean'],
        ], [
            'item_ids.required' => 'Pilih minimal satu barang untuk dicetak.',
            'item_ids.*.exists' => 'Barang yang dipilih tidak ditemukan.',
            'code_type.required' => 'Jenis kode wajib dipilih.',
            'paper_size.required' => 'Ukuran kertas wajib dipilih.',
        ]);

        $codeType = $data['code_type'];
        $imageSize = $data['paper_size'] === 'thermal_50x30' ? 480 : 400;

        $items = Item::query()
            ->with(['room:id,name', 'category:id,name'])
            ->whereIn('id', $data['item_ids'])
            ->orderBy('item_code')
            ->get()
            ->map(fn (Item $item) => [
                'code' => $item->item_code,
                'name' => $item->name,
                'room' => $item->room?->name ?? 'Belum ditempatkan',
                'category' => $item->category?->name ?? 'Tanpa Kategori',
                'image' => $codeType === 'qr'
                    ? LabelCode::qrDataUri(
                        route('items.scan', ['item_code' => $item->item_code]),
                        $imageSize,
                    )
                    : LabelCode::barcodeDataUri($item->item_code, 110),
            ])
            ->all();

        if ($items === []) {
            throw ValidationException::withMessages([
                'item_ids' => 'Barang yang dipilih tidak ditemukan.',
            ]);
        }

        $paper = $data['paper_size'];

        $html = view('labels.pdf', [
            'items' => $items,
            'codeType' => $codeType,
            'paper' => $paper,
            'showName' => $request->boolean('show_name'),
            'showRoom' => $request->boolean('show_room'),
        ])->render();

        $dompdf = new Dompdf([
            'isRemoteEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
        ]);

        if ($paper === 'thermal_50x30') {
            // 50mm x 30mm converted to PDF points (1mm = 72 / 25.4).
            $dompdf->setPaper([0, 0, 141.732, 85.039], 'portrait');
        } else {
            $dompdf->setPaper('A4', 'portrait');
        }

        $dompdf->loadHtml($html);
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="label-'.now()->format('Ymd-His').'.pdf"',
        ]);
    }
}
