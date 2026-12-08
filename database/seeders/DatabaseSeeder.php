<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'name' => 'Radin Kamaliq',
                'email' => 'radinkamaliq@gmail.com',
                'password' => Hash::make('admin123'),
            ],
            [
                'name' => 'Attaya Arkarna',
                'email' => 'attayaarkarna12@gmail.com',
                'password' => Hash::make('admin123'),
            ],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                ['name' => $admin['name'], 'password' => $admin['password']],
            );
        }
    }
}
