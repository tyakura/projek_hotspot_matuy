<?php

namespace App\Http\Controllers;

use App\Models\AdminActionLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AdminActionLog::with('admin')
            ->latest('created_at')
            ->limit(200);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('target_username', 'like', "%{$search}%");
            });
        }

        return view('logs.index', [
            'logs' => $query->get(),
            'search' => $search,
        ]);
    }
}
