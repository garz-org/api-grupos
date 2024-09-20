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
                'id',
                'persona_id',
                'grupo_id',
                'rol_id',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarPersonaGrupos()
    {
        $response = $this->get('/api/personaGrupos/5001');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'persona grupo' => [
                'id',
                'persona_id',
                'grupo_id',
                'rol_id',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }


    public function test_BuscarGruposDePersona()
    {
        $response = $this->get('/api/personaGrupos/personas/1');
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
        $response = $this->get('/api/personaGrupos/grupos/5001');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'personaGrupo' => [
                '*' => [
                    'id',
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
            "id" => 5003,
            "persona_id" => 3,
            "grupo_id" => 5002,
            "rol_id" => 5002,
        ];

        $response = $this->post('/api/personaGrupos/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'persona_id',
                'grupo_id',
                'rol_id',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);

        $this->assertDatabaseHas('persona_grupos', [
            "persona_id" => 3,
            "grupo_id" => 5002,
            "rol_id" => 5002,
        ]);
    }

    public function test_EliminarUnaPersonaGrupo()
    {
        $response = $this->delete('/api/personaGrupos/5002');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);

        $this->assertDatabaseMissing('persona_grupos', [
            "id" => "5002",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnaPersonaGrupoQueNoExiste()
    {
        $response = $this->delete('/api/personaGrupos/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}