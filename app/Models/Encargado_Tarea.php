<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Encargado;
use App\Models\Tarea;

class Encargado_Tarea extends Model
{
    use HasFactory;
    protected $table = 'encargado_tarea';
    protected $guarded = [];
    public function tarea(){return $this->belongsTo(Tarea::class);}
    public function encargado(){return $this->belongsTo(Encargado::class);}
}
