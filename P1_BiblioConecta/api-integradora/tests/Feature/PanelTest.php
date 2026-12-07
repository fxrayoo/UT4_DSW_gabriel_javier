<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;

class PanelTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_panel_con_agenda_caida_sale_parcial(): void
    {
        Http::fake([
            '127.0.0.1:8001/api/me' => Http::response(['id' => 1, 'name' => 'Ana'], 200),
            '127.0.0.1:8001/api/reservas' => Http::response([], 200),
            '127.0.0.1:8002/*' => Http::failedConnection(),
        ]);

        $respuesta = $this->getJson('/api/mi-panel', ['Authorization' => 'Bearer token-de-prueba']);

        $respuesta->assertStatus(200);
        $respuesta->assertJsonPath('estado_fuentes.agenda', 'no disponible');
        $respuesta->assertJsonPath('actividades', []);
    }

    public function test_panel_con_biblioteca_caida_da_503(): void {
        Http::fake([
            '127.0.0.1:8001/*' => Http::failedConnection(),
        ]);

        $respuesta = $this->getJson('/api/mi-panel', ['Authorization' => 'Bearer token-de-prueba']);

        $respuesta->assertStatus(503);
        $respuesta->assertJsonMissingPath('usuario');
    }
}