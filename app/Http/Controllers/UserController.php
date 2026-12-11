<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Support\InventoryData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(): View
    {
        return view('master.users', [
            'users' => InventoryData::activeUsers(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create([
            ...$request->validated(),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        return redirect()
            ->route('master.users')
            ->with('status', 'Akun admin '.$user->name.' berhasil ditambahkan.');
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('master.users')
            ->with('status', 'Akun admin '.$user->name.' berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(Auth::user())) {
            return redirect()
                ->route('master.users')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if (User::query()->where('is_active', true)->count() <= 1) {
            return redirect()
                ->route('master.users')
                ->with('error', 'Minimal satu akun admin aktif harus tetap ada.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('master.users')
            ->with('status', 'Akun admin '.$name.' berhasil dihapus.');
    }
}
