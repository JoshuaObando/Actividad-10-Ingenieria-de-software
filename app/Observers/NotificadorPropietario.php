<?php

namespace App\Observers;

use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class NotificadorPropietario implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        Log::info("Email enviado al propietario. Arete: {$registro->arete}, Peso: {$registro->peso_kg} kg");
    }
}