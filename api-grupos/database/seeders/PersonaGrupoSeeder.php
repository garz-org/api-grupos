<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PersonaGrupo;

class PersonaGrupoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PersonaGrupo::factory(10)->create();

        PersonaGrupo::factory(1)->create([
            "persona_id" => 5002,
            "grupo_id" => 5000,
            "rol_id" => 5000,
        ]);

        PersonaGrupo::factory(1)->create([
            "persona_id" => 5003,
            "grupo_id" => 5001,
            "rol_id" => 5001,
        ]);
    }
}
