<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@samataschool.edu.np'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('ChangeMe@123'),
                'role'              => 'admin',
                'status'            => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
