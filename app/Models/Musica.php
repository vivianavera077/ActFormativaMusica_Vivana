<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Musica extends Model
{
    // Especificamos la tabla explícitamente ya que está en español
    protected $table = 'musicas'; 

    // Permitimos que se llenen estos campos desde la API
    protected $fillable = [
        'nombre',
        'duracion',
        'genero',
        'artista'
    ];
}
