<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index(Request $request)
    {
        $libros = Libro::query();

        if ($request->has('categoria')) {
            $libros->where('categoria', $request->categoria);
        }

        return response()->json($libros->get());
    }
}
