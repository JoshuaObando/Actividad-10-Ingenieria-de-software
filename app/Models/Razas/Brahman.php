<?php

namespace App\Models\Razas;

use App\Models\Raza;

class Brahman extends Raza
{
    public function getNombre(): string
    {
        return 'Brahman';
    }

    public function getPesoPromedioKg(): float
    {
        return 450.0;
    }
}