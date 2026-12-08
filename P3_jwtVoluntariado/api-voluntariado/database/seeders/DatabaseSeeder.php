<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Oportunidad;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Contraseña de todos: secreto123
        $ana = User::create(['name' => 'Ana Pérez', 'email' => 'ana@voluntariado.test', 'password' => 'secreto123', 'rol' => 'usuario']);
        $luis = User::create(['name' => 'Luis Gómez', 'email' => 'luis@voluntariado.test', 'password' => 'secreto123', 'rol' => 'usuario']);
        $marta = User::create(['name' => 'Marta Gestora', 'email' => 'marta@voluntariado.test', 'password' => 'secreto123', 'rol' => 'gestor']);

        $o1 = Oportunidad::create(['titulo' => 'Limpieza de playa', 'descripcion' => 'Recogida de residuos en Las Canteras', 'fecha' => '2026-12-12', 'lugar' => 'Las Canteras', 'plazas_disponibles' => 9, 'estado' => 'abierta']);
        $o2 = Oportunidad::create(['titulo' => 'Reparto de alimentos', 'descripcion' => 'Ayuda en el banco de alimentos', 'fecha' => '2026-12-15', 'lugar' => 'Schamann', 'plazas_disponibles' => 4, 'estado' => 'abierta']);
        $o3 = Oportunidad::create(['titulo' => 'Acompañamiento a mayores', 'descripcion' => 'Visitas a una residencia', 'fecha' => '2026-12-18', 'lugar' => 'Telde', 'plazas_disponibles' => 5, 'estado' => 'abierta']);
        $o4 = Oportunidad::create(['titulo' => 'Taller de informática', 'descripcion' => 'Clases básicas para personas mayores', 'fecha' => '2027-01-10', 'lugar' => 'Agüimes', 'plazas_disponibles' => 6, 'estado' => 'abierta']);
        Oportunidad::create(['titulo' => 'Reforestación', 'descripcion' => 'Plantación de árboles en Tamadaba', 'fecha' => '2027-01-20', 'lugar' => 'Tamadaba', 'plazas_disponibles' => 0, 'estado' => 'completa']);
        Oportunidad::create(['titulo' => 'Recogida de juguetes', 'descripcion' => 'Campaña de Reyes', 'fecha' => '2026-11-30', 'lugar' => 'Las Palmas', 'plazas_disponibles' => 8, 'estado' => 'cerrada']);

        // 4 inscripciones de usuarios distintos (las plazas ya están restadas arriba)
        Inscripcion::create(['usuario_id' => $ana->id, 'oportunidad_id' => $o1->id, 'fecha' => '2026-12-01', 'estado' => 'activa']);
        Inscripcion::create(['usuario_id' => $luis->id, 'oportunidad_id' => $o1->id, 'fecha' => '2026-12-02', 'estado' => 'activa']);
        Inscripcion::create(['usuario_id' => $luis->id, 'oportunidad_id' => $o2->id, 'fecha' => '2026-12-03', 'estado' => 'activa']);
        Inscripcion::create(['usuario_id' => $marta->id, 'oportunidad_id' => $o3->id, 'fecha' => '2026-12-03', 'estado' => 'activa']);
    }
}
