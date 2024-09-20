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
        PersonaGrupo::factory(1)->create([
            "persona_id" => 2,
            "grupo_id" => 5001,
            "rol_id" => 5001,
        ]);

        PersonaGrupo::factory(1)->create([
            "persona_id" => 1,
            "grupo_id" => 5002,
            "rol_id" => 5002,
        ]);

        PersonaGrupo::factory(1)->create([
            "id" => 5001,
            "persona_id" => 1,
            "grupo_id" => 5001,
            "rol_id" => 5001,
        ]);
        
        PersonaGrupo::factory(1)->create([
            "id" => 5002,
            "persona_id" => 2,
            "grupo_id" => 5002,
            "rol_id" => 5002,
        ]);
    }
}
