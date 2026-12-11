<?php

namespace App\Http\Controllers;

use App\Support\MockData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function locations(): View
    {
        return view('master.locations', [
            'locations' => MockData::locationsWithCounts(),
        ]);
    }

    public function rooms(Request $request): View
    {
        $locationId = $request->integer('location') ?: null;

        return view('master.rooms', [
            'rooms' => MockData::roomsWithCounts($locationId),
            'locations' => MockData::locations(),
            'locationId' => $locationId,
        ]);
    }

    public function categories(): View
    {
        return view('master.categories', [
            'categories' => MockData::categoriesWithCounts(),
        ]);
    }

    public function users(Request $request): View
    {
        $role = $request->query('role');
        $users = MockData::usersWithCounts();

        if ($role && in_array($role, ['admin', 'finance', 'staff'], true)) {
            $users = array_values(array_filter(
                $users,
                fn (array $user) => $user['role'] === $role,
            ));
        }

        return view('master.users', [
            'users' => $users,
            'role' => $role,
            'roleCounts' => collect(MockData::usersWithCounts())->countBy('role')->all(),
        ]);
    }
}
