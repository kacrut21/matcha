<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::query()->orderBy('role')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:executive,staff',
            'password' => 'required|string|min:8',
        ]);

        User::create($validated);

        return back()->with('success', 'User admin berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:executive,staff',
            'password' => 'nullable|string|min:8',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'executive' && $this->executiveCount() <= 1) {
            return back()->withErrors([
                'role' => 'Akun executive terakhir tidak bisa diturunkan menjadi staff.'
            ])->withInput();
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', 'User admin berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'user' => 'Akun yang sedang dipakai tidak bisa dihapus.'
            ]);
        }

        if ($user->role === 'executive' && $this->executiveCount() <= 1) {
            return back()->withErrors([
                'user' => 'Executive terakhir tidak bisa dihapus.'
            ]);
        }

        $user->delete();

        return back()->with('success', 'User admin berhasil dihapus.');
    }

    private function executiveCount(): int
    {
        return User::query()->where('role', 'executive')->count();
    }
}
