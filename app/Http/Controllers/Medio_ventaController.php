<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Medio_Venta;
use App\Http\Requests\Medio_ventaRequest;
use Inertia\Inertia;
use App\Exports\MedioVentasExport;
use Maatwebsite\Excel\Facades\Excel;

class Medio_ventaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    const ITEMS_PER_PAGE = 8;
    public function index(Request $request)
    {
        $medio_ventas = Medio_Venta::latest('id')->paginate( self::ITEMS_PER_PAGE);
        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $medio_ventas = Medio_Venta::where(function ($query) use ($searchTerms) {
                $query->where('nombre', 'like', $searchTerms)
                      ->orWhere('codigo', 'like', $searchTerms)
                      ->orWhere('estado', 'like', $searchTerms)
                      ->orWhere('contacto_cel', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        return inertia('Medio_ventas/Index', ['medio_ventas' => $medio_ventas]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Medio_ventas/Create');
    }
    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\Medio_ventaRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(Medio_ventaRequest $request)
    {
        Medio_Venta::create($request->validated());
        return redirect()->route('medio_ventas.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $medio_venta = Medio_Venta::findOrFail($id);

        return Inertia::render('Medio_ventas/Show', [
            'medio_venta' =>
            [
                'id' => $medio_venta->id,
                'nombre' => $medio_venta->nombre,
                'codigo' => $medio_venta->codigo,
                'estado' => $medio_venta->estado,
                'contacto_cel' => $medio_venta->contacto_cel,
                'created_at' => $medio_venta->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $medio_venta->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('medio_ventas.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Medio_Venta $medio_venta
     * @return \Illuminate\Http\Response
     */
    public function edit(Medio_Venta $medio_venta)
    {
        return Inertia('Medio_ventas/Edit', ['medio_venta' => $medio_venta]);
    }
    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\Medio_ventaRequest  $request
     * @param  Medio_Venta $medio_venta
     * @return \Illuminate\Http\Response
     */
    public function update(Medio_ventaRequest $request, Medio_Venta $medio_venta)
    {
        $medio_venta->update($request->validated());

        return redirect()->route('medio_ventas.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param Medio_Venta $medio_venta
     * @return \Illuminate\Http\Response
     */
    public function destroy(Medio_Venta $medio_venta)
    {
        try {
            $medio_venta->delete();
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
        return redirect()->route('medio_ventas.index');
    }
    public function export()
    {
        return Excel::download(new MedioVentasExport, 'medio_ventas.xlsx');
    }
}
