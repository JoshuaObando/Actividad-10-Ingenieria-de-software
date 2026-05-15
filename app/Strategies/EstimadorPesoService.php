<?php

namespace App\Strategies;

class EstimadorPesoService
{
    public function __construct(
        private IAlgoritmoEstimacion $algoritmo
    ) {}

    public function estimar(array $datos): ResultadoEstimacion
    {
        // Sin ningún if-else
        return $this->algoritmo->ejecutar($datos);
    }

    // Permite cambiar estrategia en tiempo de ejecución 
    public function setAlgoritmo(IAlgoritmoEstimacion $algoritmo): void
    {
        $this->algoritmo = $algoritmo;
    }
}