<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Departamento;
use App\Models\Distrito;


class Provincia extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function departamento()
     {
         return $this->belongsTo(Departamento::class);
     }

     public function distritos()
     {
         return $this->hasMany(Distrito::class);
     }

}



