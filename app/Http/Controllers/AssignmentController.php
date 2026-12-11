<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignAssetRequest;
use App\Http\Requests\ReturnAssignmentRequest;
use App\Models\AssetAssignment;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class AssignmentController extends Controller
{
    public function store(AssignAssetRequest $request, Item $item): RedirectResponse
    {
        if ($item->item_type !== 'asset') {
            throw ValidationException::withMessages([
                'assign_employee_id' => 'Hanya aset tetap yang dapat diserahkan ke karyawan.',
            ]);
        }

        if ($item->assignments()->whereNull('returned_date')->exists()) {
            throw ValidationException::withMessages([
                'assign_employee_id' => 'Aset ini masih dipegang karyawan lain. Catat pengembalian terlebih dahulu.',
            ]);
        }

        $data = $request->validated();

        AssetAssignment::create([
            'item_id' => $item->id,
            'employee_id' => $data['assign_employee_id'],
            'assigned_date' => $data['assign_date'],
            'condition_on_assign' => $data['assign_condition'],
            'notes' => $data['assign_notes'] ?? null,
        ]);

        return redirect()
            ->route('items.show', ['item_code' => $item->item_code])
            ->with('status', 'Serah terima '.$item->name.' berhasil dicatat.');
    }

    public function markReturned(ReturnAssignmentRequest $request, AssetAssignment $assignment): RedirectResponse
    {
        if (! $assignment->isActive()) {
            throw ValidationException::withMessages([
                'return_date' => 'Assignment ini sudah dikembalikan sebelumnya.',
            ]);
        }

        $data = $request->validated();
        $notes = $assignment->notes;

        if (filled($data['return_notes'] ?? null)) {
            $notes = trim(($notes ? $notes."\n" : '').'Pengembalian: '.$data['return_notes']);
        }

        $assignment->update([
            'returned_date' => $data['return_date'],
            'condition_on_return' => $data['return_condition'],
            'notes' => $notes,
        ]);

        $assignment->item?->update(['item_condition' => $data['return_condition']]);

        return redirect()
            ->route('items.show', ['item_code' => $assignment->item?->item_code])
            ->with('status', 'Pengembalian aset berhasil dicatat.');
    }
}
