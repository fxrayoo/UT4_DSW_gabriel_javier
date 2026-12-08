<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MovilidadTest extends TestCase
{
    private function fakeBase($extra = [])
    {
        Http::fake($extra + [
            '127.0.0.1:8001/api/rutas/1' => Http::response(['id' => 1, 'nombre' => 'L1', 'zona' => 'Norte'], 200),
            '127.0.0.1:8001/api/rutas*' => Http::response([['id' => 1, 'nombre' => 'L1', 'zona' => 'Norte']], 200),
            '127.0.0.1:8001/api/paradas*' => Http::response([['id' => 10, 'nombre' => 'Plaza']], 200),
            '127.0.0.1:8001/api/incidencias*' => Http::response([['id' => 5, 'ruta_id' => 1, 'estado' => 'activa']], 200),
        ]);
    }

    public function test_p07_zona_relaciona_incidencias_por_ruta()
    {
        $this->fakeBase();

        $respuesta = $this->getJson('/api/movilidad?zona=Norte');

        $respuesta->assertStatus(200);
        $respuesta->assertJsonPath('rutas.0.incidencias.0.id', 5);
        $respuesta->assertJsonPath('resumen.paradas', 1);
    }

    public function test_p07_detalle_de_ruta_con_tres_fuentes()
    {
        $this->fakeBase();

        $respuesta = $this->getJson('/api/rutas/1/detalle');

        $respuesta->assertStatus(200)->assertJsonPath('ruta.nombre', 'L1');
        $respuesta->assertJsonPath('estado_fuentes.incidencias', 'ok');
        $respuesta->assertJsonPath('modo', 'secuencial');
    }

    public function test_detalle_concurrente_con_pool_da_lo_mismo()
    {
        $this->fakeBase();

        $this->getJson('/api/rutas/1/detalle?modo=pool')
            ->assertStatus(200)
            ->assertJsonPath('modo', 'pool')
            ->assertJsonPath('resumen.paradas', 1);
    }

    public function test_ruta_inexistente_da_404()
    {
        $this->fakeBase(['127.0.0.1:8001/api/rutas/99' => Http::response(['mensaje' => 'no existe'], 404)]);

        $this->getJson('/api/rutas/99/detalle')->assertStatus(404);
    }

    public function test_p08_fuente_secundaria_caida_da_resultado_parcial()
    {
        $this->fakeBase(['127.0.0.1:8001/api/incidencias*' => Http::failedConnection()]);

        $respuesta = $this->getJson('/api/rutas/1/detalle');

        $respuesta->assertStatus(200);
        $respuesta->assertJsonPath('estado_fuentes.incidencias', 'no disponible');
        $respuesta->assertJsonPath('incidencias', []);
    }

    public function test_p10_gateway_detenida_da_503_sin_acceso_directo()
    {
        Http::fake(['*' => Http::failedConnection()]);

        $this->getJson('/api/movilidad')->assertStatus(503);

        // Solo se intentó hablar con la Gateway (8001)
        Http::assertSent(fn ($p) => str_contains($p->url(), '127.0.0.1:8001'));
        Http::assertNotSent(fn ($p) => preg_match('/:800[234]/', $p->url()) === 1);
    }

    public function test_timeout_de_la_gateway_da_504()
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });

        $this->getJson('/api/incidencias-activas')->assertStatus(504);
    }

    public function test_crear_incidencia_comprueba_la_ruta_y_delega()
    {
        $this->fakeBase(['127.0.0.1:8001/api/incidencias' => Http::response(['id' => 8], 201)]);

        $this->postJson('/api/incidencias', ['ruta_id' => 1, 'descripcion' => 'Obras'])
            ->assertStatus(201)->assertJsonPath('id', 8);
    }

    public function test_crear_incidencia_en_ruta_inexistente_da_422_y_no_crea_nada()
    {
        Http::fake(['127.0.0.1:8001/api/rutas/99' => Http::response([], 404)]);

        $this->postJson('/api/incidencias', ['ruta_id' => 99, 'descripcion' => 'Obras'])->assertStatus(422);

        Http::assertNotSent(fn ($p) => $p->method() === 'POST');
    }

    public function test_p12_se_envia_el_mismo_identificador_de_correlacion()
    {
        $this->fakeBase();

        $this->getJson('/api/rutas/1/detalle')->assertStatus(200);

        $ids = [];
        Http::assertSent(function ($p) use (&$ids) {
            $ids[] = $p->header('X-Correlation-ID')[0] ?? null;
            return true;
        });

        $this->assertCount(1, array_unique($ids));
        $this->assertNotNull($ids[0]);
    }
}
