<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{Zona, Nap, Activo, Instalacion};
use App\Http\Requests\ActivoRequest;
use App\Exports\ActivosExport;
use Maatwebsite\Excel\Facades\Excel;

class ApiActivoController extends Controller
{
    const ITEMS_PER_PAGE = 100;

    public function index(Request $request)
    {
        $query = Activo::with(['nap.zona'])
            ->join('naps', 'activos.nap_id', '=', 'naps.id')
            ->join('zonas', 'naps.zona_id', '=', 'zonas.id')
            ->select('activos.*');

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($query) use ($searchTerms) {
                $query->where('activos.cid', 'like', $searchTerms)
                    ->orWhere('activos.created_at', 'like', $searchTerms)
                    ->orWhere('activos.updated_at', 'like', $searchTerms)
                    ->orWhereHas('nap', function ($napQuery) use ($searchTerms) {
                        $napQuery->where('codigo', 'like', $searchTerms);
                    })
                    ->orWhereHas('nap.zona', function ($zonaQuery) use ($searchTerms) {
                        $zonaQuery->where('nombre', 'like', $searchTerms);
                    });
            });
        }

        return response()->json($query->latest('updated_at')->paginate(self::ITEMS_PER_PAGE));
    }

    public function store(ActivoRequest $request)
    {
        $activo = Activo::create($request->validated());
        return response()->json($activo, 201);
    }

    public function show($id)
    {
        $activo = Activo::with('nap')->findOrFail($id);
        return response()->json($activo);
    }

    public function update(ActivoRequest $request, Activo $activo)
    {
        $activo->update($request->validated());
        return response()->json($activo);
    }

    public function destroy(Activo $activo)
    {
        try {
            $instalacion = Instalacion::where('cid', $activo->cid)->first();
            if ($instalacion) {
                $instalacion->update(['estado_cliente' => 'INACTIVO']);
            }
            $activo->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'No se puede eliminar el registro debido a restricciones de clave foránea.'], 400);
        }

        return response()->json(['message' => 'Registro eliminado correctamente.']);
    }

    public function filteredNaps(Request $request)
    {
        $selectedZonaId = $request->input('zona_id');
        $query = Nap::with('nodo')->withCount('activos')
            ->withCount(['instalacions as nuevas_instalaciones_count' => fn($q) => $q->where('estado_cliente', 'NUEVO')])
            ->withCount(['instalacions as reactivaciones_count' => fn($q) => $q->where('estado_cliente', 'REACTIVACION')])
            ->withCount(['instalacions as suspendidos_count' => fn($q) => $q->where('estado_cliente', 'SUSPENDIDO')]);

        if ($selectedZonaId) {
            $query->whereHas('zona', fn($q) => $q->where('id', $selectedZonaId));
        }

        return response()->json($query->get());
    }

    public function getAvailablePorts($napId)
    {
        $nap = Nap::findOrFail($napId);
        $ocupados = Activo::where('nap_id', $napId)->pluck('puerto')->toArray();
        $disponibles = array_diff(range(1, $nap->numero_puertos), $ocupados);
        return response()->json($disponibles);
    }

    public function export()
    {
        return Excel::download(new ActivosExport, 'activos.xlsx');
    }
}
