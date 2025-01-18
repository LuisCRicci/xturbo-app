<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Distrito;
use App\Http\Resources\DistritoResource;

class ApiDistritoController extends Controller
{
    public function index()
    {
        return DistritoResource::collection(Distrito::all());
    }
}
