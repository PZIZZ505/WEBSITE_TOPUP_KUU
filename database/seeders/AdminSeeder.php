<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Topup KUU',
            'email' => 'admin@topupkuu.com',
            'password' => Hash::make('Admin123456'),
            'is_admin' => true,
        ]);
    }
}
