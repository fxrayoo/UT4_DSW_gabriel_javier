<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AgendaService
{
    public function actividades($fecha)
    {
        return Http::acceptJson()->timeout(config('services.agenda.timeout'))->get(config('services.agenda.url') . '/actividades', ['fecha' => $fecha]);
    }

    public function actividad($id)
    {
        return Http::acceptJson()->timeout(config('services.agenda.timeout'))->get(config('services.agenda.url') . '/actividades/' . $id);
    }
}