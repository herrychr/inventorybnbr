<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceRequest;
use App\Http\Requests\UpdateMaintenanceRequest;
use App\Models\AssetMaintenance;
use App\Models\Item;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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

    public function store(MaintenanceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $item = Item::query()->findOrFail($data['maintenance_item_id']);

        if ($item->item_type !== 'asset') {
            throw ValidationException::withMessages([
                'maintenance_item_id' => 'Laporan service hanya untuk aset tetap.',
            ]);
        }

        AssetMaintenance::create([
            'item_id' => $item->id,
            'reported_by' => $request->user()->id,
            'service_date' => $data['service_date'],
            'vendor_name' => $data['service_vendor'] ?? null,
            'issue_description' => $data['service_issue'],
            'cost' => $data['service_cost'],
            'status' => $data['service_status'],
        ]);

        if ($item->item_condition === 'baik') {
            $item->update(['item_condition' => 'rusak_ringan']);
        }

        $message = 'Laporan service '.$item->name.' berhasil disimpan.';

        if ($request->input('redirect_to') === 'item') {
            return redirect()
                ->route('items.show', ['item_code' => $item->item_code])
                ->with('status', $message);
        }

        return redirect()->route('maintenances.index')->with('status', $message);
    }

    public function update(UpdateMaintenanceRequest $request, AssetMaintenance $maintenance): RedirectResponse
    {
        $data = $request->validated();

        $maintenance->update([
            'service_date' => $data['update_service_date'],
            'completion_date' => $data['update_completion_date'] ?? null,
            'vendor_name' => $data['update_vendor_name'] ?? null,
            'issue_description' => $data['update_issue_description'],
            'action_taken' => $data['update_action_taken'] ?? null,
            'cost' => $data['update_cost'],
            'status' => $data['update_status'],
        ]);

        if ($data['update_status'] === 'completed') {
            $maintenance->item?->update(['item_condition' => 'baik']);
        }

        return redirect()
            ->route('maintenances.index')
            ->with('status', 'Status service '.$maintenance->item?->name.' berhasil diperbarui.');
    }
}
