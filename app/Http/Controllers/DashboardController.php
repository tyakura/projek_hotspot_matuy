<?php

namespace App\Http\Controllers;

use App\Services\MikrotikService;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(MikrotikService $mikrotik): View
    {
        $status = ['available' => false, 'message' => null];
        $sessions = [];
        $accounts = [];
        $fetchedAt = null;

        try {
            $status = $mikrotik->checkConnection();
            if ($status['available']) {
                $sessions = $mikrotik->getActiveSessions();
                $accounts = $mikrotik->getHotspotUsers();
                $fetchedAt = Carbon::now();
            }
        } catch (\Throwable $e) {
            $status = ['available' => false, 'message' => $e->getMessage()];
        }

        $totalIn = array_sum(array_map(fn ($s) => (int) ($s['bytes-in'] ?? 0), $sessions));
        $totalOut = array_sum(array_map(fn ($s) => (int) ($s['bytes-out'] ?? 0), $sessions));

        return view('dashboard', [
            'status' => $status,
            'sessions' => $sessions,
            'recentSessions' => array_slice($sessions, 0, 8),
            'stats' => [
                'accounts' => count($accounts),
                'active' => count($sessions),
                'upload' => MikrotikService::formatBytes($totalOut),
                'download' => MikrotikService::formatBytes($totalIn),
            ],
            'fetchedAt' => $fetchedAt,
        ]);
    }
}
