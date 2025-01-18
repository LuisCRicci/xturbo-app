<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Plan;
use App\Http\Requests\PlanRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\PlanResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PlanCollection;


class ApiPlanController extends Controller
{
    const ITEMS_PER_PAGE = 10;

    public function index(Request $request): JsonResponse
    {
        // Paginación de planes hasta 8, iniciar el listado con el último creado o con el último actualizado
        $plans = Plan::latest('id')->paginate(self::ITEMS_PER_PAGE);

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
        return response()->json(new PlanCollection($plans));
    }

    public function store(PlanRequest $request):JsonResponse
    {
        $plan = Plan::create($request->validated());
        return response()->json(
            [
                'success' => true,
                //'data'    => $plan
                'data'    => new PlanResource($plan)
            ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        return response()->json(new PlanResource($plan));
    }

    public function update(PlanRequest $request, $id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        $plan->update($request->validated());
        return response()->json(
            [
                'success' => true,
                'data'    => new PlanResource($plan)
            ], 200);
    }

    public function destroy($id): JsonResponse
    {
        $plan = Plan::findOrFail($id);
        try {
            $plan->delete();
            return response()->json(['success' => true], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            $errorCode = $e->errorInfo[1];
            if ($errorCode == 1451) {
                return response()->json([
                    'message' => "No se puede eliminar el registro debido a una restricción de clave foránea."
                ], 409);
            }
            return response()->json([
                'message' => "Error al eliminar el registro: " . $e->getMessage()
            ], 500);
        }
    }
}

