<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PersonaGrupoTest extends TestCase
{
    public function test_ListarPersonaGrupos()
    {
        $response = $this->get('/api/personaGrupos');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'persona_id',
                'grupo_id',
                'rol_id',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }


    public function test_BuscarGruposDePersona()
    {
        $response = $this->get('/api/personaGrupos/personas/5002');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'personaGrupo' => [
                '*' => [
                    'persona_id',
                    'grupo_id',
                    'rol_id',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ]
        ]);
    }

    public function test_BuscarPersonasDeGrupo()
    {
        $response = $this->get('/api/personaGrupos/grupos/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'personaGrupo' => [
                '*' => [
                    'persona_id',
                    'grupo_id',
                    'rol_id',
                    'created_at',
                    'updated_at',
                    'deleted_at'
                ]
            ]
        ]);
    }

    public function test_BuscarPersonaGruposDeUnaPersonaQueNoExiste()
    {
        $response = $this->get('/api/personaGrupos/personas/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_BuscarPersonaGruposDeUnaGrupoQueNoExiste()
    {
        $response = $this->get('/api/personaGrupos/grupos/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnaPersonaGrupo()
    {
        $parametros = [
            "persona_id" => 5003,
            "grupo_id" => 10,
            "rol_id" => 1,
        ];

        $response = $this->post('/api/personaGrupos/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'persona_id',
                'grupo_id',
                'rol_id',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);

        $this->assertDatabaseHas('persona_grupos', [
            "persona_id" => 5003,
            "grupo_id" => 10,
            "rol_id" => 1,
        ]);
    }
}