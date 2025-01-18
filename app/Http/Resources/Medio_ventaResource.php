<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Medio_ventaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'codigo' => $this->codigo_interno,
            'contacto_cel' => $this->inicio_correlativo,
            'estado' => $this->codigo_correlativo,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' =>$this->updated_at->format('Y-m-d H:i:s'),
            // Otras propiedades adicionales
        ];
    }
}

