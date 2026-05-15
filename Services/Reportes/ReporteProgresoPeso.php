<?php

namespace App\Services\Reportes;

use App\Contracts\ReporteGeneratorInterface;
use App\Models\Animal;

class ReporteProgresoPeso implements ReporteGeneratorInterface
{
    public function tipo(): string
    {
        return 'progreso_peso';
    }

    public function generar(int $ranchoId): array
    {
        return Animal::where('rancho_id', $ranchoId)
            ->with('registrosPeso')
            ->get()
            ->map(fn($a) => [
                'animal' => $a->nombre,
                'arete' => $a->numero_arete,
                'gdp_kg' => $a->calcularGananciaDiariaPromedio(),
            ])
            ->toArray();
    }
}