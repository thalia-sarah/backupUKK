<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin123'],
            [
                'name' => 'admin',
                'nis' => '0001',
                'role' => 'admin',
                'kelas' => 'admin',
                'password' => Hash::make('admin123'),
            ]
            );
    }
}
