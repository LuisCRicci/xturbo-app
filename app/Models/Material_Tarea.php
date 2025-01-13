<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material_Tarea extends Model
{
    use HasFactory;
    protected $table = 'material_tarea';

    protected $guarded = []; 

    /**
     * Get the material associated with the material-tarea record.
     */

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Get the tarea associated with the material-tarea record.
     */

    public function tarea()
    {
        return $this->belongsTo(Tarea::class);
    }
    

}
