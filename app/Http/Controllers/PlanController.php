<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Http\Requests\PlanRequest;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PlansExport;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    const ITEMS_PER_PAGE = 10;
    public function index(Request $request)
    {

        // paginacion de plans hasta 8 , iniciar el listado con el ultimo creado o con el ultimo actualizado
        $plans = Plan::latest('id')->paginate( self::ITEMS_PER_PAGE);

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $plans = Plan::where(function ($query) use ($searchTerms) {
                $query->where('nombre', 'like', $searchTerms)

                      ->orWhere('costo', 'like', $searchTerms)
                      ->orWhere('descuento', 'like', $searchTerms)
                      ->orWhere('estado', 'like', $searchTerms)
                      ->orWhere('detalle', 'like', $searchTerms);
            })->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));
        }
        return inertia('Plans/Index', ['plans' => $plans]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Plans/Create');
    }

    /**
     * Store a newly created resource in storage.
     * @param App\Http\Request\PlanRequest
     * @return  \Illuminate\Http\Response
     */
    public function store(PlanRequest $request)
    {
        Plan::create($request->validated());
        return redirect()->route('plans.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);
        return Inertia::render('Plans/Show', [
            'plan' =>
            [
                'id' => $plan->id,
                'nombre' => $plan->nombre,
                'costo' => $plan->costo,
                'descuento' => $plan->descuento,
                'estado' => $plan->estado,
                'detalle' => $plan->detalle,
                'created_at' => $plan->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $plan->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
        return redirect()->route('plans.index');
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Plan $plan
     * @return \Illuminate\Http\Response
     */
    public function edit(Plan $plan)
    {
        return Inertia('Plans/Edit', ['plan' => $plan,]);
    }

    /**
     * Update the specified resource in storage.
     * @param  App\Http\Requests\PlanRequest  $request
     * @param  Plan $plan
     * @return \Illuminate\Http\Response
     */
    public function update(PlanRequest $request, Plan $plan)
    {
        $plan->update($request->validated());
        return redirect()->route('plans.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Plan $plan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Plan $plan)
    {
        try {
            $plan->delete();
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
        return redirect()->route('plans.index');
    }
    public function export()
    {
        return Excel::download(new PlansExport, 'plans.xlsx');
    }
}



