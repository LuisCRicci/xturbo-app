<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Nap;
use App\Http\Requests\NapRequest;
use Illuminate\Http\JsonResponse;

class ApiNapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $searchTerms = $request->query('buscador', '');

        $naps = Nap::withCount('activos')
            ->with(['zona', 'nodo'])
            ->when(!empty($searchTerms), function ($query) use ($searchTerms) {
                $query->where(function ($query) use ($searchTerms) {
                    $query->where('codigo', 'like', "%{$searchTerms}%")
                        ->orWhere('estado', 'like', "%{$searchTerms}%")
                        ->orWhere('detalle', 'like', "%{$searchTerms}%")
                        ->orWhereHas('zona', function ($zoneQuery) use ($searchTerms) {
                            $zoneQuery->where('nombre', 'like', "%{$searchTerms}%");
                        })
                        ->orWhereHas('nodo', function ($nodoQuery) use ($searchTerms) {
                            $nodoQuery->where('codigo_interno', 'like', "%{$searchTerms}%");
                        });
                });
            })
            ->latest('updated_at')
            ->paginate(100)
            ->appends(['buscador' => $searchTerms]);

        return response()->json($naps);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NapRequest $request): JsonResponse
    {
        $nap = Nap::create($request->validated());

        return response()->json([
            'message' => 'NAP creada exitosamente.',
            'data' => $nap
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $nap = Nap::with(['zona', 'nodo'])->findOrFail($id);

        return response()->json($nap);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NapRequest $request, Nap $nap): JsonResponse
    {
        $nap->update($request->validated());

        return response()->json([
            'message' => 'NAP actualizada exitosamente.',
            'data' => $nap
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nap $nap): JsonResponse
    {
        try {
            $nap->delete();
            return response()->json(['message' => 'NAP eliminada exitosamente.']);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return response()->json([
                    'error' => 'No se puede eliminar la NAP debido a restricciones de clave foránea.'
                ], 409);
            }
            return response()->json(['error' => 'Error al eliminar la NAP.'], 500);
        }
    }
}
