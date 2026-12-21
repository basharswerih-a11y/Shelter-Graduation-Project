<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
       
        User::firstOrCreate(
            ['email' => 'saleem@gmail.com'],
            [
                'name' => 'مدير المركز',
                'password' => Hash::make('saleem$2026'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}
