<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Seed the application's superadmin account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@desa.test'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('vario techno'),
                'role' => User::ROLE_SUPERADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
