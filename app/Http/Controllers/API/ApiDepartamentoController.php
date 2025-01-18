<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use App\Http\Resources\DepartamentoResource;
use Illuminate\Http\Request;

class ApiDepartamentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$departments = Departamento::all();
        //return response()->json($departments);

        return DepartamentoResource::collection(Departamento::all());
    }
}
