<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Encargado_Tarea;
class Encargado extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function encargado_tareas(){return $this->hasMany(Encargado_Tarea::class);}
}
