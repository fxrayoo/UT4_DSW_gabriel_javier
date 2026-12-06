<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Libro;
use App\Models\Reserva;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Ana Pérez', 'email' => 'ana@example.test', 'password' => Hash::make('password')]);
        User::create(['name' => 'Luis Martín', 'email' => 'luis@example.test', 'password' => Hash::make('password')]);
        User::create(['name' => 'Javier Moreno', 'email' => 'javier@example.test', 'password' => Hash::make('password')]);

        Libro::create(['titulo' => 'El Alquimista', 'autor' => 'Paulo Coelho', 'categoria' => 'novela', 'ejemplares_disponibles' => 3]);
        Libro::create(['titulo' => 'De rodillas', 'autor' => 'AUTOR', 'categoria' => 'novela', 'ejemplares_disponibles' => 2]);
        Libro::create(['titulo' => 'Hábitos atómicos', 'autor' => 'James Clear', 'categoria' => 'autoayuda', 'ejemplares_disponibles' => 4]);
        Libro::create(['titulo' => 'Cosmos', 'autor' => 'Carl Sagan', 'categoria' => 'ciencia', 'ejemplares_disponibles' => 0]);
        Libro::create(['titulo' => 'El mundo de Sofía', 'autor' => 'Jostein Gaarder', 'categoria' => 'filosofia', 'ejemplares_disponibles' => 2]);
        Libro::create(['titulo' => 'El mapa de los anhelos', 'autor' => 'Alice Kellen', 'categoria' => 'novela', 'ejemplares_disponibles' => 5]);
        Libro::create(['titulo' => 'A oscuras', 'autor' => 'AUTOR', 'categoria' => 'novela', 'ejemplares_disponibles' => 6]);
        Libro::create(['titulo' => 'Un corazón por Navidad', 'autor' => 'AUTOR', 'categoria' => 'novela', 'ejemplares_disponibles' => 1]);
        
        Reserva::create(['usuario_id' => 1, 'libro_id' => 1, 'fecha' => '2026-12-01', 'estado' => 'activa']);
        Reserva::create(['usuario_id' => 2, 'libro_id' => 3, 'fecha' => '2026-12-02', 'estado' => 'activa']);
        Reserva::create(['usuario_id' => 3, 'libro_id' => 6, 'fecha' => '2026-12-03', 'estado' => 'activa']);
        Reserva::create(['usuario_id' => 1, 'libro_id' => 7, 'fecha' => '2026-11-25', 'estado' => 'cancelada']);
    }
}