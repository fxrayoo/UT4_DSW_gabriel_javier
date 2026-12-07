<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers;
use App\Services\BibliotecaService;
use Dba\Connection;
use Illuminate\Http\Client\ConnectionException;

class AuthController extends Controller
{
    public function login(Request $request) {
        $biblioteca  = new BibliotecaService();

        try {
            $respuesta = $biblioteca->login($request->email, $request->password);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'No está disponible la biblioteca'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status()); 
    }

    public function logout(Request $request) {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['mensaje' => 'Falta el token'], 401);
        }

        $biblioteca = new BibliotecaService();

        try {
            $respuesta = $biblioteca->logout($token);
        } catch (ConnectionException $e) {
            return response()->json(['mensaje' => 'No está disponible la biblioteca'], 503);
        }

        return response()->json($respuesta->json(), $respuesta->status());
    }
}
