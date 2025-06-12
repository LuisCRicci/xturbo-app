<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Persona, Plan, Nap, Nodo, Instalacion};
use App\Http\Requests\InstalacionRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InstalacionsExport;
use Illuminate\Support\Facades\DB;

class ApiInstalacionController extends Controller
{
    const ITEMS_PER_PAGE = 100;

    public function index(Request $request)
    {
        $query = Instalacion::with(['nap', 'plan', 'residencia.persona'])->withCount('tareas')->orderBy('updated_at', 'desc');

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($query) use ($searchTerms) {
                $query->where('cid', 'like', $searchTerms)
                    ->orWhere('telefono_add', 'like', $searchTerms)
                    ->orWhere('observacion', 'like', $searchTerms)
                    ->orWhereHas('residencia', fn($q) => $q->where('direccion', 'like', $searchTerms))
                    ->orWhereHas('plan', fn($q) => $q->where('nombre', 'like', $searchTerms))
                    ->orWhereHas('nap', fn($q) => $q->where('codigo', 'like', $searchTerms));
            });
        }

        return response()->json($query->paginate(self::ITEMS_PER_PAGE));
    }

    public function store(InstalacionRequest $request)
    {
        $instalacion = Instalacion::create($request->validated());
        return response()->json($instalacion, 201);
    }

    public function show($id)
    {
        $instalacion = Instalacion::with(['residencia.persona', 'plan', 'nap.nodo'])->findOrFail($id);
        return response()->json($instalacion);
    }

    public function update(InstalacionRequest $request, Instalacion $instalacion)
    {
        $instalacion->update($request->validated());
        return response()->json($instalacion);
    }

    public function destroy(Instalacion $instalacion)
    {
        if ($instalacion->tareas()->count() > 0) {
            return response()->json(['message' => 'No se puede eliminar el registro porque está relacionado con tareas.'], 400);
        }
        $instalacion->delete();
        return response()->json(['message' => 'Instalación eliminada correctamente']);
    }

    public function getNextCorrelativo($nodo_id)
    {
        $node = Nodo::findOrFail($nodo_id);
        $node->increment('codigo_correlativo');
        return response()->json(['next_correlativo' => $node->codigo_correlativo]);
    }

    public function export()
    {
        return Excel::download(new InstalacionsExport, 'instalacions.xlsx');
    }
}
