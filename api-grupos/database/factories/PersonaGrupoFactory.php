<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Grupo;
use App\Models\Persona;
use App\Models\Rol;

class PersonaGrupoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'grupo_id' => Grupo::all()->random()->id,
            'persona_id' => $this->faker->numberBetween(1,10),
            'rol_id' => Rol::all()->random()->id,
        ];
    }
}
