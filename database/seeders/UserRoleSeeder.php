<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@desa.test'],
            [
                'name'     => 'Admin Desa',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kepala@desa.test'],
            [
                'name'     => 'Kepala Desa',
                'password' => Hash::make('password'),
                'role'     => 'kepala_desa',
            ]
        );
    }
}
