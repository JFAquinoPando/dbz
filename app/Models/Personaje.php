<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personaje extends Model
{
    //
    protected $fillable = ["nombre", "ki", "max_ki", "raza", "descripcion", "imagen"];
}
