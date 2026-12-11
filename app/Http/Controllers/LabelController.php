<?php

namespace App\Http\Controllers;

use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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
}
