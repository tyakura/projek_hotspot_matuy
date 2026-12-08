<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Manajemen akun administrator aplikasi.
 * Hanya dapat diakses oleh admin yang sudah login (middleware auth).
 */
class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin-users.index', [
            'admins' => User::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin-users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh admin lain.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        AdminActivityLogger::log('add_admin', $admin->email, "Admin baru ditambahkan: {$admin->email}");

        return redirect()
            ->route('admin.admin-users.index')
            ->with('success', "Admin {$admin->email} berhasil ditambahkan.");
    }

    public function destroy(Request $request, User $adminUser): RedirectResponse
    {
        // Admin tidak boleh menghapus akun dirinya sendiri.
        if ($adminUser->id === auth()->id()) {
            return redirect()
                ->route('admin.admin-users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $email = $adminUser->email;
        $adminUser->delete();

        AdminActivityLogger::log('remove_admin', $email, "Admin dihapus: {$email}");

        return redirect()
            ->route('admin.admin-users.index')
            ->with('success', "Admin {$email} berhasil dihapus.");
    }
}
