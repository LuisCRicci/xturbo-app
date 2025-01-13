<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Provincia;
use App\Models\Zona;

class Distrito extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }

    public function zonas()
    {
        return $this->hasMany(Zona::class);
    }
}



