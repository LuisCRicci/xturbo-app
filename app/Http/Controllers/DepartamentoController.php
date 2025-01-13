<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Departamento;

class DepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departamentos = Departamento::whereHas('provincias.distritos.zonas')->get();

        return response()->json($departamentos);
    }

    public function getDepartamentosResidencias()
    {
        $departamentos = Departamento::whereHas('provincias.distritos.zonas')->get();
        return response()->json($departamentos);
    }
     public function getDepartamentosZonas()
    {
        $distrito = Departamento::all();
        return response()->json($distrito);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $department = Departamento::findOrFail($id);

        return response()->json($department);
    }



}
