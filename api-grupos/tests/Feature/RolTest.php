<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RolTest extends TestCase
{
    public function test_ListarRoles()
    {
        $response = $this->get('/api/roles');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'rol',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarUnRol()
    {
        $response = $this->get('/api/roles/5000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'rol' => [
                'id',
                'rol',
                'created_at',
                'updated_at',
                'deleted_at'
            ],
            'status'
        ]);
    }

    public function test_BuscarUnRolQueNoExiste()
    {
        $response = $this->get('/api/roles/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }

    public function test_CrearUnRol()
    {
        $parametros = [
            "rol" => "Test3"
        ];

        $response = $this->post('/api/roles/', $parametros);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje' => [
                'id',
                'rol',
                'created_at',
                'updated_at'
            ],
            'status'
        ]);


        $this->assertDatabaseHas('roles', [
            "rol" => "Test3"
        ]);
    }

    public function test_EliminarUnRol()
    {
        $response = $this->delete('/api/roles/5001');
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
        $this->assertDatabaseMissing('roles', [
            "id" => "5001",
            "deleted_at" => null,
        ]);
    }

    public function test_EliminarUnRolQueNoExiste()
    {
        $response = $this->delete('/api/roles/999999');
        $response->assertStatus(404);
        $response->assertJsonStructure([
            'mensaje',
            'status'
        ]);
    }
}
