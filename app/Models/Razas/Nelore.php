<?php

namespace App\Models\Razas;

use App\Models\Raza;

class Nelore extends Raza
{
    public function getNombre(): string
    {
        return 'Nelore';
    }

    public function getPesoPromedioKg(): float
    {
        return 420.0;
    }
}