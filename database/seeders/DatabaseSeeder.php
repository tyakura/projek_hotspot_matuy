<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Buat akun administrator awal.
     * Ubah kredensial melalui .env sebelum demo.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@hotspot.local')],
            [
                'name' => env('ADMIN_NAME', 'Administrator Hotspot'),
                'password' => env('ADMIN_PASSWORD', 'admin123'),
            ],
        );
    }
}
