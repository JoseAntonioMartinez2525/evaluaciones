<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            ['name' => 'Admin 1', 'email' => 'admin1@ejemplo.com', 'role' => 'administrador'],
            ['name' => 'Admin 2', 'email' => 'admin2@ejemplo.com', 'role' => 'administrador'],
            ['name' => 'Evaluador 1', 'email' => 'eval1@ejemplo.com', 'role' => 'evaluador'],
            ['name' => 'Evaluador 2', 'email' => 'eval2@ejemplo.com', 'role' => 'evaluador'],
            ['name' => 'Evaluado 1', 'email' => 'evaluado1@ejemplo.com', 'role' => 'evaluado'],
            ['name' => 'Evaluado 2', 'email' => 'evaluado2@ejemplo.com', 'role' => 'evaluado'],
        ]);
    }
}
