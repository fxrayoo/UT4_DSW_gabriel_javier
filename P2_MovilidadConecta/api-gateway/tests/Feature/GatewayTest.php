<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GatewayTest extends TestCase
{
    public function test_p01_p02_reenvia_get_con_filtros_al_backend_correcto()
    {
        Http::fake(['127.0.0.1:8002/*' => Http::response([['id' => 1, 'zona' => 'Norte']], 200)]);

        $respuesta = $this->getJson('/api/rutas?zona=Norte');

        $respuesta->assertStatus(200)->assertJsonPath('0.zona', 'Norte');
        $respuesta->assertHeader('X-Correlation-ID');

        Http::assertSent(fn ($p) => str_contains($p->url(), '127.0.0.1:8002/api/rutas') && str_contains($p->url(), 'zona=Norte'));
    }

    public function test_p03_p04_post_y_patch_conservan_cuerpo_y_estado()
    {
        Http::fake([
            '127.0.0.1:8004/api/incidencias/9' => Http::response(['mensaje' => 'no existe'], 404),
            '127.0.0.1:8004/api/incidencias' => Http::response(['id' => 7], 201),
        ]);

        $this->postJson('/api/incidencias', ['ruta_id' => 1, 'descripcion' => 'Obras'])
            ->assertStatus(201)->assertJsonPath('id', 7);

        Http::assertSent(fn ($p) => $p->method() === 'POST' && $p['descripcion'] === 'Obras');

        $this->patchJson('/api/incidencias/9', ['estado' => 'resuelta'])->assertStatus(404);
    }

    public function test_p05_ruta_desconocida_y_metodo_no_permitido_no_llaman_al_backend()
    {
        Http::fake();

        $this->getJson('/api/usuarios')->assertStatus(404);
        $this->postJson('/api/rutas', ['nombre' => 'x'])->assertStatus(405);
        $this->deleteJson('/api/incidencias/1')->assertStatus(405);

        Http::assertNothingSent();
    }

    public function test_p06_destino_arbitrario_se_rechaza()
    {
        Http::fake();

        $this->getJson('/api/http://evil.com/datos')->assertStatus(404);
        $this->getJson('/api/rutas/1/../../etc')->assertStatus(404);

        Http::assertNothingSent();
    }

    public function test_p08_backend_caido_da_503()
    {
        Http::fake(['127.0.0.1:8003/*' => Http::failedConnection()]);

        $this->getJson('/api/paradas')->assertStatus(503);
    }

    public function test_p09_timeout_da_504()
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });
        $this->getJson('/api/paradas')->assertStatus(504);
    }

    public function test_p09_json_inesperado_da_502()
    {
        Http::fake(['127.0.0.1:8002/*' => Http::response('<html>caos</html>', 200)]);

        $this->getJson('/api/rutas')->assertStatus(502);
    }

    public function test_p11_supera_el_limite_y_da_429()
    {
        config(['gateway.limite' => 2]);
        Http::fake(['127.0.0.1:8002/*' => Http::response([], 200)]);

        $this->getJson('/api/rutas')->assertStatus(200);
        $this->getJson('/api/rutas')->assertStatus(200);
        $this->getJson('/api/rutas')->assertStatus(429);
    }

    public function test_p12_conserva_el_identificador_de_correlacion()
    {
        Http::fake(['127.0.0.1:8002/*' => Http::response([], 200)]);
        $id = '3f1c2b7e-8d4a-4c55-9a43-0a6b5f1d2e10';

        $this->getJson('/api/rutas', ['X-Correlation-ID' => $id])->assertHeader('X-Correlation-ID', $id);

        Http::assertSent(fn ($p) => $p->hasHeader('X-Correlation-ID', $id));
    }

    public function test_estado_de_servicios_detecta_un_backend_caido()
    {
        Http::fake([
            '127.0.0.1:8002/*' => Http::response([], 200),
            '127.0.0.1:8003/*' => Http::failedConnection(),
            '127.0.0.1:8004/*' => Http::response([], 200),
        ]);

        $this->getJson('/api/servicios/estado')
            ->assertStatus(503)
            ->assertJsonPath('servicios.paradas.estado', 'caido')
            ->assertJsonPath('servicios.rutas.estado', 'ok');

        $this->getJson('/api/health')->assertStatus(200)->assertJsonPath('estado', 'ok');
    }
}
