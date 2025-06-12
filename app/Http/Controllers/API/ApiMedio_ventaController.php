<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medio_Venta;
use App\Http\Requests\Medio_ventaRequest;
use App\Http\Resources\Medio_ventaResource;
use App\Http\Resources\Medio_ventaCollection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\PlanResource;

class ApiMedio_ventaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    const ITEMS_PER_PAGE = 8;

    public function index(Request $request)
    {
        $searchTerm = $request->query('buscador');

        if ($searchTerm) {
            $searchTerms = "%{$searchTerm}%";

            $medio_ventas = Medio_Venta::where(function ($query) use ($searchTerms) {
                $query->where('nombre', 'like', $searchTerms)
                      ->orWhere('codigo', 'like', $searchTerms)
                      ->orWhere('estado', 'like', $searchTerms)
                      ->orWhere('contacto_cel', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        } else {
            $medio_ventas = Medio_Venta::latest('id')->paginate(self::ITEMS_PER_PAGE);
        }

        $formattedMedioVentas = $medio_ventas->map(function ($medio_venta) {
            return [
                'id' => $medio_venta->id,
                'nombre' => $medio_venta->nombre,
                'codigo' => $medio_venta->codigo,
                'estado' => $medio_venta->estado,
                'contacto_cel' => $medio_venta->contacto_cel,
                'created_at' => $medio_venta->created_at->toDateTimeString(),
                'updated_at' => $medio_venta->updated_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'medio_ventas' => $formattedMedioVentas,
            'pagination' => [
                'total' => $medio_ventas->total(),
                'per_page' => $medio_ventas->perPage(),
                'current_page' => $medio_ventas->currentPage(),
                'last_page' => $medio_ventas->lastPage(),
                'from' => $medio_ventas->firstItem(),
                'to' => $medio_ventas->lastItem(),
            ]
        ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param Medio_ventaRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Medio_ventaRequest $request)
    {
        $validatedData = $request->validated();
        $medio_venta = Medio_Venta::create($validatedData);

        return response()->json([
            'message' => 'Medio de venta creado correctamente',
            'medio_venta' => [
                'id' => $medio_venta->id,
                'nombre' => $medio_venta->nombre,
                'codigo' => $medio_venta->codigo,
                'estado' => $medio_venta->estado,
                'contacto_cel' => $medio_venta->contacto_cel,
                'created_at' => $medio_venta->created_at->toDateTimeString(),
                'updated_at' => $medio_venta->updated_at->toDateTimeString(),
            ]
        ], 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $medio_venta = Medio_Venta::findOrFail($id);

        return response()->json([
            'medio_venta' => [
                'id' => $medio_venta->id,
                'nombre' => $medio_venta->nombre,
                'codigo' => $medio_venta->codigo,
                'estado' => $medio_venta->estado,
                'contacto_cel' => $medio_venta->contacto_cel,
                'created_at' => $medio_venta->created_at->toDateTimeString(),
                'updated_at' => $medio_venta->updated_at->toDateTimeString(),
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param MedioVentaRequest $request
     * @param Medio_Venta $medio_venta
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Medio_ventaRequest $request, Medio_Venta $medio_venta)
    {
        $validatedData = $request->validated();
        $medio_venta->update($validatedData);

        return response()->json([
            'message' => 'Medio de venta actualizado correctamente',
            'medio_venta' => [
                'id' => $medio_venta->id,
                'nombre' => $medio_venta->nombre,
                'codigo' => $medio_venta->codigo,
                'estado' => $medio_venta->estado,
                'contacto_cel' => $medio_venta->contacto_cel,
                'created_at' => $medio_venta->created_at->toDateTimeString(),
                'updated_at' => $medio_venta->updated_at->toDateTimeString(),
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param Medio_Venta $medio_venta
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Medio_Venta $medio_venta)
    {
        try {
            $medio_venta->delete();
            return response()->json([
                'message' => 'Medio de venta eliminado correctamente'
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];

            if ($errorCode == 1451) {
                $constraint = $e->getMessage();
                $constraintName = str_replace('violacion de la restriccion de llave foranea "', '', $constraint);
                $constraintName = str_replace('"', '', $constraintName);

                return response()->json([
                    'message' => "No se puede eliminar el registro debido a una restricción de clave foránea en la tabla '$constraintName'.",
                ], 409);
            }

            Log::error("Error al eliminar el medio de venta: " . $e->getMessage());
            return response()->json([
                'message' => 'Ocurrió un error al eliminar el medio de venta.',
            ], 500);
        }
    }
}
