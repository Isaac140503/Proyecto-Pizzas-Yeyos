<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    // Campos que se pueden asignar en masa (fill)
    protected $fillable = ['name', 'apellido', 'avatar'];
}
