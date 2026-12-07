<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BibliotecaTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_login_correcto(): void
    {
        $this->seed();

        $respuesta = $this->postJson('/api/login', ['email' => 'ana@example.test', 'password' => 'password']);

        $respuesta->assertStatus(200);
        $respuesta->assertJsonStructure(['access_token', 'token_type']);
    }

    public function test_login_incorrecto(): void {
        $this->seed();

        $respuesta = $this->postJson('/api/login', ['email' => 'ana@example.test', 'password' => 'mal']);
        
        $respuesta->assertStatus(401);
    }

    public function test_reservar_libro_resta_un_libro(): void {
        $this->seed();

        $token = $this->postJson('/api/login', ['email' => 'ana@example.test', 'password' => 'password'])->json('access_token');

        $respuesta = $this->postJson('/api/reservas', ['libro_id' => 2], ['Authorization' => 'Bearer ' . $token]);

        $respuesta->assertStatus(201);
        $this->assertDatabaseHas('libros', ['id' => 2, 'ejemplares_disponibles' => 1]);
    }

    public function test_libro_agotado_da_409(): void {
        $this->seed();
        $token = $this->postJson('/api/login', ['email' => 'ana@example.test', 'password' => 'password'])->json('access_token');

        $respuesta = $this->postJson('/api/reservas', ['libro_id' => 4], ['Authorization' => 'Bearer ' . $token]);

        $respuesta->assertStatus(409);
        $this->assertDatabaseHas('libros', ['id' => 4, 'ejemplares_disponibles' => 0]);
    }
}
