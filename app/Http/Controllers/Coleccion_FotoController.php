<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{ Residencia, Persona, Coleccion_Foto };
use App\Http\Requests\Coleccion_FotoRequest;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use App\Exports\ColeccionFotosExport;
use Maatwebsite\Excel\Facades\Excel;

class Coleccion_FotoController extends Controller
{
    const ITEMS_PER_PAGE = 100;
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $coleccion_fotos = Coleccion_Foto::latest()
            ->when($request->has('buscador'), function ($query) use ($request) {
                $searchTerms = "%{$request->query('buscador')}%";
                $query->where(function ($query) use ($searchTerms) {
                    $query->where('tipo_atension', 'like', $searchTerms)
                        ->orWhere('detalle', 'like', $searchTerms)
                        ->orWhere('created_at', 'like', $searchTerms)
                        ->orWhere('updated_at', 'like', $searchTerms);
                });
            })
            ->latest('updated_at')
            ->paginate(self::ITEMS_PER_PAGE);

        return Inertia::render('Coleccion_fotos/Index', ['coleccion_fotos' => $coleccion_fotos]);
    }
    public function create()
    {
        return inertia('Coleccion_fotos/Create',);
    }
    public function store(Coleccion_FotoRequest $request)
    {
        $data = $request->validated();
        foreach ([
            'uri_testing_nap',
            'uri_testing_cli',
            'uri_router',
            'uri_prueba',
            'uri_adicional',
         ] as $field) {
            if ($request->hasFile($field)) {
                $originalName = $request->file($field)->getClientOriginalName();
                $uniqueName =time(). '_' .$originalName;
                $data[$field] = $request->file($field)->storeAs("tarea_fotos", $uniqueName, 'public');
                }
        }
        Coleccion_Foto::create($data);
        return redirect()->route('coleccion_fotos.index');
    }

    public function show( $id)
    {
        $coleccion_foto = Coleccion_Foto::findOrFail($id);
        return Inertia::render('Coleccion_fotos/Show',
        [
            'coleccion_foto' => [
                'id' => $coleccion_foto->id,
                'tipo_atension' => $coleccion_foto->tipo_atension,
                'detalle' => $coleccion_foto->detalle,
                'uri_testing_nap' => $coleccion_foto->uri_testing_nap,
                'uri_testing_cli' => $coleccion_foto->uri_testing_cli,
                'uri_router' => $coleccion_foto->uri_router,
                'uri_prueba' => $coleccion_foto->uri_prueba,
                'uri_adicional' => $coleccion_foto->uri_adicional,
                'created_at' => $coleccion_foto->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $coleccion_foto->updated_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }
    /**
     * @param  Coleccion_Foto $coleccion_foto
     * @return \Illuminate\Http\Response
     */
    public function edit(Coleccion_Foto $coleccion_foto)
    {
        return inertia('Coleccion_fotos/Edit',[ 'coleccion_foto' => $coleccion_foto]);
    }
    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Coleccion_FotoRequest  $request
     * @param  Coleccion_Foto $coleccion_foto
     * @return \Illuminate\Http\Response
     */
    public function update(Request  $request, Coleccion_Foto $coleccion_foto)
    {
        $data = $request->except([ 'uri_testing_nap','uri_testing_cli', 'uri_router', 'uri_prueba', 'uri_adicional']);

        // Procesa cada campo de imagen
        $imageFields = ['uri_testing_nap', 'uri_testing_cli', 'uri_router', 'uri_prueba', 'uri_adicional'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                // Elimina la imagen anterior si existe
                if ($coleccion_foto->$field) {
                    Storage::disk('public')->delete($coleccion_foto->$field);
                }

                // Genera un nombre único y almacena la nueva imagen
                $originalName = $request->file($field)->getClientOriginalName();
                $uniqueName = time() . '_' . $originalName;
                $data[$field] = $request->file($field)->storeAs("tarea_fotos", $uniqueName, 'public');
            }else {
                // Si no se envía una nueva imagen, eliminamos el campo del array de datos
                unset($data[$field]);
            }
        }
        $coleccion_foto->update($data);
        return redirect()->route('coleccion_fotos.index');
    }
    /**
     * Remove the specified resource from storage.
     * @param  Coleccion_Foto $coleccion_foto
     */
    public function destroy(Coleccion_Foto $coleccion_foto)
    {
        foreach ([
            'uri_testing_nap',
            'uri_testing_cli',
            'uri_router',
            'uri_prueba',
            'uri_adicional',
        ] as $field) {
            if ($coleccion_foto->$field) {
                Storage::disk('public')->delete($coleccion_foto->$field);
            }
        }
        $coleccion_foto->delete();
        return redirect()->route('coleccion_fotos.index');
    }
    public function getResidenciasByDocumento(Request $request)
    {
        $numero_documento = $request->input('numero_documento');
        $persona = Persona::where('numero_documento', $numero_documento)->first();
        if ($persona) {
            $residencias = Residencia::where('persona_id', $persona->id)->get();
            return response()->json($residencias);
        }
        return response()->json([]);
    }
    public function export()
    {
        return Excel::download(new ColeccionFotosExport, 'coleccion_fotos.xlsx');
    }
}
