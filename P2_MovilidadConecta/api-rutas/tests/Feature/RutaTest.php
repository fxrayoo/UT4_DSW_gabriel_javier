<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RutaTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_filtrar_rutas_por_zona(): void
    {
        $this->seed();

        $respuesta = $this->getJson('/api/rutas?zona=sur');

        $respuesta->assertStatus(200);
        $respuesta->assertJsonCount(2);
    }

    public function test_ruta_no_existe(): void {
        $respuesta = $this->getJson('/api/rutas/99');

        $respuesta->assertStatus(404);
    }
}