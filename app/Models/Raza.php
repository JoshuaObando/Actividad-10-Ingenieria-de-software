<?php

namespace App\Models;

abstract class Raza
{
    abstract public function getNombre(): string;
    abstract public function getPesoPromedioKg(): float;
}