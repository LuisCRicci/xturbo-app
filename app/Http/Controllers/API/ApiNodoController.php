<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nodo;
use App\Http\Requests\NodoRequest;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\NodoResource;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\NodoCollection;

class ApiNodoController extends Controller
{
    const ITEMS_PER_PAGE = 10;
    public function index(Request $request):JsonResponse
    {
        $nodos = Nodo::latest('id')->paginate(self::ITEMS_PER_PAGE);


        /*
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
        */
        $query = Nodo::query();

        if ($request->filled('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($q) use ($searchTerms) {
                $q->where('nombre', 'like', $searchTerms)
                ->orWhere('codigo_interno', 'like', $searchTerms)
                ->orWhere('inicio_correlativo', 'like', $searchTerms)
                ->orWhere('codigo_correlativo', 'like', $searchTerms)
                ->orWhere('created_at', 'like', $searchTerms)
                ->orWhere('updated_at', 'like', $searchTerms);
            });
        }

        //return response()->json($nodos);
        //return NodoResource::collection($nodos);
       ////// return response()->json(new NodoCollection($nodos));
       if ($nodos->isEmpty()) {
            return response()->json(['message' => 'No hay nodos disponibles.'], 200);
        }

        return response()->json(new NodoCollection($nodos));
    }
    public function store(NodoRequest $request):JsonResponse
    {
        $nodo = Nodo::create($request->validated());
        return response()->json(
            [
                'success' => true,
                //'data'    => $nodo
                'data'    => new NodoResource($nodo)
            ], 201);
    }

    public function show($id):JsonResponse
    {
        $nodo = Nodo::findOrFail($id);
        //return response()->json($nodo , 200);
        return response()->json(new NodoResource($nodo));
    }

    public function update(NodoRequest $request, $id):JsonResponse
    {
        $nodo = Nodo::findOrFail($id);
        $nodo->update($request->validated());
        return response()->json(
            [
                'success' => true,
                //'data'    => $nodo
                'data'    => new NodoResource($nodo)
            ], 200);
    }

    public function destroy($id):JsonResponse
    {
        $nodo = Nodo::findOrFail($id);
        try {
            $nodo->delete();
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

