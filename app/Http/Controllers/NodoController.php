<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Nodo;
use App\Http\Requests\NodoRequest;
use Inertia\Inertia;
use App\Exports\NodosExport;
use Maatwebsite\Excel\Facades\Excel;

class NodoController extends Controller
{
    const ITEMS_PER_PAGE = 8;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $nodos = Nodo::latest('id')->paginate( self::ITEMS_PER_PAGE);
        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $nodos = Nodo::where(function ($query) use ($searchTerms) {
                $query->where('nombre', 'like', $searchTerms)
                      ->orWhere('codigo_interno', 'like', $searchTerms)
                      ->orWhere('inicio_correlativo', 'like', $searchTerms)
                      ->orWhere('codigo_correlativo', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->latest('id')->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        return inertia('Nodos/Index', ['nodos' => $nodos]);
    }
        /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Nodos/Create');
    }

    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\NodoRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(NodoRequest $request)
    {
        Nodo::create($request->validated());
        return redirect()->route('nodos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $nodo = Nodo::findOrFail($id);
        return Inertia::render('Nodos/Show', [
            'nodo' =>
            [
                'id' => $nodo->id,
                'nombre' => $nodo->nombre,
                'codigo_interno' => $nodo->codigo_interno,
                'codigo_correlativo' => $nodo->codigo_correlativo,
                'inicio_correlativo' => $nodo->inicio_correlativo,
                'created_at' => $nodo->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $nodo->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('nodos.index');
    }

    /**
     * Show the form for editing the specified resource.
     * @param  Nodo $nodo
     * @return \Illuminate\Http\Response
     *
     */
    public function edit(Nodo $nodo)
    {
        return Inertia('Nodos/Edit', ['nodo' => $nodo,]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\NodoRequest  $request
     * @param  Nodo $nodo
     * @return \Illuminate\Http\Response
     *
     */
    public function update(NodoRequest $request,Nodo $nodo)
    {
        $nodo->update($request->validated());
        return redirect()->route('nodos.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Nodo $nodo
     * @return \Illuminate\Http\Response
     */
    public function destroy(Nodo $nodo)
    {
        try {
            $nodo->delete();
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
        return redirect()->route('nodos.index');
    }

    public function export()
    {
        return Excel::download(new NodosExport, 'nodos.xlsx');
    }

}



