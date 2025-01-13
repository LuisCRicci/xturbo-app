<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Zona, Nap ,Activo, Instalacion};
use App\Http\Requests\ActivoRequest;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ActivosExport;

class ActivoController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     * @param  Zona $zona
     * @param  Nap $nap
     */
     public function index(Request $request)
    {
        $query = Activo::with(['nap.zona'])
            ->join('naps', 'activos.nap_id', '=', 'naps.id')
            ->join('zonas', 'naps.zona_id', '=', 'zonas.id')
            //->orderBy('naps.codigo', 'asc')
            ->select('activos.*') ;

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

        $activos = $query->latest('updated_at', 'des')->paginate(self::ITEMS_PER_PAGE)->appends($request->query());
        return Inertia::render('Activos/Index', ['activos' => $activos, 'buscador' => $request->query('buscador')]);
    }
    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $naps = Nap::with('zona')->get(); // Obtener las NAPs junto con sus zonas
        $zonas = Zona::all(); // Obtener todas las zonas
        return inertia('Activos/Create', [
            'zonas' => $zonas, // Enviar las zonas al componente Create.vue
            'naps' => $naps,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\ActivoRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(ActivoRequest $request)
    {
        Activo::create($request->validated());
        return redirect()->route('activos.index');
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $activo = Activo::with('nap')->findOrFail($id);
        return Inertia::render('Activos/Show', [
            'activo' => [
                'id' => $activo->id,
                'cid' => $activo->cid,
                'puerto' => $activo->puerto,
                'nap_id' => $activo->nap_id,
                'nap' => [
                    'codigo' => $activo->nap->codigo,
                    'zona_id' => $activo->nap->zona_id,
                ],
                'created_at' => $activo->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $activo->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('activos.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Activo $activo
     * @param  Zona $zona
     * @param  Nap $nap
     * @return \Illuminate\Http\Response
     */
    public function edit(Activo $activo)
    {
        $zonas = Zona::all();
        $naps = Nap::all();
        return Inertia::render('Activos/Edit', [
            'activo' => $activo,
            'naps' => $naps,
            'zonas' => $zonas,
        ]);
    }
    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\ActivoRequest  $request
     * @param  Activo $activo
     * @return \Illuminate\Http\Response
     */
    public function update(ActivoRequest $request, Activo $activo)
    {
        $activo->update($request->validated());
        return redirect()->route('activos.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param Activo $activo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Activo $activo)
    {
        try {
            // Encuentra la instalación correspondiente al cid del activo
            $instalacion = Instalacion::where('cid', $activo->cid)->first();
            if ($instalacion) {
                // Actualiza el estado del cliente a 'INACTIVO'
                $instalacion->update(['estado_cliente' => 'INACTIVO']);
            }
            // Elimina el activo
            $activo->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            // Maneja el error de clave foránea violada aquí
            $errorCode = $e->errorInfo[1];

            if ($errorCode == 1451) {
                $constraint = $e->getMessage();
                $constraintName = str_replace('violacion de la restriccion de llave foranea "', '', $constraint);
                $constraintName = str_replace('"', '', $constraintName);

                // Mostrar mensaje de error personalizado
                return redirect()->back()->withErrors([
                    'message' => "No se puede eliminar el registro debido a una restricción de clave foránea en la tabla '$constraintName'.",
                ]);
            }
            // Manejar otros tipos de errores de consulta aquí si es necesario
        }
        return redirect()->route('activos.index');
    }
    public function filteredNaps(Request $request)
    {
        $selectedZonaId = $request->input('zona_id');

        if ($selectedZonaId) {
            $naps = Nap::with('nodo')
                ->withCount('activos')
                ->withCount(['instalacions as nuevas_instalaciones_count' => function ($query) {
                    $query->where('estado_cliente', 'NUEVO');
                }])
                ->withCount(['instalacions as reactivaciones_count' => function ($query) {
                    $query->where('estado_cliente', 'REACTIVACION');
                }])
                ->withCount(['instalacions as suspendidos_count' => function ($query) {
                    $query->where('estado_cliente', 'SUSPENDIDO');
                }])
                ->whereHas('zona', function ($query) use ($selectedZonaId) {
                    $query->where('id', $selectedZonaId);
                })
                ->get();
        } else {
            $naps = Nap::withCount('activos')
                ->withCount(['instalacions as nuevas_instalaciones_count' => function ($query) {
                    $query->where('estado_cliente', 'NUEVO');
                }])
                ->withCount(['instalacions as reactivaciones_count' => function ($query) {
                    $query->where('estado_cliente', 'REACTIVACION');
                }])
                ->withCount(['instalacions as suspendidos_count' => function ($query) {
                    $query->where('estado_cliente', 'SUSPENDIDO');
                }])
                ->get();
        }
        return response()->json($naps);
    }
    public function getAvailablePorts(Request $request, $napId)
    {
        $activos = Activo::where('nap_id', $napId)->pluck('puerto')->toArray();
        $nap = Nap::findOrFail($napId);
        $availablePorts = range(1, $nap->numero_puertos);
        $availablePorts = array_diff($availablePorts, $activos);
        return response()->json($availablePorts);
    }
    public function export()
    {
        return Excel::download(new ActivosExport, 'activos.xlsx');
    }
}
