<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Encargado;
use App\Http\Requests\EncargadoRequest;
use Inertia\Inertia;
use App\Exports\EncargadosExport;
use Maatwebsite\Excel\Facades\Excel;
class EncargadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    const ITEMS_PER_PAGE = 8;
    public function index(Request $request)
    {
        $encargados = Encargado::latest('id')->paginate( self::ITEMS_PER_PAGE);
        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $encargados = Encargado::where(function ($query) use ($searchTerms) {
                $query->where('name', 'like', $searchTerms)
                      ->orWhere('codigo', 'like', $searchTerms)
                      ->orWhere('contacto_cel', 'like', $searchTerms)
                      ->orWhere('estado', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        return inertia('Encargados/Index', ['encargados' => $encargados]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Encargados/Create');
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\EncargadoRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(EncargadoRequest $request)
    {
        Encargado::create($request->validated());
        return redirect()->route('encargados.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $encargado = Encargado::findOrFail($id);

        return Inertia::render('Encargados/Show', [
            'encargado' =>
            [
                'id' => $encargado->id,
                'name' => $encargado->name,
                'codigo' => $encargado->codigo,
                'estado' => $encargado->estado,
                'contacto_cel' => $encargado->contacto_cel,
                'created_at' => $encargado->created_at ->format('Y-m-d H:i:s'),
                'updated_at' => $encargado->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('encargados.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Encargado $encargado
     * @return \Illuminate\Http\Response
     */
    public function edit(Encargado $encargado)
    {
        return Inertia('Encargados/Edit', ['encargado' => $encargado,]);
    }
    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\EncargadoRequest  $request
     * @param  Encargado $encargado
     * @return \Illuminate\Http\Response
     */
    public function update(EncargadoRequest $request, Encargado $encargado)
    {
        $encargado->update($request->validated());
        return redirect()->route('encargados.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param Encargado $encargado
     * @return \Illuminate\Http\Response
     */
    public function destroy(Encargado $encargado)
    {
        $encargado->delete();
        return redirect()->route('encargados.index');
    }

    public function export()
    {
        return Excel::download(new EncargadosExport, 'encargados.xlsx');
    }
}
