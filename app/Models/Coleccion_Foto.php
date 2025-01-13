<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coleccion_Foto extends Model
{
    use HasFactory;
    protected $table = 'coleccion__fotos';
    protected $guarded = [];
}
