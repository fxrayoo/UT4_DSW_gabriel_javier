<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incidencia;

class IncidenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Incidencia::create(['ruta_id' => 1, 'descripcion' => 'ascensor averiado en estacio´n central', 'estado' => 'activa', 'fecha' => '2026-12-01']);
        Incidencia::create(['ruta_id' => 1, 'descripcion' => 'retrasos por obras', 'estado' => 'resuelta', 'fecha' => '2026-11-20']);
        Incidencia::create(['ruta_id' => 2, 'descripcion' => 'rampa de acceso rota en Plaza Mayor', 'estado' => 'activa', 'fecha' => '2026-12-03']);
        Incidencia::create(['ruta_id' => 3, 'descripcion' => 'desvío por corte de calle', 'estado' => 'resuelta', 'fecha' => '2026-11-15']);
        Incidencia::create(['ruta_id' => 4, 'descripcion' => 'paso de peatones sin señalizar', 'estado' => 'activa', 'fecha' => '2026-12-04']);
        Incidencia::create(['ruta_id' => 5, 'descripcion' => 'marquesina dañada', 'estado' => 'resuelta', 'fecha' => '2026-11-28']);
    }
}
