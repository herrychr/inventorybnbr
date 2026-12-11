<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $locationId = $request->integer('location') ?: null;

        return view('master.rooms', [
            'rooms' => InventoryData::roomsWithCounts($locationId),
            'locations' => InventoryData::locations(),
            'locationId' => $locationId,
        ]);
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $room = Room::create($request->validated());

        return redirect()
            ->route('master.rooms')
            ->with('status', 'Ruangan '.$room->name.' berhasil ditambahkan.');
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()
            ->route('master.rooms')
            ->with('status', 'Ruangan '.$room->name.' berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $name = $room->name;
        $room->delete();

        return redirect()
            ->route('master.rooms')
            ->with('status', 'Ruangan '.$name.' berhasil dihapus.');
    }
}
