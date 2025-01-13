<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Residencia extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
    public function medio_venta()
    {
        return $this->belongsTo(Medio_Venta::class);
    }
    public function instalacions()
    {
        return $this->HasMany(Instalacion::class);
    }
}
