<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Article extends Model
{
    use Searchable;

    // Ajusta esto a las columnas reales de tu tabla
    protected $fillable = ['title', 'body'];

    // Si tu tabla NO tiene created_at y updated_at, descomenta:
    // public $timestamps = false;
}