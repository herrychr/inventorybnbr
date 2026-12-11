<?php

namespace App\Http\Controllers;

use App\Support\InventoryData;
use Illuminate\Contracts\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        $samples = InventoryData::scanSamples();

        return view('scan.index', [
            'samples' => $samples,
            'quickSamples' => array_slice($samples, 0, 6),
        ]);
    }
}
