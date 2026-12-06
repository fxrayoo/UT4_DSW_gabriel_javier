<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IncidenciaTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_crear_incidencia(): void
    {
        $respuesta = $this->postJson('/api/incidencias', [
            'ruta_id' =>2,
            'descripcion' => 'semaforo apagado',
            'estado' => 'activa',
            'fecha' => '2026-12-06',
        ]);

        $respuesta->assertStatus(201);
        $this->assertDatabaseHas('incidencias', ['descripcion' => 'semaforo apagado']);
    }

    public function test_crear_incidencia_sin_datos(): void {
        $respuesta = $this->postJson('/api/incidencias', []);
        $respuesta->assertStatus(422);
    }

    public function test_cambiar_estado_de_incidencia(): void {
        $this->seed();

        $respuesta = $this->patchJson('/api/incidencias/1', ['estado' => 'resuelta']);

        $respuesta->assertStatus(200);
        $this->assertDatabaseHas('incidencias', ['id' => 1, 'estado' => 'resuelta']);
    }
}
