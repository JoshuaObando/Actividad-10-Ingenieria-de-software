<?php

namespace App\Observers;

use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class WebhookSenasa implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("Webhook SENASA disparado. Arete: {$registro->arete}, Peso: {$registro->peso_kg} kg");
    }
}