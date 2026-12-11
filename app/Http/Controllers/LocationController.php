<?php

namespace App\Http\Controllers;

use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class LocationController extends Controller
{
    public function index(): View
    {
        return view('master.locations', [
            'locations' => InventoryData::locationsWithCounts(),
        ]);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $location = Location::create($request->validated());

        return redirect()
            ->route('master.locations')
            ->with('status', 'Lokasi '.$location->name.' berhasil ditambahkan.');
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $location->update($request->validated());

        return redirect()
            ->route('master.locations')
            ->with('status', 'Lokasi '.$location->name.' berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $name = $location->name;
        $location->delete();

        return redirect()
            ->route('master.locations')
            ->with('status', 'Lokasi '.$name.' berhasil dihapus.');
    }
}
