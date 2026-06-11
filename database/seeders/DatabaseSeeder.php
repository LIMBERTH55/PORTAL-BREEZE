<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Administrador', 'email' => 'admin@uatf.edu.bo', 'role' => 'admin'],
            ['name' => 'Docente Demo', 'email' => 'docente@uatf.edu.bo', 'role' => 'docente'],
            ['name' => 'Estudiante Demo', 'email' => 'estudiante@uatf.edu.bo', 'role' => 'estudiante'],
        ] as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
