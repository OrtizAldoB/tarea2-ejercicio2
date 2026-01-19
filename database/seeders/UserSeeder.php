<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@ejemplo.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Moderador',
            'email' => 'moderator@ejemplo.com',
            'password' => bcrypt('password123'),
            'role' => 'moderator',
        ]);

        User::create([
            'name' => 'Usuario Regular',
            'email' => 'user@ejemplo.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
        ]);

        User::factory(17)->create();
    }
}
