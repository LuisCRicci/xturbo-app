<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Zona, Departamento, Provincia, Distrito, Nodo };
use App\Http\Requests\ZonaRequest;
use Inertia\Inertia;
use App\Exports\ZonasExport;
use Maatwebsite\Excel\Facades\Excel;
class ZonaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param  Distrito $distrito
     * @param  Departamento $departamento
     * @param  Provincia $provincia
     *
     */
    const ITEMS_PER_PAGE = 30;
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
        return inertia('Zonas/Index', [
            'zonas' => $zonas
        ]);
    }
    /**
     * Show the form for creating a new resource.
     * @param  Nodo $nodo
     */
    public function create()
    {
        $departamentos = Departamento::all();
        $provincias = Provincia::with('departamento')->get();
        $distritos = Distrito::with('provincia')->get();
        return inertia('Zonas/Create', [
            'departamentos' => $departamentos, // Agrega este código
            'provincias' => $provincias, // Agrega este código
            'distritos' => $distritos,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\ZonaRequest
     * @return  \Illuminate\Http\Response
     *
     */
    public function store(ZonaRequest $request)
    {
        Zona::create($request->validated());
        return redirect()->route('zonas.index');
    }
    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $zona = Zona::with('distrito')->findOrFail($id);
        return Inertia::render('Zonas/Show', [
            'zona' =>
            [
                'id' => $zona->id,
                'nombre' => $zona->nombre,
                'sigla' => $zona->sigla,
                'distrito' => [
                    'nombre' => $zona->distrito->nombre,
                    'provincia_id' => $zona->distrito->provincia_id,
                ],
                'created_at' => $zona->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $zona->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('zonas.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Zona $zona
     * @param  Distrito $distrito
     * @param  Provincia $provincia
     * @param  Departamento $departamento
     * @return \Illuminate\Http\Response
     *
     */
    public function edit(Zona $zona)
    {
        $departamentoId = $zona->distrito->provincia->departamento_id;
        $provinciaId = $zona->distrito->provincia_id;
        $departamentos = Departamento::all();
        $provincias = Provincia::where('departamento_id', $departamentoId)->get();
        $distritos = Distrito::where('provincia_id', $provinciaId)->get();
        return Inertia('Zonas/Edit', [
            'zona' => $zona,
            'departamentos' => $departamentos,
            'provincias' => $provincias,
            'distritos' => $distritos,
        ]);
    }
    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\ZonaRequest  $request
     * @param  Zona $zona
     * @return \Illuminate\Http\Response
     */
    public function update(ZonaRequest $request, Zona $zona)
    {
        $zona->update($request->validated());
        return redirect()->route('zonas.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param  Zona $zona
     * @return \Illuminate\Http\Response
     */
    public function destroy(Zona $zona)
    {
        try {
            $zona->delete();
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
        return redirect()->route('zonas.index');
    }
    public function getProvincias(Request $request)
    {
        $departamentoId = $request->input('departamento_id');
        $provincias = Provincia::where('departamento_id', $departamentoId)->whereHas('distritos.zonas')->get();
        return response()->json($provincias);
    }
    public function getDistritos(Request $request)
    {
        $provinciaId = $request->input('provincia_id');
        $distritos = Distrito::where('provincia_id', $provinciaId)->whereHas('zonas')->get();
        return response()->json($distritos);
    }

    public function getProvinciasZonas(Request $request)
    {
        $departamentoId = $request->input('departamento_id');
        $provincias = Provincia::where('departamento_id', $departamentoId)->get();
        return response()->json($provincias);
    }
    public function getDistritosZonas(Request $request)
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
    public function export()
    {
        return Excel::download(new ZonasExport, 'zonas.xlsx');
    }
}
