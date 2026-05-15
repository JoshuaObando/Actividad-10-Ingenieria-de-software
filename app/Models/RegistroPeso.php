<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroPeso extends Model
{
    protected $fillable = ['arete', 'peso_kg', 'animal_id'];
}