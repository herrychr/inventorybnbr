<?php

namespace App\Http\Controllers;

use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $all = InventoryData::maintenances();
        $maintenances = $all;

        if ($status && in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $maintenances = array_values(array_filter(
                $maintenances,
                fn (array $maintenance) => $maintenance['status'] === $status,
            ));
        }

        return view('maintenances.index', [
            'maintenances' => $maintenances,
            'status' => $status,
            'counts' => collect($all)->countBy('status')->all(),
            'items' => array_values(array_filter(
                InventoryData::items(),
                fn (array $item) => $item['item_type'] === 'asset',
            )),
        ]);
    }
}
