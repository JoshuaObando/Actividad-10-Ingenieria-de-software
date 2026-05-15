<?php

use Illuminate\Support\Facades\Route;
use App\Repositories\IAnimalRepository;
use App\Models\Animal;
use App\Observers\RegistroPesoSubject;
use App\Observers\NotificadorPropietario;
use App\Observers\RecalculadorICC;
use App\Observers\WebhookSenasa;
use App\Observers\AlertaSMS;
use App\Models\RegistroPeso;
use App\Strategies\EstimadorPesoService;
use App\Strategies\AlgoritmoYolov8;
use App\Strategies\AlgoritmoRegresionLineal;
use App\Strategies\AlgoritmoTablaReferencia;

Route::get('/', function () {
    return view('welcome');
});

// Patrón 2 - Repository
Route::get('/test-repo/crear', function () {
    try {
        $repo = app(IAnimalRepository::class);

        $animal = new Animal();
        $animal->arete     = 'CR-001';
        $animal->raza      = 'Brahman';
        $animal->rancho_id = 1;
        $repo->save($animal);

        return response()->json(['mensaje' => 'Animal guardado', 'arete' => 'CR-001']);

    } catch (\Throwable $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'linea'   => $e->getLine(),
            'archivo' => basename($e->getFile()),
        ], 500);
    }
});

Route::get('/test-repo/buscar/{arete}', function (string $arete) {
    try {
        $repo   = app(IAnimalRepository::class);
        $animal = $repo->findByArete($arete);

        if (!$animal) {
            return response()->json(['mensaje' => 'No encontrado'], 404);
        }

        return response()->json($animal);

    } catch (\Throwable $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'linea'   => $e->getLine(),
            'archivo' => basename($e->getFile()),
        ], 500);
    }
});

// Patrón 3 - Observer
Route::get('/test-observer', function () {
    try {
        $subject = new RegistroPesoSubject();

        $subject->suscribir(new NotificadorPropietario());
        $subject->suscribir(new RecalculadorICC());
        $subject->suscribir(new WebhookSenasa());
        $subject->suscribir(new AlertaSMS());

        $registro = new RegistroPeso();
        $registro->arete     = 'CR-001';
        $registro->peso_kg   = 380.5;
        $registro->animal_id = 1;

        $subject->registrarPeso($registro);

        return response()->json([
            'mensaje'      => 'Peso registrado y observadores notificados',
            'arete'        => $registro->arete,
            'peso_kg'      => $registro->peso_kg,
            'observadores' => [
                'NotificadorPropietario',
                'RecalculadorICC',
                'WebhookSenasa',
                'AlertaSMS',
            ],
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'linea'   => $e->getLine(),
            'archivo' => basename($e->getFile()),
        ], 500);
    }
});

// Patrón 4 
Route::get('/test-strategy/{metodo}', function (string $metodo) {
    try {
        $datos = [
            'peso_base'  => 380,
            'largo_cm'   => 160,
            'ancho_cm'   => 85,
            'raza'       => 'brahman',
            'conexion'   => true,
        ];

        // Selección de estrategia según parámetro
        $algoritmo = match($metodo) {
            'yolov8'    => new AlgoritmoYolov8(),
            'regresion' => new AlgoritmoRegresionLineal(),
            'tabla'     => new AlgoritmoTablaReferencia(),
            default     => throw new \InvalidArgumentException("Método desconocido: {$metodo}")
        };

        $servicio  = new EstimadorPesoService($algoritmo);
        $resultado = $servicio->estimar($datos);

        return response()->json([
            'peso_kg'             => $resultado->pesoKg,
            'confianza_pct'       => $resultado->confianzaPorcentaje,
            'metodo_usado'        => $resultado->metodoUsado,
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'linea'   => $e->getLine(),
            'archivo' => basename($e->getFile()),
        ], 500);
    }
});

// Demuestra fallback automático si YOLOv8 no está disponible
Route::get('/test-strategy-fallback', function () {
    try {
        $datos = [
            'peso_base' => 380,
            'raza'      => 'nelore',
            'conexion'  => false,  // Sin conexión — fuerza el fallback
        ];

        $servicio = new EstimadorPesoService(new AlgoritmoYolov8());

        try {
            $resultado = $servicio->estimar($datos);
        } catch (\RuntimeException $e) {
            // Fallback: cambia a tabla de referencia en tiempo de ejecución
            $servicio->setAlgoritmo(new AlgoritmoTablaReferencia());
            $resultado = $servicio->estimar($datos);
        }

        return response()->json([
            'peso_kg'       => $resultado->pesoKg,
            'confianza_pct' => $resultado->confianzaPorcentaje,
            'metodo_usado'  => $resultado->metodoUsado,
            'nota'          => 'YOLOv8 no disponible, se usó fallback automático',
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'linea'   => $e->getLine(),
            'archivo' => basename($e->getFile()),
        ], 500);
    }
});