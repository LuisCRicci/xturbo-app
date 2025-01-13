<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;

use Inertia\Response;
use App\Http\Requests\PersonaRequest;
use Inertia\Inertia;
use App\Exports\PersonasExport;
use Maatwebsite\Excel\Facades\Excel;

class PersonaController extends Controller
{

    const ITEMS_PER_PAGE = 100;

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Persona::query(); // Inicia la consulta sin paginación

        // Aplica conteo de residencias
        $query->withCount('residencias');

        // Ordenamiento por fecha de actualización
        $query->latest('updated_at','desc');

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

        $personas = $query->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));

        return inertia('Personas/Index', ['personas' => $personas]);
    }

    /**
     * Show the form for creating a new resource.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        /*$plans = Plan::orderBy('id', 'desc')->get()->all(); // Obtener todas los planes

        return inertia('Personas/Create', [

            'plans' => $plans,
        ]);*/

        return inertia('Personas/Create');
    }

    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\PersonaRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(PersonaRequest $request)
    {
        Persona::create($request->validated());
        return redirect()->route('personas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);

        return Inertia::render('Personas/Show', [
            'persona' =>
            [
                'id' => $persona->id,
                'estado_cliente' => $persona->estado_cliente,
                'tipo_documento' => $persona->tipo_documento,
                'numero_documento' => $persona->numero_documento,
                'nombre_completo' => $persona->nombre_completo,
                'representante' => $persona->representante,
                'nacionalidad' => $persona->nacionalidad,
                'telefonop' => $persona->telefonop,
                'email' => $persona->email,
                'created_at' => $persona->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $persona->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('personas.index');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  Persona $persona
     * @return \Illuminate\Http\Response
     */
    public function edit(Persona $persona)
    {

        return inertia::render('Personas/Edit', [
            'persona' => $persona,
        ]);

        //return Inertia('Personas/Edit', ['persona' => $persona,]);
    }

    /**
     * Update the specified resource in storage.
     * @param  App\Http\Request\PersonaRequest $request
     * @param  Persona $persona
     * @return \Illuminate\Http\Response
     */
    public function update(PersonaRequest $request, Persona $persona)
    {
        $persona->update($request->validated());

        return redirect()->route('personas.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param  Persona $persona
     * @return \Illuminate\Http\Response
     */
    public function destroy(Persona $persona)
    {

        try {
            $persona->delete();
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

        return redirect()->route('personas.index');
    }

    public function export()
    {
        return Excel::download(new PersonasExport, 'personas.xlsx');
    }
}



