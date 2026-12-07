<?php

namespace App\Http\Controllers;

use App\Models\AdminActionLog;

/**
 * Helper pencatat log aksi admin dari dalam controller.
 * Log tidak pernah berisi password atau kredensial.
 */
class AdminActivityLogger
{
    public static function logFor(int $adminId, string $action, ?string $targetUsername = null, ?string $description = null, string $result = 'success'): void
    {
        try {
            AdminActionLog::record($adminId, $action, $targetUsername, $description, $result);
        } catch (\Throwable) {
            // Logging tidak boleh menggagalkan aksi utama.
        }
    }

    public static function log(string $action, ?string $targetUsername = null, ?string $description = null, string $result = 'success'): void
    {
        $adminId = auth()->id();
        if ($adminId === null) {
            return;
        }
        static::logFor($adminId, $action, $targetUsername, $description, $result);
    }
}
