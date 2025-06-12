<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Medio_Venta, Persona, Plan};
use App\Http\Requests\ResidenciaRequest;
use Illuminate\Support\Facades\Storage;
use App\Exports\ResidenciasExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class ApiResidenciaController extends Controller
{
    const ITEMS_PER_PAGE = 100;

    public function index(Request $request)
    {
        $query = Residencia::with(['persona', 'medio_venta', 'instalacions.plan', 'instalacions.nap'])->latest('updated_at');

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($query) use ($searchTerms) {
                $query->where('zona', 'like', $searchTerms)
                    ->orWhere('direccion', 'like', $searchTerms)
                    ->orWhereHas('persona', fn($subQuery) => $subQuery->where('nombre_completo', 'like', $searchTerms));
            });
        }

        return response()->json($query->paginate(self::ITEMS_PER_PAGE));
    }

    public function store(ResidenciaRequest $request)
    {
        $data = $request->validated();
        foreach (['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store('fotos', 'public');
            }
        }
        $residencia = Residencia::create($data);
        return response()->json($residencia, 201);
    }

    public function show($id)
    {
        $residencia = Residencia::with(['persona', 'medio_venta', 'instalacions'])->findOrFail($id);
        return response()->json($residencia);
    }

    public function update(Request $request, Residencia $residencia)
    {
        $data = $request->except(['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada']);
        foreach (['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada'] as $field) {
            if ($request->hasFile($field)) {
                Storage::disk('public')->delete($residencia->$field);
                $data[$field] = $request->file($field)->store('fotos', 'public');
            }
        }
        $residencia->update($data);
        return response()->json($residencia);
    }

    public function destroy(Residencia $residencia)
    {
        foreach (['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada'] as $field) {
            Storage::disk('public')->delete($residencia->$field);
        }
        $residencia->delete();
        return response()->json(['message' => 'Residencia eliminada correctamente']);
    }

    public function export()
    {
        return Excel::download(new ResidenciasExport, 'residencias.xlsx');
    }
}
