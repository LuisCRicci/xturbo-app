<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Persona;
use App\Http\Requests\PersonaRequest;
use Illuminate\Http\JsonResponse;

class ApiPersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Persona::query()->withCount('residencias')->latest('updated_at');

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($q) use ($searchTerms) {
                $q->where('tipo_documento', 'like', $searchTerms)
                  ->orWhere('numero_documento', 'like', $searchTerms)
                  ->orWhere('nombre_completo', 'like', $searchTerms)
                  ->orWhere('representante', 'like', $searchTerms)
                  ->orWhere('nacionalidad', 'like', $searchTerms)
                  ->orWhere('telefonop', 'like', $searchTerms)
                  ->orWhere('email', 'like', $searchTerms);
            });
        }

        $personas = $query->paginate(100)->appends($request->except('page'));

        return response()->json($personas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PersonaRequest $request): JsonResponse
    {
        $persona = Persona::create($request->validated());

        return response()->json([
            'message' => 'Persona creada exitosamente.',
            'data' => $persona
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $persona = Persona::findOrFail($id);

        return response()->json($persona);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PersonaRequest $request, Persona $persona): JsonResponse
    {
        $persona->update($request->validated());

        return response()->json([
            'message' => 'Persona actualizada exitosamente.',
            'data' => $persona
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Persona $persona): JsonResponse
    {
        try {
            $persona->delete();
            return response()->json(['message' => 'Persona eliminada exitosamente.']);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return response()->json([
                    'error' => 'No se puede eliminar la persona debido a restricciones de clave foránea.'
                ], 409);
            }
            return response()->json(['error' => 'Error al eliminar la persona.'], 500);
        }
    }
}
