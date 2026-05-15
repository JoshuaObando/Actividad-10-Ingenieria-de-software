<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registro_pesos', function (Blueprint $table) {
            $table->id();
            $table->string('arete');
            $table->float('peso_kg');
            $table->unsignedBigInteger('animal_id');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_pesos');
    }
};