<?php

namespace Database\Seeders;

use App\Models\V1\User\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            [
                'email' => 'admin@gmail.com',
            ],
            [
                'name'     => 'Admin',
                'password' => '123456789',
                'role'     => 'admin',
            ]
        );
    }
}
