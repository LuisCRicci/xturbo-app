<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Material;
use App\Http\Requests\MaterialRequest;
use Inertia\Inertia;
use App\Exports\MaterialsExport;
use Maatwebsite\Excel\Facades\Excel;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    const ITEMS_PER_PAGE = 10;
    public function index(Request $request)
    {
        // paginacion de materials hasta 8 , iniciar el listado con el ultimo creado o con el ultimo actualizado
        $materials = Material::latest('id')->paginate( self::ITEMS_PER_PAGE);

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $materials = Material::where(function ($query) use ($searchTerms) {
                $query->where('name', 'like', $searchTerms)
                      ->orWhere('unidad_medida', 'like', $searchTerms)
                      ->orWhere('descripcion', 'like', $searchTerms)
                      ->orWhere('precio', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        return inertia('Materials/Index', ['materials' => $materials]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Materials/Create');
    }

    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\MaterialRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(MaterialRequest $request)
    {
        Material::create($request->validated());
        //return Inertia::location(route('materials.index'));
        return redirect()->route('materials.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        return Inertia::render('Materials/Show', [
            'material' =>
            [
                'id' => $material->id,
                'name' => $material->name,
                'unidad_medida' => $material->unidad_medida,
                'descripcion' => $material->descripcion,
                'precio' => $material->precio,
                'created_at' => $material->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $material->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('materials.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Material $material
     * @return \Illuminate\Http\Response
     */
    public function edit(Material $material)
    {
        return Inertia('Materials/Edit', ['material' => $material,]);
    }

    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\MaterialRequest  $request
     * @param  Material $material
     * @return \Illuminate\Http\Response
     */
    public function update(MaterialRequest $request, Material $material)
    {
        $material->update($request->validated());
        return redirect()->route('materials.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Material $material
     * @return \Illuminate\Http\Response
     */
    public function destroy(Material $material)
    {
        try {
            $material->delete();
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
        return redirect()->route('materials.index');
    }

    public function export()
    {
        return Excel::download(new MaterialsExport , 'materials.xlsx');
    }

}
