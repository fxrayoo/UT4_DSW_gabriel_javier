<?php

namespace Database\Seeders;

use App\Models\Ruta;
use Illuminate\Database\Seeder;

class RutaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ruta::create(['nombre' => 'Línea 1', 'origen' => 'Estación Central', 'destino' => 'Hospital Norte', 'zona' => 'norte', 'accesible' => true]);
        Ruta::create(['nombre' => 'Línea 2', 'origen' => 'Plaza Mayor', 'destino' => 'Universidad', 'zona' => 'norte', 'accesible' => false]);
        Ruta::create(['nombre' => 'Línea 3', 'origen' => 'Estación Central', 'destino' => 'Polígono Norte', 'zona' => 'norte', 'accesible' => true]);
        Ruta::create(['nombre' => 'Línea 4', 'origen' => 'Puerto', 'destino' => 'Playa Sur', 'zona' => 'sur', 'accesible' => true]);
        Ruta::create(['nombre' => 'Línea 5', 'origen' => 'Mercado', 'destino' => 'Aeropuerto', 'zona' => 'sur', 'accesible' => false]);
    }
}