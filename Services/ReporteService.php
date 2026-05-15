<?php

namespace App\Services;

use App\Contracts\ReporteGeneratorInterface;

class ReporteService
{
    private array $generadores = [];

    public function __construct(iterable $generadores)
    {
        foreach ($generadores as $generador) {
            if ($generador instanceof ReporteGeneratorInterface) {
                $this->generadores[$generador->tipo()] = $generador;
            }
        }
    }

    public function generar(string $tipo, int $ranchoId): array
    {
        if (!isset($this->generadores[$tipo])) {
            throw new \InvalidArgumentException("Tipo de reporte desconocido: {$tipo}");
        }

        return $this->generadores[$tipo]->generar($ranchoId);
    }
}