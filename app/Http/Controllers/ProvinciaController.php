<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Provincia;
use App\Models\Departamento;

class ProvinciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $provincias = Provincia::all();
        return response()->json($provincias);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $provincia = Provincia::with('departamento')->findOrFail($id);

        return response()->json($provincia);
    }

}
