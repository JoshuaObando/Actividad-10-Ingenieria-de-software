<?php

namespace App\Observers;

use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class AlertaSMS implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("SMS enviado. Arete: {$registro->arete}, Peso: {$registro->peso_kg} kg");
    }
}