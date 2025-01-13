<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Distrito;

class Zona extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function distrito()
    {
        return $this->belongsTo(Distrito::class); 
    }


    public function naps()
    {
        return $this->hasMany(Nap::class);
    }
}
