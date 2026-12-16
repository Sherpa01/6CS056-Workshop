<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // The first array finds the admin by email; the second sets its values.
        // This way running the seeder again updates the admin instead of failing
        // on the duplicate email.
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('Admin@123'),
                'role'     => 'admin',
            ]
        );
    }
}
