<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use Illuminate\Contracts\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        $samples = MockData::scanSamples();

        return view('scan.index', [
            'samples' => $samples,
            'quickSamples' => array_slice($samples, 0, 6),
        ]);
    }
}
