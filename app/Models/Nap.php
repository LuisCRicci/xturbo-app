<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Zona;
use App\Models\Activo;
use App\Models\Instalacion;

class Nap extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function zona() { return $this->belongsTo(Zona::class);}
    public function instalacions(){  return $this->hasMany(Instalacion::class);}
    public function activos(){  return $this->hasMany(Activo::class); }
    public function nodo(){ return $this->belongsTo(Nodo::class);}
}
