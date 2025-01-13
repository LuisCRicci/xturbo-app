<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Zona, Nap , Nodo};
use App\Http\Requests\NapRequest;
use Inertia\Inertia;
use App\Exports\NapsExport;
use Maatwebsite\Excel\Facades\Excel;

class NapController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $searchTerms = $request->query('buscador', '');
        // Apply search filters if search terms are provided
        $naps = Nap::withCount('activos')
                    //->latest()
                    ->with(['zona', 'nodo'])
                    ->when(!empty($searchTerms), function ($query) use ($searchTerms) {
                        $query->where(function ($query) use ($searchTerms) {
                            $query->where('codigo', 'like', "%{$searchTerms}%")
                            /// Filtro por estado (ACTIVA o PROYECTADA)
                            ->orWhere('estado', 'like', "%{$searchTerms}%")
                            // Filtro por detalle
                            ->orWhere('detalle', 'like', "%{$searchTerms}%")

                                ->orWhereHas('zona', function ($zoneQuery) use ($searchTerms) {
                                    $zoneQuery->where('nombre', 'like', "%{$searchTerms}%");
                                })
                                ->orWhereHas('nodo', function ($zoneQuery) use ($searchTerms) {
                                    $zoneQuery->where('codigo_interno', 'like', "%{$searchTerms}%");
                                })
                                ->orWhere(function ($dateQuery) use ($searchTerms) {
                                    $dateQuery->when(preg_match('/^\d{4}-\d{2}-\d{2}$/', $searchTerms), function ($query) use ($searchTerms) {
                                        $query->whereDate('created_at', $searchTerms)
                                                ->orWhereDate('updated_at', $searchTerms);
                                    })
                                        ->when(preg_match('/^(>|<|>=|<=)(\d{4}-\d{2}-\d{2})$/', $searchTerms, $matches), function ($query) use ($matches) {
                                            $operator = $matches[1];
                                            $date = $matches[2];
                                            $query->where(function ($q) use ($operator, $date) {
                                                $q->whereRaw("created_at {$operator} '{$date}'")
                                                ->orWhereRaw("updated_at {$operator} '{$date}'");
                                            });
                                        });
                                });
                        });
                    })
                    ->latest('updated_at')
                    ->paginate(self::ITEMS_PER_PAGE)
                    ->appends(['buscador' => $searchTerms]);
        foreach ($naps as $nap) {
            $remainingSlots = $nap->numero_puertos - $nap->activos_count;

            switch ($remainingSlots) {
                case 0:
                    $nap->color = 'indigo';
                    break;
                case 1:
                case 2:
                    $nap->color = 'red';
                    break;
                case 3:
                    $nap->color = 'yellow';
                    break;
                case 4:
                    $nap->color = 'green';
                    break;
                default:
                    $nap->color = null; // No aplicar sombreado
            }
        }
        return inertia('Naps/Index', [
            'naps' => $naps,
            'searchTerms' => $searchTerms,

        ]);
    }
    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $zonas= Zona::all();
        $nodos= Nodo::all();
        return inertia('Naps/Create',['zonas'=>$zonas,'nodos'=>$nodos ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\NapRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(NapRequest $request)
    {
        Nap::create($request->validated());
        return redirect()->route('naps.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $nap = Nap::with(['zona','nodo'])->findOrFail($id);
        return Inertia::render('Naps/Show', [
            'nap' => [
                'id' => $nap->id,
                'codigo' => $nap->codigo,
                'estado' => $nap->estado,
                'potencia' => $nap->potencia,
                'latitud' => $nap->latitud,
                'longitud' => $nap->longitud,
                'numero_puertos' => $nap->numero_puertos,
                'zona_id' => $nap->zona_id,
                'zona' => [
                    'nombre' => $nap->zona->nombre,
                ],
                'nodo_id' => $nap->nodo_id,
                'nodo' => [
                    'codigo_interno' => $nap->nodo->codigo_interno,
                ],
                'detalle' => $nap->detalle,
                'created_at' => $nap->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $nap->updated_at->format('Y-m-d H:i:s'),
            ],

        ]);
        return redirect()->route('naps.index');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  Nap $nap
     * @return \Illuminate\Http\Response
     */
    public function edit(Nap $nap)
    {
        //return Inertia('Naps/Edit', ['nap' => $nap,]);
        return Inertia::render('Naps/Edit', [
            'nap' => [
                'id' => $nap->id,
                'codigo' => $nap->codigo,
                'latitud' => $nap->latitud,
                'longitud' => $nap->longitud,
                'numero_puertos' => $nap->numero_puertos,
                'zona_id' => $nap->zona_id,
                'nodo_id' => $nap->nodo_id,
                'estado' => $nap->estado,
                'potencia' => $nap->potencia,
                'detalle' => $nap->detalle

            ],
            'zonas' => Zona::all(),
            'nodos' => Nodo::all(),
        ]);
    }
    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\NapRequest  $request
     * @param  Nap $nap
     * @return \Illuminate\Http\Response
     *
     */
    public function update(NapRequest $request,Nap $nap)
    {
        $nap->update($request->validated());
        return redirect()->route('naps.index')->with('success', 'Registro de NAP actualizado con éxito.');
    }
    /**
     * Remove the specified resource from storage.
     * @param Nap $nap
     * @return \Illuminate\Http\Response
     */
    public function destroy(Nap $nap)
    {
        try {
            $nap->delete();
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

        return redirect()->route('naps.index');
    }


    public function export()
    {
        return Excel::download(new NapsExport, 'naps.xlsx');
    }
}




