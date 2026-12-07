<?php

namespace Database\Seeders;

use App\Models\Actividad;
use Illuminate\Database\Seeder;

class ActividadSeeder extends Seeder
{
    public function run(): void
    {
        Actividad::create(['titulo' => 'Club de lectura', 'descripcion' => 'Charla sobre El Alquimista', 'fecha' => '2026-12-10', 'lugar' => 'Sala 1', 'plazas_disponibles' => 15]);
        Actividad::create(['titulo' => 'Cuentacuentos navideño', 'descripcion' => 'Cuentos para niños', 'fecha' => '2026-12-12', 'lugar' => 'Sala infantil', 'plazas_disponibles' => 20]);
        Actividad::create(['titulo' => 'Taller de escritura', 'descripcion' => 'Iniciación a la escritura creativa', 'fecha' => '2026-12-15', 'lugar' => 'Sala 2', 'plazas_disponibles' => 10]);
        Actividad::create(['titulo' => 'Presentación de libro', 'descripcion' => 'Autor local presenta su novela', 'fecha' => '2026-12-18', 'lugar' => 'Salón de actos', 'plazas_disponibles' => 50]);
        Actividad::create(['titulo' => 'Cine fórum', 'descripcion' => 'Película y debate', 'fecha' => '2027-01-08', 'lugar' => 'Salón de actos', 'plazas_disponibles' => 40]);
        Actividad::create(['titulo' => 'Taller de cómic', 'descripcion' => 'Dibuja tu propia historieta', 'fecha' => '2027-01-15', 'lugar' => 'Sala 2', 'plazas_disponibles' => 12]);
    }
}