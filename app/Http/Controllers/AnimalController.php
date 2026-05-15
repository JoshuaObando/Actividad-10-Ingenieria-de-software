<?php

namespace App\Http\Controllers;

use App\Factories\IRazaFactory;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function __construct(private IRazaFactory $razaFactory) {}

    public function store(Request $request)
    {
        // ✅ DESPUÉS — el controlador no sabe qué clase concreta se crea
        $raza = $this->razaFactory->create($request->input('raza'));

        return response()->json([
            'raza'   => $raza->getNombre(),
            'peso_promedio_kg' => $raza->getPesoPromedioKg(),
        ]);
    }
}