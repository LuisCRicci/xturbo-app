<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Zona, Departamento, Provincia, Distrito, Nodo};
use App\Http\Requests\ZonaRequest;

class ApiZonaController extends Controller
{
    const ITEMS_PER_PAGE = 30;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $zonas = Zona::with(['distrito', 'distrito.provincia'])
            ->join('distritos', 'zonas.distrito_id', '=', 'distritos.id')
            ->orderBy('distritos.nombre', 'asc')
            ->paginate(self::ITEMS_PER_PAGE);

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $zonas = Zona::with('distrito')
                ->where(function ($query) use ($searchTerms) {
                    $query->where('nombre', 'like', $searchTerms)
                        ->orWhere('sigla', 'like', $searchTerms)
                        ->orWhere('created_at', 'like', $searchTerms)
                        ->orWhere('updated_at', 'like', $searchTerms);
                })
                ->orWhereHas('distrito', function ($distritoQuery) use ($searchTerms) {
                    $distritoQuery->where('nombre', 'like', $searchTerms);
                })
                ->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        } else {
            $zonas = Zona::latest('id')
                ->with('distrito')
                ->paginate(self::ITEMS_PER_PAGE);
        }

        return response()->json($zonas);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ZonaRequest $request)
    {
        $zona = Zona::create($request->validated());
        return response()->json([
            'message' => 'Zona creada exitosamente',
            'zona' => $zona
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $zona = Zona::with('distrito')->findOrFail($id);

        return response()->json($zona);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ZonaRequest $request, Zona $zona)
    {
        $zona->update($request->validated());

        return response()->json([
            'message' => 'Zona actualizada exitosamente',
            'zona' => $zona
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zona $zona)
    {
        try {
            $zona->delete();
            return response()->json(['message' => 'Zona eliminada exitosamente']);
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];

            if ($errorCode == 1451) {
                return response()->json([
                    'error' => 'No se puede eliminar la zona debido a una restricción de clave foránea.'
                ], 409);
            }

            return response()->json([
                'error' => 'Error al eliminar la zona'
            ], 500);
        }
    }

    public function getProvincias(Request $request)
    {
        $departamentoId = $request->input('departamento_id');
        $provincias = Provincia::where('departamento_id', $departamentoId)->get();
        return response()->json($provincias);
    }

    public function getDistritos(Request $request)
    {
        $provinciaId = $request->input('provincia_id');
        $distritos = Distrito::where('provincia_id', $provinciaId)->get();
        return response()->json($distritos);
    }

    public function getZonas(Request $request)
    {
        $distritoId = $request->input('distrito_id');
        $zonas = Zona::where('distrito_id', $distritoId)->get();
        return response()->json($zonas);
    }
}
