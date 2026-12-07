<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BibliotecaService {
    public function login ($email, $password) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->post(config('services.biblioteca.url') . '/login', [
            'email' => $email,
            'password'=> $password,
        ]);
    }

    public function logout($token) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->withToken($token)->post(config('services.biblioteca.url') . '/logout');
    }

    public function libros($categoria) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->get(config('services.biblioteca.url') . '/libros', ['categoria' => $categoria]);
    }

    public function perfil($token) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->withToken($token)->get(config('services.biblioteca.url') . '/me');
    }

    public function reservas($token) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->withToken($token)->get(config('services.biblioteca.url') . '/reservas');
    }

    public function crearReserva($token, $libro_id) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->withToken($token)->post(config('services.biblioteca.url') . '/reservas', ['libro_id' => $libro_id]);
    }

    public function cancelarReserva($token, $id) {
        return Http::acceptJson()->timeout(config('services.biblioteca.timeout'))->withToken($token)->patch(config('services.biblioteca.url') . '/reservas/' . $id . '/cancelar');
    }
}