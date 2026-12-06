<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ParadaTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_filtrar_paradas_ruta(): void
    {
        $this->seed();

        $respuesta = $this->getJson('/api/paradas?ruta_id=3');

        $respuesta->assertStatus(200);
        $respuesta->assertJsonCount(2);
    }
}
