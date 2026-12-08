<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IntegradoraTest extends TestCase
{
    public function test_voluntariado_caido_da_503_sin_datos()
    {
        Http::fake(['127.0.0.1:8001/*' => Http::failedConnection()]);

        $respuesta = $this->getJson('/api/mi-perfil', ['Authorization' => 'Bearer token-de-prueba']);

        $respuesta->assertStatus(503);
        $respuesta->assertJsonMissingPath('email');
    }

    public function test_timeout_da_504()
    {
        Http::fake(function () {
            throw new ConnectionException('cURL error 28: Operation timed out');
        });

        $this->getJson('/api/actividades')->assertStatus(504);
    }

    public function test_respuesta_invalida_da_502()
    {
        Http::fake(['127.0.0.1:8001/*' => Http::response('<html>error</html>', 500)]);

        $this->getJson('/api/actividades')->assertStatus(502);
    }

    public function test_reenvia_el_token_y_conserva_el_401()
    {
        Http::fake(['127.0.0.1:8001/api/me' => Http::response(['mensaje' => 'Token no válido'], 401)]);

        $this->getJson('/api/mi-perfil', ['Authorization' => 'Bearer manipulado'])->assertStatus(401);

        Http::assertSent(fn ($peticion) => $peticion->hasHeader('Authorization', 'Bearer manipulado'));
    }

    public function test_sin_token_no_llama_al_servicio()
    {
        Http::fake();

        $this->postJson('/api/inscripciones', ['oportunidad_id' => 1])->assertStatus(401);

        Http::assertNothingSent();
    }

    public function test_filtros_publicos_se_reenvian()
    {
        Http::fake(['127.0.0.1:8001/api/oportunidades*' => Http::response([['id' => 1]], 200)]);

        $this->getJson('/api/actividades?estado=abierta')->assertStatus(200)->assertJsonCount(1);

        Http::assertSent(fn ($peticion) => str_contains($peticion->url(), 'estado=abierta'));
    }
}
