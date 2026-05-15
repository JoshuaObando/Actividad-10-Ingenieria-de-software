<?php

namespace App\Factories;

use App\Models\Raza;
use App\Models\Razas\Brahman;
use App\Models\Razas\Nelore;

class RazaFactory implements IRazaFactory
{
    private array $mapa = [
        'brahman' => Brahman::class,
        'nelore'  => Nelore::class,
    ];

    public function create(string $nombreRaza): Raza
    {
        $clave = strtolower(trim($nombreRaza));

        if (!array_key_exists($clave, $this->mapa)) {
            throw new \InvalidArgumentException(
                "Raza no registrada: '{$nombreRaza}'."
            );
        }

        $clase = $this->mapa[$clave];
        return new $clase();
    }
}