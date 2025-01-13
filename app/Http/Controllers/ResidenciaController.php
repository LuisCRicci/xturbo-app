<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Medio_Venta, Persona, Plan};
use App\Http\Requests\ResidenciaRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use App\Exports\ResidenciasExport;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
class ResidenciaController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Residencia::with(['persona', 'medio_venta', 'instalacions.plan', 'instalacions.nap'])->latest('updated_at');

        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $query->where(function ($query) use ($searchTerms) {
                $query->where('zona', 'like', $searchTerms)
                    ->orWhere('departamento', 'like', $searchTerms)
                    ->orWhere('provincia', 'like', $searchTerms)
                    ->orWhere('distrito', 'like', $searchTerms)
                    ->orWhere('direccion', 'like', $searchTerms)
                    ->orWhere('referencia', 'like', $searchTerms)
                    ->orWhere('tipo', 'like', $searchTerms)
                    ->orWhere('detalle_plan', 'like', $searchTerms)
                    ->orWhereHas('persona', function ($subQuery) use ($searchTerms) {
                        $subQuery->where('nombre_completo', 'like', $searchTerms)
                                ->orWhere('numero_documento', 'like', $searchTerms);
                    })
                    ->orWhereHas('medio_venta', function ($subQuery) use ($searchTerms) {
                        $subQuery->where('nombre', 'like', $searchTerms);
                    })
                    ->orWhereHas('instalacions', function ($subQuery) use ($searchTerms) {
                        $subQuery->where('cid', 'like', $searchTerms);
                    });
            });
        }
        // Calcular el número de residencias que no tienen instalaciones asociadas
        $PersonasSinResidencia = Persona::doesntHave('residencias')->count();
        // Obtener datos de `persona` y `medio_ventas`
        $personas = Persona::all(); // o el método que necesites para obtener `persona`
        $medioVentas = Medio_Venta::all(); // o el método que necesites para obtener `medio_ventas`
        $residencias = $query->paginate(self::ITEMS_PER_PAGE)->appends($request->except('page'));

        return Inertia::render('Residencias/Index', [
            'residencias' => $residencias,
            'personasSinResidencia' => $PersonasSinResidencia,
            'personas' => $personas, // Asegúrate de que el nombre coincide con el prop en el componente
            'medio_ventas' => $medioVentas, // Asegúrate de que el nombre coincide con el prop en el componente
        ]);
    }
    /**
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'personas' => Persona::whereDoesntHave('residencias')->get()->all(),
            'medio_ventas' => Medio_Venta::orderBy('id', 'desc')->get()->all(),
            'plans' => Plan::orderBy('id', 'desc')->get()->all(),
            'departamentos' => Departamento::orderBy('id', 'asc')->get()->all(),
            'provincias' => Provincia::all(),
            'distritos' => Distrito::all(),
            'zonas' => Zona::all(),
        ];
        return inertia('Residencias/Create', $data);
    }
    /**
     */
    public function store(ResidenciaRequest $request)
    {
        $data = $request->validated();

            foreach ([
                'uri_foto_doc_frente',
                'uri_foto_doc_dorso',
                'uri_foto_recibo',
                'uri_foto_fachada'

             ] as $field) {
                if ($request->hasFile($field)) {
                    $originalName = $request->file($field)->getClientOriginalName();
                    $uniqueName =time(). '_' .$originalName;

                    // Almacenar el archivo con el nombre modificado
                    $data[$field] = $request->file($field)->storeAs("fotos", $uniqueName, 'public');

                    //$data[$field] = $request->file($field)->storeAs("fotos/{$userId}", $uniqueName, 'public');
                    }
            }
        Residencia::create($data);
        return redirect()->route('residencias.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $residencia = Residencia::with(['medio_venta','persona', 'instalacions'])->findOrFail($id);
        $departamentoNombre = DB::table('departamentos')->where('id', $residencia->departamento)->value('nombre');
        $provinciaNombre = DB::table('provincias')->where('id', $residencia->provincia)->value('nombre');
        $distritoNombre = DB::table('distritos')->where('id', $residencia->distrito)->value('nombre');
        return Inertia::render('Residencias/Show', [
            //'residencia' => $residencia->toArray(),
            'residencia' => [
                'departamento' => $departamentoNombre,
                'provincia' => $provinciaNombre,
                'distrito' => $distritoNombre,
                'zona' => $residencia->zona,
                'direccion' => $residencia->direccion,
                'referencia' => $residencia->referencia,
                'tipo' => $residencia->tipo,
                'detalle_plan' => $residencia->detalle_plan,
                'latitud' => $residencia->latitud,
                'longitud' => $residencia->longitud,
                'uri_foto_doc_frente' => $residencia->uri_foto_doc_frente,
                'uri_foto_doc_dorso' => $residencia->uri_foto_doc_dorso,
                'uri_foto_recibo' => $residencia->uri_foto_recibo,
                'uri_foto_fachada' => $residencia->uri_foto_fachada,
                'created_at' => $residencia->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $residencia->updated_at->format('Y-m-d H:i:s'),
                'persona_id' => $residencia->persona_id,
                'persona' => [
                    'nombre_completo' => optional($residencia->persona)->nombre_completo,
                    'telefonop' => optional($residencia->persona)->telefonop,
                    'numero_documento' => optional($residencia->persona)->numero_documento,],
                'medio_venta_id' => $residencia->medio_venta_id,
                'medio_venta' => [ 'nombre' => optional($residencia->medio_venta)->nombre,],
                'instalacions' => $residencia->instalacions->map(function ($instalacion) {
                return [
                            'id' => $instalacion->id,
                            'cid' => $instalacion->cid,
                        ];
                }),
            ]
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     * @param  Residencia  $residencia
     * @return \Illuminate\Http\Response
     */
    public function edit(Residencia  $residencia)
    {
        $data = [
            'residencia' => $residencia,
            'departamentos' => Departamento::orderBy('updated_at', 'desc')->get()->all(),
            'provincias' => Provincia::all(),
            'distritos' => Distrito::all(),
            'plans' => Plan::orderBy('id', 'desc')->get()->all(),
            'zonas' => Zona::all(),
            'personas' => Persona::orderBy('id', 'desc')->get()->all(),
            'medio_ventas' => Medio_Venta::all(),
        ];
        return inertia('Residencias/Edit', $data);
    }
    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\ResidenciaRequest  $request
     * @param  Residencia  $residencia
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Residencia $residencia)
    {
        // Dump debugging
        //dd($request->all());
        $data = $request->except(['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada']);
        $imageFields = ['uri_foto_doc_frente', 'uri_foto_doc_dorso', 'uri_foto_recibo', 'uri_foto_fachada'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Delete old image if it exists
                if ($residencia->$field) {
                    Storage::disk('public')->delete($residencia->$field);
                }
                // Store new image
                $originalName = $request->file($field)->getClientOriginalName();
                $uniqueName = time() . '_' . $originalName;
                $data[$field] = $request->file($field)->storeAs('fotos', $uniqueName, 'public');
            } else {
                // Retain the existing image if no new image is uploaded
                $data[$field] = $residencia->$field;
            }
        }
        // Update the residence with the data
        $residencia->update($data);
        // Redirect after the update
        return redirect()->route('residencias.index')->with('success', 'Residencia actualizada correctamente.');
    }
    /**
     * Remove the specified resource from storage.
     * @param  Residencia  $residencia
     */
    public function destroy(Residencia  $residencia)
    {
        foreach ([
            'uri_foto_doc_frente',
            'uri_foto_doc_dorso',
            'uri_foto_recibo',
            'uri_foto_fachada',
        ] as $field) {
            if ($residencia->$field) {
                Storage::disk('public')->delete($residencia->$field);
            }
        }
        try {
            $residencia->delete();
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
        return redirect()->route('residencias.index');
    }
    public function export()
    {
        return Excel::download(new ResidenciasExport, 'residencias.xlsx');
    }

}
