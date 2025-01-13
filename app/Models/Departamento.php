<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Provincia;

class Departamento extends Model
{
    use HasFactory;

    protected $guarded = [];  

    public function provincias()
     {
         return $this->hasMany(Provincia::class);
     }

}



