<?php

namespace App\Observers;

use App\Models\RegistroPeso;
use Illuminate\Support\Facades\Log;

class RecalculadorICC implements IRegistroPesoObserver
{
    public function onPesoRegistrado(RegistroPeso $registro): void
    {
        $icc = round($registro->peso_kg / 450 * 5, 2);
        Log::info("ICC recalculado para arete {$registro->arete}: {$icc}");
    }
}