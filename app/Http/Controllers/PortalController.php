<?php

namespace App\Http\Controllers;

use App\Services\Mikrotik\MikrotikException;
use App\Services\MikrotikService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Captive portal pengguna hotspot.
 *
 * Halaman login di sini adalah pratinjau desain. Login sungguhan
 * dilakukan oleh MikroTik melalui file public/hotspot/login.html
 * yang diunggah ke router.
 *
 * Halaman status menampilkan informasi sesi aktif pengguna dari MikroTik.
 */
class PortalController extends Controller
{
    public function showLogin(): View
    {
        return view('portal.login');
    }

    /**
     * Tangkap submit login dari halaman pratinjau.
     * Pada router sungguhan proses ini dilakukan MikroTik, bukan Laravel.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Simpan username sementara di session untuk ditampilkan di halaman status.
        $request->session()->put('portal_username', $request->input('username'));

        return redirect()->route('portal.status');
    }

    /**
     * Halaman status koneksi pengguna.
     * Data diambil dari MikroTik — dicari berdasarkan username di session.
     */
    public function status(Request $request, MikrotikService $mikrotik): View
    {
        $username = $request->session()->get('portal_username');
        $session = null;
        $unavailable = false;

        if ($username) {
            try {
                $mikrotikStatus = $mikrotik->checkConnection();
                if ($mikrotikStatus['available']) {
                    $sessions = $mikrotik->getActiveSessions();
                    foreach ($sessions as $s) {
                        if ($s['user'] === $username) {
                            $session = $s;
                            break;
                        }
                    }
                } else {
                    $unavailable = true;
                }
            } catch (MikrotikException) {
                $unavailable = true;
            }
        }

        // Fallback data tampilan jika tidak ada data MikroTik
        if ($session === null) {
            $session = [
                'user' => $username ?? '—',
                'address' => '—',
                'uptime' => '—',
                'session-time-left' => null,
                'bytes-in' => 0,
                'bytes-out' => 0,
                'bytes-in-nice' => null,
                'bytes-out-nice' => null,
                'mac-address' => null,
            ];
        }

        return view('portal.status', [
            'session' => $session,
            'unavailable' => $unavailable,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('portal_username');

        return redirect()->route('portal.login');
    }
}
