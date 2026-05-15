<?php

namespace App\Strategies;

class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        // Fórmula simplificada
        $largo  = $datosEntrada['largo_cm']  ?? 150;
        $ancho  = $datosEntrada['ancho_cm']  ?? 80;
        $factor = 0.03;

        $pesoEstimado = $largo * $ancho * $factor;

        return new ResultadoEstimacion(
            pesoKg:               round($pesoEstimado, 2),
            confianzaPorcentaje:  78.0,
            metodoUsado:          'Regresión Lineal',
        );
    }
}