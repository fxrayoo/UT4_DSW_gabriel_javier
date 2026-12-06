<?php

namespace Database\Seeders;

use App\Models\Parada;
use Illuminate\Database\Seeder;

class ParadaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Parada::create(['nombre' => 'Estación Central', 'zona' => 'norte', 'accesible' => true, 'rutas_asociadas' => [1, 3]]);
        Parada::create(['nombre' => 'Hospital Norte', 'zona' => 'norte', 'accesible' => true, 'rutas_asociadas' => [1]]);
        Parada::create(['nombre' => 'Plaza Mayor', 'zona' => 'norte', 'accesible' => false, 'rutas_asociadas' => [2]]);
        Parada::create(['nombre' => 'Universidad', 'zona' => 'norte', 'accesible' => true, 'rutas_asociadas' => [2]]);
        Parada::create(['nombre' => 'Polígono Norte', 'zona' => 'norte', 'accesible' => false, 'rutas_asociadas' => [3]]);
        Parada::create(['nombre' => 'Puerto', 'zona' => 'sur', 'accesible' => true, 'rutas_asociadas' => [4]]);
        Parada::create(['nombre' => 'Playa Sur', 'zona' => 'sur', 'accesible' => true, 'rutas_asociadas' => [4]]);
        Parada::create(['nombre' => 'Aeropuerto', 'zona' => 'sur', 'accesible' => false, 'rutas_asociadas' => [5]]);
    }
}