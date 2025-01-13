<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Nap;

class Activo extends Model
{
    use HasFactory;

    protected $guarded = [];

    //relacion foranea con naps
    public function nap(){
        return $this->belongsTo(Nap::class);
    }
}
