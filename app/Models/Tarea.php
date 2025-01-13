<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Instalacion;
use App\Models\Encargado_Tarea;
use App\Models\Material_Tarea;
use App\Models\Coleccion_Foto;

class Tarea extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function encargado_tareas(){return $this->hasMany(Encargado_Tarea::class);}
    public function Material_tareas(){return $this->hasMany(Material_Tarea::class);}
    public function instalacion(){return $this->belongsTo(Instalacion::class);}
}
