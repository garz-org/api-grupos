<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;

class RolSeeder extends Seeder
{
    public function run()
    {
        Rol::factory(1)->create([
            "rol" => "Creador",
        ]);

        Rol::factory(1)->create([
            "rol" => "Adminstrador",
        ]);

        Rol::factory(1)->create([
            "rol" => "Integrante",
        ]);

        Rol::factory(1)->create([
            "id" => 5001,
            "rol" => "Test1",
        ]);

        Rol::factory(1)->create([
            "id" => 5002,
            "rol" => "Test2",
        ]);
    }
}
