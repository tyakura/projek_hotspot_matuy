<?php

namespace App\Http\Controllers;

use App\Services\Mikrotik\MikrotikException;
use App\Services\MikrotikService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class HotspotAccountController extends Controller
{
    public function index(MikrotikService $mikrotik, Request $request): View
    {
        $status = $mikrotik->checkConnection();
        $accounts = $status['available'] ? $mikrotik->getHotspotUsers() : [];

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $accounts = array_values(array_filter(
                $accounts,
                fn ($a) => str_contains(mb_strtolower((string) $a['name']), mb_strtolower($search)),
            ));
        }

        return view('accounts.index', [
            'status' => $status,
            'accounts' => $accounts,
            'search' => $search,
            'fetchedAt' => $status['available'] ? Carbon::now() : null,
        ]);
    }

    public function create(): View
    {
        return view('accounts.create');
    }

    public function store(Request $request, MikrotikService $mikrotik): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9._-]+$/'],
            'password' => ['required', 'string', 'min:4', 'max:100'],
            'password_confirmation' => ['required', 'same:password'],
            'profile' => ['nullable', 'string', 'max:100'],
            'limit_uptime' => ['nullable', 'string', 'max:50', 'regex:/^\d+[smhdw](\d+[smhdw])*$/'],
            'comment' => ['nullable', 'string', 'max:255'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, dan tanda hubung.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 4 karakter.',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok.',
            'limit_uptime.regex' => 'Format durasi tidak valid. Contoh: 1h, 30m, 1d, 1w3d.',
        ]);

        try {
            if ($mikrotik->findHotspotUserByName($validated['username']) !== null) {
                return back()
                    ->withErrors(['username' => "Username {$validated['username']} sudah ada pada MikroTik."])
                    ->withInput();
            }

            $account = $mikrotik->createHotspotUser(
                $validated['username'],
                $validated['password'],
                $validated['profile'] ?: null,
                $validated['limit_uptime'] ?: null,
                $validated['comment'] ?: null,
            );

            $mikrotik->syncLocalRecord(
                (int) auth()->id(),
                $validated['username'],
                $account['profile'] ?? null,
                $account['limit-uptime'] ?? null,
            );

            AdminActivityLogger::log(
                'create_user',
                $validated['username'],
                'Akun hotspot dibuat'.($validated['limit_uptime'] ? " dengan batas durasi {$validated['limit_uptime']}" : '').'.'
            );

            return redirect()
                ->route('admin.accounts.index')
                ->with('success', "Akun {$validated['username']} berhasil dibuat di MikroTik.");
        } catch (MikrotikException|\Throwable $e) {
            AdminActivityLogger::log('create_user', $validated['username'] ?? null, 'Gagal membuat akun: '.$e->getMessage(), 'failed');

            return back()
                ->with('error', 'Gagal membuat akun di MikroTik: '.$e->getMessage())
                ->withInput();
        }
    }

    public function edit(MikrotikService $mikrotik, string $username): View|RedirectResponse
    {
        $status = $mikrotik->checkConnection();
        if (! $status['available']) {
            return redirect()->route('admin.accounts.index')->with('error', $status['message']);
        }

        $account = $mikrotik->findHotspotUserByName($username);
        if ($account === null) {
            return redirect()->route('admin.accounts.index')->with('error', "Akun {$username} tidak ditemukan pada MikroTik.");
        }

        return view('accounts.edit', ['account' => $account]);
    }

    public function update(Request $request, MikrotikService $mikrotik, string $username): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['nullable', 'string', 'min:4', 'max:100'],
            'password_confirmation' => ['nullable', 'same:password'],
            'profile' => ['nullable', 'string', 'max:100'],
            'limit_uptime' => ['nullable', 'string', 'max:50', 'regex:/^\d+[smhdw](\d+[smhdw])*$/'],
            'comment' => ['nullable', 'string', 'max:255'],
        ], [
            'password.min' => 'Password minimal 4 karakter.',
            'password_confirmation.same' => 'Konfirmasi password tidak cocok.',
            'limit_uptime.regex' => 'Format durasi tidak valid. Contoh: 1h, 30m, 1d, 1w3d.',
        ]);

        try {
            $account = $mikrotik->findHotspotUserByName($username);
            if ($account === null) {
                return redirect()->route('admin.accounts.index')->with('error', "Akun {$username} tidak ditemukan pada MikroTik.");
            }

            $mikrotik->updateHotspotUser(
                (string) $account['id'],
                $validated['password'] ?: null,
                $validated['profile'],
                $validated['limit_uptime'],
                $validated['comment'],
            );

            // Verifikasi perubahan dengan membaca ulang.
            $fresh = $mikrotik->findHotspotUserByName($username);
            if ($fresh === null) {
                return back()->with('error', 'Perubahan tidak dapat diverifikasi. Akun tidak ditemukan.');
            }

            $mikrotik->syncLocalRecord(
                (int) auth()->id(),
                $username,
                $fresh['profile'] ?? null,
                $fresh['limit-uptime'] ?? null,
            );

            AdminActivityLogger::log(
                'update_user',
                $username,
                'Akun diperbarui'.($validated['limit_uptime'] ? " (batas durasi {$validated['limit_uptime']})" : '').($validated['password'] ? ', password diganti' : '').'.'
            );

            return redirect()
                ->route('admin.accounts.index')
                ->with('success', "Akun {$username} berhasil diperbarui.");
        } catch (MikrotikException|\Throwable $e) {
            AdminActivityLogger::log('update_user', $username, 'Gagal memperbarui akun: '.$e->getMessage(), 'failed');

            return back()
                ->with('error', 'Gagal memperbarui akun di MikroTik: '.$e->getMessage())
                ->withInput();
        }
    }

    public function destroy(MikrotikService $mikrotik, string $username): RedirectResponse
    {
        try {
            $account = $mikrotik->findHotspotUserByName($username);
            if ($account === null) {
                return redirect()->route('admin.accounts.index')->with('error', "Akun {$username} tidak ditemukan pada MikroTik.");
            }

            $mikrotik->deleteHotspotUser((string) $account['id']);

            if ($mikrotik->findHotspotUserByName($username) !== null) {
                AdminActivityLogger::log('delete_user', $username, 'Akun masih terlihat setelah perintah hapus.', 'failed');

                return redirect()->route('admin.accounts.index')->with('error', 'Akun masih ada. Penghapusan belum berhasil.');
            }

            AdminActivityLogger::log('delete_user', $username, 'Akun hotspot dihapus dari MikroTik.');

            return redirect()->route('admin.accounts.index')->with('success', "Akun {$username} berhasil dihapus dari MikroTik.");
        } catch (MikrotikException|\Throwable $e) {
            AdminActivityLogger::log('delete_user', $username, 'Gagal menghapus akun: '.$e->getMessage(), 'failed');

            return redirect()->route('admin.accounts.index')->with('error', 'Gagal menghapus akun: '.$e->getMessage());
        }
    }
}
