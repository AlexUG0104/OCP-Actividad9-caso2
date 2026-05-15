<?php

namespace App\Services\Reportes;

use App\Contracts\ReporteGeneratorInterface;
use App\Models\Animal;

class ReporteCondicionCorporal implements ReporteGeneratorInterface
{
    public function tipo(): string
    {
        return 'condicion_corporal';
    }

    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->get()
            ->map(fn($a) => [
                'animal' => $a->nombre,
                'icc' => $a->calcularIndiceCondicionCorporal(),
            ])
            ->toArray();
    }
}