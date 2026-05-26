<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::updateOrCreate(
            ['email' => 'admin@clariva.edu'],
            [
                'name' => 'Admin User',
                'password_hash' => Hash::make('password'),
                'role' => 'superadmin',
                'is_active' => true,
            ]
        );
    }
}
