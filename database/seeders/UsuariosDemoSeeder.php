<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UsuariosDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['username' => 'admin'], [
            'name' => 'Administrador', 'email' => 'adminMiguel@gmail.com',
            'password' => 'qweasd123', 'role' => 'admin', 'activo' => true,
        ]);
        User::firstOrCreate(['username' => 'ruben'], [
            'name' => 'Rubén', 'email' => 'ruben@gmail.com',
            'password' => 'qweasd123', 'role' => 'empleado', 'activo' => true,
        ]);
    }
}
