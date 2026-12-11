<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role');
        $allUsers = InventoryData::usersWithCounts();
        $users = $allUsers;

        if ($role && in_array($role, User::ROLES, true)) {
            $users = array_values(array_filter(
                $users,
                fn (array $user) => $user['role'] === $role,
            ));
        }

        return view('master.users', [
            'users' => $users,
            'role' => $role,
            'roleCounts' => collect($allUsers)->countBy('role')->all(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        return redirect()
            ->route('master.users')
            ->with('status', 'Pengguna '.$user->name.' berhasil ditambahkan.');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if ($user->is(Auth::user()) && $data['role'] !== User::ROLE_ADMIN) {
            return redirect()
                ->route('master.users')
                ->with('error', 'Anda tidak dapat menurunkan role akun yang sedang digunakan.');
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('master.users')
            ->with('status', 'Pengguna '.$user->name.' berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return redirect()
                ->route('master.users')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->assignments()->whereNull('returned_date')->exists()) {
            return redirect()
                ->route('master.users')
                ->with('error', 'Pengguna masih memegang aset aktif. Kembalikan aset terlebih dahulu.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('master.users')
            ->with('status', 'Pengguna '.$name.' berhasil dihapus.');
    }
}
