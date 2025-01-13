<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Persona, Plan , Nap , Nodo , Instalacion};
use App\Http\Requests\InstalacionRequest;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InstalacionsExport;
use Illuminate\Support\Facades\DB;
class InstalacionController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    /**
     * Display a listing of the resource.
     * @param Residencia
     * @param Persona
     */
    public function index(Request $request)
    {
        $instalacions = Instalacion::with(['nap', 'plan', 'residencia.persona'])
            ->withCount('tareas')
            ->orderBy('updated_at', 'desc')
            ->paginate(self::ITEMS_PER_PAGE);

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";

            $instalacions = Instalacion::with(['nap', 'plan', 'residencia.persona'])
                ->where(function ($query) use ($searchTerms) {
                    $query->where('cid', 'like', $searchTerms)

                        ->orWhere('telefono_add', 'like', $searchTerms)
                        ->orWhere('costo_adicional', 'like', $searchTerms)
                        ->orWhere('descuento', 'like', $searchTerms)
                        ->orWhere('observacion', 'like', $searchTerms)
                        ->orWhere('fecha_pactada', 'like', $searchTerms)
                        ->orWhere('hora_pactada', 'like', $searchTerms)
                        ->orWhere('distancia_nap', 'like', $searchTerms)
                        ->orWhere('estado_cliente', 'like', $searchTerms)
                        ->orWhereHas('residencia', function ($residenciaQuery) use ($searchTerms) {
                            $residenciaQuery->where('direccion', 'like', $searchTerms);
                        })
                        ->orWhereHas('plan', function ($planQuery) use ($searchTerms) {
                            $planQuery->where('nombre', 'like', $searchTerms);
                        })
                        ->orWhereHas('nap', function ($napQuery) use ($searchTerms) {
                            $napQuery->where('codigo', 'like', $searchTerms)
                            ->orWhere('nodo_id', 'like', $searchTerms);
                        })
                        ->orWhere('created_at', 'like', $searchTerms)
                        ->orWhere('updated_at', 'like', $searchTerms)
                        ->orWhereHas('residencia.persona', function ($personaQuery) use ($searchTerms) {
                            $personaQuery->where('numero_documento', 'like', $searchTerms);
                        });
                })
                ->orWhereHas('residencia', function ($residenciaQuery) use ($searchTerms) {
                    $residenciaQuery->where('direccion', 'like', $searchTerms);
                })
                ->latest('updated_at')->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        // Calcular el número de residencias que no tienen instalaciones asociadas
        $residenciasFaltantes = Residencia::doesntHave('instalacions')->count();

        return Inertia::render('Instalacions/Index', [
            'instalacions' => $instalacions,
            'residencias_faltantes' => $residenciasFaltantes,
        ]);
    }
    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       // Filtrar residencias pendientes que no tienen instalaciones asociadas
        $residencias = Residencia::whereDoesntHave('instalacions') // Agregar esta línea para excluir residencias con instalaciones
        ->orderBy('updated_at', 'desc')
        ->with('persona')
        ->get();

        $personas = Persona::orderBy('id', 'desc')->with('residencias')->get()->all();// Obtener todas las Personas
        $plans = Plan::orderBy('id', 'desc')->get()->all();
        $nodos = Nodo::all();
        $departamentos = Departamento::orderBy('id', 'desc')->get()->all();
        $provincias= Provincia::all();
        $distritos= Distrito::all();
        $zonas = Zona::all();
        $naps = Nap::withCount('activos')->with('nodo')->get();

        //aqui crear la variable para pasar la cantidad de activos relacionados con una nap
        return inertia('Instalacions/Create', [
            'personas' => $personas, // Enviar las personas al componente Create.vue
            'residencias' => $residencias,
            'plans' => $plans,
            'nodos' => $nodos,
            'departamentos' => $departamentos,
            'provincias' => $provincias,
            'distritos' => $distritos,
            'zonas' => $zonas,
            'naps' => $naps,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\InstalacionRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(InstalacionRequest $request)
    {
        Instalacion::create($request->validated());
        return redirect()->route('instalacions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $instalacion = Instalacion::with([
            'residencia.persona',
            'plan',
            'nap'=> function ($query) {$query->withCount('activos'); }
        ])->findOrFail($id);

        // Obtener los nombres de departamento, provincia y distrito
        $departamentoNombre = DB::table('departamentos')->where('id', $instalacion->residencia->departamento)->value('nombre');
        $provinciaNombre = DB::table('provincias')->where('id', $instalacion->residencia->provincia)->value('nombre');
        $distritoNombre = DB::table('distritos')->where('id', $instalacion->residencia->distrito)->value('nombre');

        return Inertia::render('Instalacions/Show', [
            'instalacion' => [
                'id' => $instalacion->id,
                'telefono_add' => $instalacion->telefono_add,
                'cid' => $instalacion->cid,
                'costo_adicional' => $instalacion->costo_adicional,
                'descuento' => $instalacion->descuento,
                'observacion' => $instalacion->observacion,
                'fecha_pactada' => $instalacion->fecha_pactada,
                'hora_pactada' => $instalacion->hora_pactada,
                'distancia_nap' => $instalacion->distancia_nap,
                'tipo_instalacion' => $instalacion->tipo_instalacion,
                'estado_cliente' => $instalacion->estado_cliente,
                'residencia_id' => $instalacion->residencia_id,
                'residencia' => [
                    'departamento' => $departamentoNombre,
                    'provincia' => $provinciaNombre,
                    'distrito' => $distritoNombre,
                    'latitud' => $instalacion->residencia->latitud,
                    'longitud' => $instalacion->residencia->longitud,
                    'zona' => $instalacion->residencia->zona,
                    'direccion' => $instalacion->residencia->direccion,
                    'uri_foto_doc_frente' => $instalacion->residencia->uri_foto_doc_frente,
                    'uri_foto_fachada' => $instalacion->residencia->uri_foto_fachada,
                    'persona' => [
                        'nombre_completo' => optional($instalacion->residencia->persona)->nombre_completo,
                        'telefonop' => optional($instalacion->residencia->persona)->telefonop,
                    ],
                ],
                'plan_id' => $instalacion->plano_id,
                'plan' => [
                    'nombre' => $instalacion->plan->nombre,
                    'estado' => $instalacion->plan->estado,
                    'costo' => $instalacion->plan->costo,
                ],
                'nap_id' => $instalacion->nap_id,
                'nap' => [
                    'codigo' => $instalacion->nap->codigo,
                    'latitudn' => $instalacion->nap->latitud,
                    'longitudn' => $instalacion->nap->longitud,
                    'activos_count' => $instalacion->nap->activos_count ?? 'er',
                    'numero_puertos' => $instalacion->nap->numero_puertos,
                    'nodo'=>[
                        'nombre' => $instalacion->nap->nodo->nombre,
                        'codigo_interno' => $instalacion->nap->nodo->codigo_interno,
                    ],
                ],
                'created_at' => $instalacion->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $instalacion->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('instalacions.index');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  Instalacion $instalacion
     * @param  Persona $persona
     * @param  Residencia $residencia
     * @return \Illuminate\Http\Response
     */
    public function edit(Instalacion $instalacion)
    {
        $data = [
            'instalacion' => $instalacion,
            'residencias' => Residencia::orderBy('updated_at', 'desc')->with('persona')->get(),
            'nodos' => Nodo::all(),
            'departamentos' => Departamento::orderBy('id', 'desc')->get()->all(),
            'provincias' => Provincia::all(),
            'distritos' => Distrito::all(),
            'plans' => Plan::orderBy('id', 'desc')->get()->all(),
            'zonas' => Zona::all(),
            'personas' => Persona::orderBy('id', 'desc')->get()->all(),
            'naps' => Nap::withCount('activos')->get(),
        ];
        return inertia('Instalacions/Edit', $data);
    }

    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\InstalacionRequest  $request
     * @param  Instalacion $instalacion
     * @return \Illuminate\Http\Response
     */
    public function update(InstalacionRequest $request, Instalacion $instalacion)
    {
        $instalacion->update($request->validated());

        return redirect()->route('instalacions.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Instalacion $instalacion
     * @return \Illuminate\Http\Response
     */
    public function destroy(Instalacion $instalacion)
    {
        try {
            // Verificar si existen registros relacionados en la tabla tareas
            $relatedTasks = $instalacion->tareas()->count();

            if ($relatedTasks > 0) {
                return redirect()->back()->withErrors([
                    'message' => "No se puede eliminar el registro porque está relacionado con {$relatedTasks} tarea(s).",
                ]);
            }

            // Proceder con la eliminación si no hay registros relacionados
            $instalacion->delete();
        } catch (\Illuminate\Database\QueryException $e) {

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
        return redirect()->route('instalacions.index');
    }

    public function getNextCorrelativo($nodo_id)
    {
        $node = Nodo::findOrFail($nodo_id);
        $currentCorrelativo = $node->codigo_correlativo;
        $nextCorrelativo = $currentCorrelativo + 1;
        $node->codigo_correlativo = $nextCorrelativo;
        $node->save();
        return $nextCorrelativo;
    }

    public function export()
    {
        return Excel::download(new InstalacionsExport, 'instalacions.xlsx');
    }

}
