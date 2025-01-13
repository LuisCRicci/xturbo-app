<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medio_Venta extends Model
{
    use HasFactory;

    protected $guarded = [];

    // hasmany con residencias
    public function residencias(){
        return $this->hasMany(Residencia::class);
    }
}


