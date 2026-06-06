<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrador FARMABOL',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'vendedor@gmail.com'],
            [
                'name' => 'Vendedor FARMABOL',
                'password' => Hash::make('vendedor123'),
                'role' => 'vendedor',
            ]
        );
    }
}
