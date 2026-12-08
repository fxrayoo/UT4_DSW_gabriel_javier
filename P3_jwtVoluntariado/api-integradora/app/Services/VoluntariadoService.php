<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class VoluntariadoService
{
    private function cliente($token = null)
    {
        $cliente = Http::acceptJson()->timeout(config('services.voluntariado.timeout'));

        // El token solo se reenvía, no se guarda
        if ($token) {
            $cliente = $cliente->withToken($token);
        }

        return $cliente;
    }

    private function url($ruta)
    {
        return config('services.voluntariado.url') . $ruta;
    }

    public function login($email, $password)
    {
        return $this->cliente()->post($this->url('/auth/login'), [
            'email' => $email,
            'password' => $password,
        ]);
    }

    public function oportunidades($filtros)
    {
        return $this->cliente()->get($this->url('/oportunidades'), $filtros);
    }

    public function oportunidad($id)
    {
        return $this->cliente()->get($this->url('/oportunidades/' . $id));
    }

    public function perfil($token)
    {
        return $this->cliente($token)->get($this->url('/me'));
    }

    public function inscripciones($token)
    {
        return $this->cliente($token)->get($this->url('/inscripciones'));
    }

    public function inscribir($token, $oportunidad_id)
    {
        return $this->cliente($token)->post($this->url('/inscripciones'), ['oportunidad_id' => $oportunidad_id]);
    }

    public function cancelar($token, $id)
    {
        return $this->cliente($token)->patch($this->url('/inscripciones/' . $id . '/cancelar'));
    }

    public function crearOportunidad($token, $datos)
    {
        return $this->cliente($token)->post($this->url('/oportunidades'), $datos);
    }
}
