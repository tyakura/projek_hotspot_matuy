<?php

namespace App\Http\Controllers;

use App\Services\MikrotikService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ActiveSessionController extends Controller
{
    public function index(MikrotikService $mikrotik): View
    {
        $status = $mikrotik->checkConnection();
        $sessions = $status['available'] ? $mikrotik->getActiveSessions() : [];

        return view('sessions.index', [
            'status' => $status,
            'sessions' => $sessions,
            'fetchedAt' => $status['available'] ? Carbon::now() : null,
        ]);
    }

    public function disconnect(Request $request, MikrotikService $mikrotik, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['nullable', 'string', 'max:100'],
        ]);

        $username = $validated['username'] ?? '-';

        try {
            $mikrotik->disconnectActiveSession($id);

            // Verifikasi: baca ulang daftar sesi.
            $remaining = array_filter(
                $mikrotik->getActiveSessions(),
                fn ($s) => $s['id'] === $id,
            );

            if ($remaining !== []) {
                AdminActivityLogger::log('disconnect_user', $username, 'Sesi masih terlihat setelah perintah disconnect.', 'failed');

                return redirect()
                    ->route('admin.sessions.index')
                    ->with('error', "Sesi {$username} masih aktif. Perintah disconnect belum berhasil.");
            }

            AdminActivityLogger::log('disconnect_user', $username, 'Sesi pengguna diputus melalui MikroTik API.');

            return redirect()
                ->route('admin.sessions.index')
                ->with('success', "Pengguna {$username} berhasil diputus dari hotspot.");
        } catch (\Throwable $e) {
            AdminActivityLogger::log('disconnect_user', $username, 'Gagal memutus sesi: '.$e->getMessage(), 'failed');

            return redirect()
                ->route('admin.sessions.index')
                ->with('error', 'Gagal memutus sesi: '.$e->getMessage());
        }
    }
}
