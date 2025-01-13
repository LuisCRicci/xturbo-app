<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Distrito;
use App\Models\Provincia;
use App\Models\Departamento;

class DistritoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index( )
    {
        $distrito = Distrito::all();
        return response()->json($distrito);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $distrito = Distrito::with('provincia')->findOrFail($id);
        return response()->json($distrito);
    }


}
