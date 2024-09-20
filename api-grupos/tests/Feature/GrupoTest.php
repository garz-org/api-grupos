<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class GrupoTest extends TestCase
{
    public function test_ListarGrupos()
    {
        $response = $this->get('/api/grupos');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'nombre',
                'biografia',
                'foto',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarUnGrupo()
    {
        $response = $this->get('/api/grupos/5001');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'grupo' => [
                'id',
                'nombre',
                'biografia',
                'foto',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }

    public function test_BuscarUnGrupoQueNoExiste()
    {
        $response = $this->get('/api/grupos/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnGrupo()
    {
        $parametros = [
            "nombre" => "Amantes de la Pizza",
            "biografia" => "Para aquellas personas enamoradas del queso",
            "foto" => "0101"
        ];

        $response = $this->post('/api/grupos/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'nombre',
                'biografia',
                'foto',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);


        $this->assertDatabaseHas('grupos', [
            "nombre" => "Amantes de la Pizza",
            "biografia" => "Para aquellas personas enamoradas del queso",
            "foto" => "0101"
        ]);
    }

    public function test_EliminarUnGrupo()
    {
        $response = $this->delete('/api/grupos/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('grupos', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnGrupoQueNoExiste()
    {
        $response = $this->delete('/api/grupos/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
