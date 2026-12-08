<?php

namespace Tests\Feature;

use App\Models\Inscripcion;
use App\Models\Oportunidad;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoluntariadoTest extends TestCase
{
    use RefreshDatabase;

    private function usuario($rol = 'usuario')
    {
        return User::create([
            'name' => 'Prueba ' . $rol,
            'email' => $rol . rand(1, 99999) . '@test.com',
            'password' => 'secreto123',
            'rol' => $rol,
        ]);
    }

    private function oportunidad($plazas = 3)
    {
        return Oportunidad::create([
            'titulo' => 'Prueba', 'descripcion' => 'Prueba', 'fecha' => '2026-12-20',
            'lugar' => 'Aula', 'plazas_disponibles' => $plazas, 'estado' => 'abierta',
        ]);
    }

    // Token con claims a medida para probar los casos negativos
    private function token($usuario, $cambios = [], $clave = null)
    {
        $claims = array_merge([
            'iss' => config('jwt.emisor'),
            'aud' => config('jwt.audiencia'),
            'sub' => (string) $usuario->id,
            'iat' => time(),
            'exp' => time() + 600,
        ], $cambios);

        return JWT::encode($claims, $clave ?? config('jwt.clave'), 'HS256');
    }

    private function cabecera($token)
    {
        return ['Authorization' => 'Bearer ' . $token];
    }

    public function test_p02_login_valido_devuelve_jwt_y_invalido_401()
    {
        $usuario = $this->usuario();

        $ok = $this->postJson('/api/auth/login', ['email' => $usuario->email, 'password' => 'secreto123']);
        $ok->assertStatus(200)->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
        $this->assertEquals('Bearer', $ok->json('token_type'));

        $this->postJson('/api/auth/login', ['email' => $usuario->email, 'password' => 'mal'])->assertStatus(401);
    }

    public function test_p03_acceso_con_token_valido_y_sin_token()
    {
        $usuario = $this->usuario();

        $this->getJson('/api/me', $this->cabecera($this->token($usuario)))
            ->assertStatus(200)->assertJson(['email' => $usuario->email]);

        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_p04_firma_alterada_da_401()
    {
        $usuario = $this->usuario();
        $falso = $this->token($usuario, [], 'otra-clave-distinta-0123456789abcdef');

        $this->getJson('/api/me', $this->cabecera($falso))->assertStatus(401);
    }

    public function test_p05_token_caducado_da_401()
    {
        $usuario = $this->usuario();
        $caducado = $this->token($usuario, ['iat' => time() - 7200, 'exp' => time() - 3600]);

        $this->getJson('/api/me', $this->cabecera($caducado))->assertStatus(401);
    }

    public function test_p06_emisor_o_audiencia_incorrectos_dan_401()
    {
        $usuario = $this->usuario();

        $this->getJson('/api/me', $this->cabecera($this->token($usuario, ['iss' => 'otro'])))->assertStatus(401);
        $this->getJson('/api/me', $this->cabecera($this->token($usuario, ['aud' => 'otra-app'])))->assertStatus(401);
    }

    public function test_p07_inscripcion_valida_resta_una_plaza()
    {
        $usuario = $this->usuario();
        $oportunidad = $this->oportunidad(3);

        $this->postJson('/api/inscripciones', ['oportunidad_id' => $oportunidad->id], $this->cabecera($this->token($usuario)))
            ->assertStatus(201);

        $this->assertEquals(2, $oportunidad->fresh()->plazas_disponibles);
    }

    public function test_p08_duplicada_y_sin_plazas_dan_409()
    {
        $usuario = $this->usuario();
        $cab = $this->cabecera($this->token($usuario));
        $oportunidad = $this->oportunidad(3);
        $llena = $this->oportunidad(0);

        $this->postJson('/api/inscripciones', ['oportunidad_id' => $oportunidad->id], $cab)->assertStatus(201);
        $this->postJson('/api/inscripciones', ['oportunidad_id' => $oportunidad->id], $cab)->assertStatus(409);
        $this->postJson('/api/inscripciones', ['oportunidad_id' => $llena->id], $cab)->assertStatus(409);

        $this->assertEquals(2, $oportunidad->fresh()->plazas_disponibles);
    }

    public function test_p09_no_se_cancela_inscripcion_ajena_ni_se_duplican_plazas()
    {
        $ana = $this->usuario();
        $luis = $this->usuario();
        $oportunidad = $this->oportunidad(3);

        $this->postJson('/api/inscripciones', ['oportunidad_id' => $oportunidad->id], $this->cabecera($this->token($ana)));
        $inscripcion = Inscripcion::first();

        // Luis no puede tocar la de Ana
        $this->patchJson('/api/inscripciones/' . $inscripcion->id . '/cancelar', [], $this->cabecera($this->token($luis)))
            ->assertStatus(404);

        // Ana cancela dos veces: la plaza vuelve una sola vez
        $cab = $this->cabecera($this->token($ana));
        $this->patchJson('/api/inscripciones/' . $inscripcion->id . '/cancelar', [], $cab)->assertStatus(200);
        $this->patchJson('/api/inscripciones/' . $inscripcion->id . '/cancelar', [], $cab)->assertStatus(409);

        $this->assertEquals(3, $oportunidad->fresh()->plazas_disponibles);
    }

    public function test_p10_p11_usuario_no_crea_oportunidad_y_gestor_si()
    {
        $datos = [
            'titulo' => 'Nueva', 'descripcion' => 'Algo', 'fecha' => '2026-12-30',
            'lugar' => 'Plaza', 'plazas_disponibles' => 5,
        ];

        $usuario = $this->usuario('usuario');
        $gestor = $this->usuario('gestor');

        // Aunque mande rol=gestor en el cuerpo, manda el rol del usuario
        $this->postJson('/api/oportunidades', $datos + ['rol' => 'gestor'], $this->cabecera($this->token($usuario)))
            ->assertStatus(403);

        $this->postJson('/api/oportunidades', $datos, $this->cabecera($this->token($gestor)))
            ->assertStatus(201);

        $this->getJson('/api/oportunidades')->assertStatus(200)->assertJsonFragment(['titulo' => 'Nueva']);
    }

    public function test_p12_datos_invalidos_dan_422()
    {
        $gestor = $this->usuario('gestor');

        $this->postJson('/api/oportunidades', ['titulo' => ''], $this->cabecera($this->token($gestor)))
            ->assertStatus(422);
    }

    public function test_p01_consulta_publica_con_filtros()
    {
        $this->oportunidad(3);

        $this->getJson('/api/oportunidades?estado=abierta&fecha=2026-12-20')
            ->assertStatus(200)->assertJsonCount(1);
        $this->getJson('/api/oportunidades?estado=cerrada')->assertStatus(200)->assertJsonCount(0);
    }
}
