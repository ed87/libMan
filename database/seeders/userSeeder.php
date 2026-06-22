<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * These are db seed to create users.
     */
    public function run(): void
    {
        // 1. Create a Librarian (Admin)
        User::create([
            'username' => 'admin',
            'password' => Hash::make('librarian123'), // Encrypted automatically
            'role' => 'admin',
        ]);

        // 2. Create a Cataloguer
        User::create([
            'username' => 'cataloguer_user',
            'password' => Hash::make('cataloguer123'), 
            'role' => 'cataloguer',
        ]);

        // 3. Create a System Member
        User::create([
            'username' => 'member_user',
            'password' => Hash::make('member123'), 
            'role' => 'member',
        ]);
    }
}