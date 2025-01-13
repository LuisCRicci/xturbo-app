<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Models\{Tarea, Encargado, Encargado_Tarea, Activo, Residencia, Persona, Instalacion};
use App\Http\Requests\TareaRequest;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TareasExport;
use Illuminate\Support\Facades\DB;
class TareaController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    public function index(Request $request){
        $withRelations = ['instalacion.nap','instalacion', 'instalacion.residencia.persona','instalacion.residencia', 'material_tareas.material', 'encargado_tareas.encargado'];

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $tareas = Tarea::with($withRelations)
                ->where(function ($query) use ($searchTerms) {
                    $query->where('estado', 'like', $searchTerms)
                          ->orWhere('prioridad', 'like', $searchTerms)
                          ->orWhere('fecha_inicio', 'like', $searchTerms)
                          ->orWhere('hora_inicio', 'like', $searchTerms)
                          ->orWhere('fecha_fin', 'like', $searchTerms)
                          ->orWhere('hora_fin', 'like', $searchTerms)
                          ->orWhere('observaciones', 'like', $searchTerms)
                          ->orWhere('instalacion_id', 'like', $searchTerms)
                          ->orWhere('respuesta_cliente', 'like', $searchTerms)
                          ->orWhere('created_at', 'like', $searchTerms)
                          ->orWhere('updated_at', 'like', $searchTerms)
                          ->orWhereHas('instalacion.residencia.persona', function ($personaQuery) use ($searchTerms) {
                            $personaQuery->where('nombre_completo', 'like', $searchTerms);
                        });;
                })
                ->orWhereHas('instalacion', function ($instalacionQuery) use ($searchTerms) {
                    $instalacionQuery->where('cid', 'like', $searchTerms);
                })
                ->orWhereHas('instalacion.nap', function ($napQuery) use ($searchTerms) {
                    $napQuery->where('codigo', 'like', $searchTerms);
                })
                ->latest('updated_at')->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        } else {
            $tareas = Tarea::with($withRelations)
                ->latest('updated_at')
                ->paginate(self::ITEMS_PER_PAGE);
        }

        //cada tarea incluye sus encargados relacionados
        foreach ($tareas as $tarea) {
            $tarea->load('encargado_tareas.encargado');
        }

        // Calcular el número de residencias que no tienen instalaciones asociadas
        $Instalaciones_faltantes = Instalacion::doesntHave('tareas')->count();
        return inertia('Tareas/Index', [
            'tareas' => $tareas,
            'instalaciones_faltantes' => $Instalaciones_faltantes
        ]);
    }
    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //$instalacions = Instalacion::with( ['residencia.persona', 'nap' , 'plan'])->where('estado_cliente', '=', 'NUEVO')->orderBy('id', 'desc')->get(); // Obtener las Instalacions junto con sus residencias
        //$instalacions = Instalacion::whereDoesntHave('tareas')->with(['residencia.persona', 'nap' , 'plan'])->where('estado_cliente', '=', 'NUEVO')->orderBy('id', 'desc')->get(); // Obtener las Instalacions junto con sus residencias
        $encargados = Encargado::where('estado', '=', 'ACTIVO')->orderBy('id', 'desc')->get();

        $instalacions = Instalacion::where(function($query) {
            $query->whereDoesntHave('tareas'); // Instalaciones sin tareas
        })->orWhereHas('tareas', function($query) {
            $query->whereRaw("tareas.updated_at <= (select updated_at from instalacions where instalacions.id = tareas.instalacion_id)");
        })->where('estado_cliente', '=', 'REACTIVACION')
        ->with(['residencia.persona', 'nap' , 'plan'])
        ->orderBy('id', 'desc')
        ->get();

        // Obtener nombres de departamento, provincia y distrito para cada residencia
    foreach ($instalacions as $instalacion) {
        if ($instalacion->residencia) {
            $residencia = $instalacion->residencia;
            $residencia->departamento_nombre = DB::table('departamentos')->where('id', $residencia->departamento)->value('nombre');
            $residencia->provincia_nombre = DB::table('provincias')->where('id', $residencia->provincia)->value('nombre');
            $residencia->distrito_nombre = DB::table('distritos')->where('id', $residencia->distrito)->value('nombre');
        }
    }
        $residencias = Residencia::orderBy('id', 'desc')->get();
        $personas = Persona::orderBy('id', 'desc')->get();
        return inertia('Tareas/Create', [
            'residencias' => $residencias,
            'instalacions' => $instalacions,
            'personas' => $personas,
            'encargados' => $encargados
        ]);
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Requests\TareaRequest $request
     * @return  \Illuminate\Http\Response
     */
    public function store(TareaRequest $request)
    {
         // Crear la tarea utilizando los datos validados desde el request
        $tarea = Tarea::create($request->validated());

        // Verificar si se proporcionaron IDs de encargados en el request
        if ($request->has('encargados') && count($request->input('encargados'))) {
            // Recorrer cada ID de encargado proporcionado
            foreach ($request->input('encargados') as $encargado_id) {
                // Crear una nueva relación entre la tarea y el encargado en la tabla pivote 'encargado_tarea'
                $tarea->encargado_tareas()->create([
                    'encargado_id' => $encargado_id,
                ]);
            }
        }
        // Redireccionar con un mensaje de éxito después de crear la tarea y asignar los encargados
        return redirect()->route('tareas.index')->with('success', 'Tarea creada exitosamente, junto con los encargados asignados.');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $tarea = Tarea::with([
            'instalacion.residencia.persona',
            'encargado_tareas.encargado',
            'instalacion.nap' => function ($query) {$query->withCount('activos');  },
            'instalacion.plan'])->findOrFail($id);
        $departamentoNombre = null;
        $provinciaNombre = null;
        $distritoNombre = null;
        if ($tarea->instalacion && $tarea->instalacion->residencia) {
            $departamentoNombre = DB::table('departamentos')->where('id', $tarea->instalacion->residencia->departamento)->value('nombre');
            $provinciaNombre = DB::table('provincias')->where('id', $tarea->instalacion->residencia->provincia)->value('nombre');
            $distritoNombre = DB::table('distritos')->where('id', $tarea->instalacion->residencia->distrito)->value('nombre');
        }
        return Inertia::render('Tareas/Show', [
            'tarea' =>
            [
                'id' => $tarea->id,
                'estado' => $tarea->estado,
                'prioridad' => $tarea->prioridad,
                'fecha_inicio' => $tarea->fecha_inicio,
                'hora_inicio' => $tarea->hora_inicio,
                'fecha_fin' => $tarea->fecha_fin,
                'hora_fin' => $tarea->hora_fin,
                'observaciones' => $tarea->observaciones,
                'respuesta_cliente' => $tarea->respuesta_cliente,
                'instalacion_id' => $tarea->instalacion_id,
                'instalacion'  => $tarea->instalacion ?
                [
                    'estado_cliente' => $tarea->instalacion->estado_cliente,
                    'distancia_nap' => $tarea->instalacion->distancia_nap,
                    'telefono_add' => $tarea->instalacion->telefono_add,
                    'fecha_pactada' => $tarea->instalacion->fecha_pactada,
                    'hora_pactada' => $tarea->instalacion->hora_pactada,
                    'cid' => $tarea->instalacion->cid,
                    'nap_id' => $tarea->instalacion->nap_id,
                    'nap' => [
                        'codigo' => $tarea->instalacion->nap->codigo,
                        'latitudn' => $tarea->instalacion->nap->latitud, // USAR EN EL MAPA
                        'longitudn' => $tarea->instalacion->nap->longitud, // USAR EN EL MAPA
                        'numero_puertos' => $tarea->instalacion->nap->numero_puertos,
                        'codigo' => $tarea->instalacion->nap->codigo,
                        'activos_count' => $tarea->instalacion->nap->activos_count ?? 0, // Asegura un valor predeterminado si no hay activos
                    ],
                    'plan_id' => $tarea->instalacion->plan_id,
                    'plan' => [
                        'nombre' => $tarea->instalacion->plan->nombre,
                        'costo' => $tarea->instalacion->plan->costo,
                    ],
                    'residencia'=>[
                        'departamento' => $departamentoNombre,
                        'provincia' => $provinciaNombre,
                        'distrito' => $distritoNombre,
                        'direccion' => $tarea->instalacion->residencia->direccion,
                        'referencia' => $tarea->instalacion->residencia->referencia,
                        'zona' => $tarea->instalacion->residencia->zona,
                        'latitud' => $tarea->instalacion->residencia->latitud,  // USAR EN EL MAPA
                        'longitud' => $tarea->instalacion->residencia->longitud, // USAR EN EL MAPA
                        'uri_foto_doc_frente' => $tarea->instalacion->residencia->uri_foto_doc_frente,
                        'uri_foto_doc_dorso' => $tarea->instalacion->residencia->uri_foto_doc_dorso,
                        'uri_foto_recibo' => $tarea->instalacion->residencia->uri_foto_recibo,
                        'uri_foto_fachada' => $tarea->instalacion->residencia->uri_foto_fachada,
                        'persona'=> [
                            'nombre_completo' => $tarea->instalacion->residencia->persona->nombre_completo,
                            'telefonop' => $tarea->instalacion->residencia->persona->telefonop,
                        ]
                    ]
                ]: null,
                'encargado_tareas' => $tarea->encargado_tareas->map(function ($encargado_tarea) {
                    return [
                        'id' => $encargado_tarea->id,
                        'tarea_id'=> $encargado_tarea->tarea_id,
                        'encargado_id'=> $encargado_tarea->encargado_id,
                        'encargado' => [
                            'id' => $encargado_tarea->encargado->id,
                            'name' => $encargado_tarea->encargado->name,
                            'estado'=>$encargado_tarea->encargado->estado,
                        ],
                    ];
                }),
                'created_at' => $tarea->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $tarea->updated_at->format('Y-m-d H:i:s'),
            ],
            'encargados' => Encargado::where('estado', '=', 'ACTIVO')->orderBy('id', 'desc')->get()->map(function ($encargado) {
                return [
                    'id' => $encargado->id,
                    'name' => $encargado->name,
                    'estado' => $encargado->estado,
                ];
            }),
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Tarea $tarea
     * @param  Residencia $residencia
     * @param  Instalacion $instalacion
     * @return \Illuminate\Http\Response
     */
    public function edit(Tarea $tarea)
    {
        $tarea->load('instalacion.residencia.persona', 'instalacion.plan', 'instalacion.nap');
        $departamentoNombre = null;
        $provinciaNombre = null;
        $distritoNombre = null;

        if ($tarea->instalacion && $tarea->instalacion->residencia) {
            $departamentoNombre = DB::table('departamentos')->where('id', $tarea->instalacion->residencia->departamento)->value('nombre');
            $provinciaNombre = DB::table('provincias')->where('id', $tarea->instalacion->residencia->provincia)->value('nombre');
            $distritoNombre = DB::table('distritos')->where('id', $tarea->instalacion->residencia->distrito)->value('nombre');
        }
        $data = [
            'tarea' => $tarea,
            'instalacions' => Instalacion::with('residencia.persona', 'plan', 'nap')->orderBy('id', 'desc')->get()->all(),
            'personas' => Persona::orderBy('id', 'desc')->get()->all(),
            'residencias' => Residencia::orderBy('id', 'desc')->get()->all(),
            'encargados' => Encargado::where('estado', '=', 'ACTIVO')->orderBy('id', 'desc')->get()->all(),
            'encargado_tareas' => $tarea->encargado_tareas->pluck('encargado_id')->all(),
            'departamentoNombre' => $departamentoNombre,
            'provinciaNombre' => $provinciaNombre,
            'distritoNombre' => $distritoNombre,
        ];
        return inertia('Tareas/Edit', $data);
    }

    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\TareaRequest  $request
     * @param  Tarea $tarea
     * @return \Illuminate\Http\Response
     */
    public function update(TareaRequest $request, Tarea $tarea)
    {
        // Cargar la relación de instalación para obtener el cid
        $tarea->load('instalacion');
        // Actualizar el estado_cliente de la instalacion según el estado de la tarea
        if ($tarea->instalacion && $request->input('estado')) {
            if ($request->input('estado') === 'TERMINADA') {
                $tarea->instalacion->update(['estado_cliente' => 'ACTIVO']);
            } elseif ($request->input('estado') === 'DECLINADA') {
                $tarea->instalacion->update(['estado_cliente' => 'INACTIVO']);
            }
        }
        // Verificar si el estado es 'TERMINADA' y si el CID no existe en la tabla activos
        if ($request->input('estado') === 'TERMINADA') {
            $instalacion = $tarea->instalacion;
            if ($instalacion) {
                $cid = $instalacion->cid;
                $activoExiste = Activo::where('cid', $cid)->exists();

                if (!$activoExiste) {
                    return redirect()->back()->withErrors(['estado' => 'La tarea culminará cuando el CID sea asignado en la lista de puertos activos y asignado en el puerto correspondiente. Puedes dirigirte a Activos/Puertos, opcionalmente puedes actualizar el estado del registro actual a EN PROCESO.']);
                }
            }
        }
        // Actualizar la tarea
        $tarea->update($request->validated());
        $tarea->encargado_tareas()->delete();

        if ($request->filled('encargados')) {
            foreach ($request->input('encargados') as $encargado_id) {
                Encargado_Tarea::create([
                    'tarea_id' => $tarea->id,
                    'encargado_id' => $encargado_id,
                ]);
            }
        }
        return redirect()->route('tareas.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param Tarea $tarea
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tarea $tarea)
    {
        try {
            $tarea->delete();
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
        return redirect()->route('tareas.index');
    }
    public function export()
    {
        return Excel::download(new TareasExport, 'tareas.xlsx');
    }
}
