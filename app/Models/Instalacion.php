<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Nap;
use App\Models\Plan;
use App\Models\Residencia;
use App\Models\Tarea;
use App\Models\Nodo;

class Instalacion extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function nap(){return $this->belongsTo(Nap::class); }
    public function plan(){return $this->belongsTo(Plan::class);}
    public function residencia(){return $this->belongsTo(Residencia::class);}
    public function tareas(){ return $this->hasMany(Tarea::class);}
}
