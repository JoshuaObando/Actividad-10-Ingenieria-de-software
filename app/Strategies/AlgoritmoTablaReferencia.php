<?php

namespace App\Strategies;

class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion
{
    private array $tabla = [
        'brahman' => 450.0,
        'nelore'  => 420.0,
        'angus'   => 500.0,
    ];

    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        $raza  = strtolower($datosEntrada['raza'] ?? 'brahman');
        $peso  = $this->tabla[$raza] ?? 430.0;

        return new ResultadoEstimacion(
            pesoKg:               $peso,
            confianzaPorcentaje:  60.0,
            metodoUsado:          'Tabla de Referencia',
        );
    }
}