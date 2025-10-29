<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'prueba@prueba.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('Abril2025'),
            ]
        );

        $user->assignRole('admin');
    }
}
