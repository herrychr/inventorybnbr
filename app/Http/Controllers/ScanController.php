<?php

namespace App\Http\Controllers;

use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index(Request $request): View
    {
        $samples = InventoryData::scanSamples();

        return view('scan.index', [
            'samples' => $samples,
            'quickSamples' => array_slice($samples, 0, 6),
            'recentScans' => InventoryData::recentScans($request->user()?->id, 5),
        ]);
    }
}
