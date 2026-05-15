<?php

namespace App\Strategies;

class AlgoritmoYolov8 implements IAlgoritmoEstimacion
{
    public function ejecutar(array $datosEntrada): ResultadoEstimacion
    {
        //  llamada HTTP al servicio YOLOv8
        $conexionDisponible = $datosEntrada['conexion'] ?? true;

        if (!$conexionDisponible) {
            throw new \RuntimeException('Servicio YOLOv8 no disponible.');
        }

        // Simulación
        $pesoEstimado = $datosEntrada['peso_base'] * 1.05;

        return new ResultadoEstimacion(
            pesoKg:               round($pesoEstimado, 2),
            confianzaPorcentaje:  92.5,
            metodoUsado:          'YOLOv8',
        );
    }
}