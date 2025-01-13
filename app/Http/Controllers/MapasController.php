<?php
namespace App\Http\Controllers;
use App\Models\{Residencia, Nap };
use Inertia\Inertia;
class MapasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $casas = Residencia::with(['instalacions.nap','persona'])->get();
        $puntos = Nap::with(['zona'])->withCount('activos')->get();
        return Inertia::render('Mapas/Index', [
            'puntos' => $puntos,
            'casas' => $casas
        ]);
    }
}
