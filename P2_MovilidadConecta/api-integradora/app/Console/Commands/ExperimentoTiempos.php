<?php

namespace App\Console\Commands;

use App\Services\GatewayService;
use Illuminate\Console\Command;

class ExperimentoTiempos extends Command
{
    protected $signature = 'experimento:tiempos {id=1} {--repeticiones=5}';

    protected $description = 'Compara el detalle de ruta secuencial y con Http::pool()';

    public function handle()
    {
        $id = $this->argument('id');
        $n = (int) $this->option('repeticiones');
        $tiempos = ['secuencial' => [], 'pool' => []];

        // Se alternan los modos para que las condiciones sean parecidas
        for ($i = 0; $i < $n; $i++) {
            $inicio = microtime(true);
            $fuentes = (new GatewayService())->detalleSecuencial($id);
            $tiempos['secuencial'][] = round((microtime(true) - $inicio) * 1000, 1);
            if (!$this->todoOk($fuentes)) {
                return self::FAILURE;
            }

            $inicio = microtime(true);
            $fuentes = (new GatewayService())->detalleConcurrente($id);
            $tiempos['pool'][] = round((microtime(true) - $inicio) * 1000, 1);
            if (!$this->todoOk($fuentes)) {
                return self::FAILURE;
            }
        }

        $filas = [];
        foreach ($tiempos as $modo => $lista) {
            $ordenada = $lista;
            sort($ordenada);
            $mediana = $n % 2 ? $ordenada[intdiv($n, 2)] : ($ordenada[$n / 2 - 1] + $ordenada[$n / 2]) / 2;
            $filas[] = [$modo, implode(' | ', $lista), $mediana];
        }

        $this->table(['Modo', 'Tiempos (ms)', 'Mediana (ms)'], $filas);
    }

    // Si alguna fuente falla los tiempos no valen: se aborta
    private function todoOk($fuentes)
    {
        foreach ($fuentes as $fuente) {
            if ($fuente instanceof \Throwable || !$fuente->successful()) {
                $this->error('Una fuente ha fallado: arranca Gateway y backends y repite el experimento');
                return false;
            }
        }

        return true;
    }
}
