<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Zona, Departamento, Provincia, Distrito, Residencia, Medio_Venta, Persona, Plan};
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
class VentaController extends Controller
{
    public function create()
    {
        $data = [
            'personas' => Persona::withCount('residencias')->get()->all(),
            'medio_ventas' => Medio_Venta::where('estado', '!=', 'ELIMINADO')->orderBy('id', 'desc')->get()->all(),
            'plans' => Plan::orderBy('id', 'desc')->get()->all(),
            'departamentos' => Departamento::orderBy('id', 'desc')->get()->all(),
            'provincias' => Provincia::all(),
            'distritos' => Distrito::all(),
            'zonas' => Zona::all(),
            'casas' => Residencia::with('persona', 'instalacions.nap')->get()->all()  // Asegúrate de cargar las relaciones necesarias
        ];
        return Inertia::render('Ventas/Ventas', $data);
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'persona_id' => 'required|exists:personas,id',
            'residencias' => 'required|array',
            'residencias.*.departamento' => 'required|string|max:255',
            'residencias.*.provincia' => 'required|string|max:255',
            'residencias.*.distrito' => 'required|string|max:255',
            'residencias.*.zona' => 'required|string|max:255',
            'residencias.*.direccion' => 'required|string|max:255',
            'residencias.*.referencia' => 'required|string|max:255',
            'residencias.*.detalle_plan' => 'required|string|max:255',
            'residencias.*.medio_venta_id' => 'required|exists:medio__ventas,id',
            'residencias.*.tipo' => 'required|string|max:255',
            'residencias.*.latitud' => 'required|numeric|max:90|min:-90',
            'residencias.*.longitud' => 'required|numeric|max:180|min:-180',
            'residencias.*.uri_foto_doc_frente' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'residencias.*.uri_foto_doc_dorso' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'residencias.*.uri_foto_recibo' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'residencias.*.uri_foto_fachada' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ], [
            'persona_id.required' => 'El campo ID de la persona es obligatorio.',
            'persona_id.exists' => 'El ID de la persona proporcionado no existe en nuestra base de datos.',
            'residencias.required' => 'La lista de residencias es obligatoria.',
            'residencias.array' => 'El valor de residencias debe ser una lista.',
            'residencias.*.departamento.required' => 'El campo departamento es obligatorio para cada residencia.',
            'residencias.*.departamento.string' => 'El campo departamento debe ser una cadena de texto.',
            'residencias.*.departamento.max' => 'El campo departamento no puede tener más de 255 caracteres.',
            'residencias.*.provincia.required' => 'El campo provincia es obligatorio para cada residencia.',
            'residencias.*.provincia.string' => 'El campo provincia debe ser una cadena de texto.',
            'residencias.*.provincia.max' => 'El campo provincia no puede tener más de 255 caracteres.',
            'residencias.*.distrito.required' => 'El campo provincia es obligatorio para cada residencia.',
            'residencias.*.distrito.string' => 'El campo provincia debe ser una cadena de texto.',
            'residencias.*.distrito.max' => 'El campo provincia no puede tener más de 255 caracteres.',
            'residencias.*.zona.required' => 'El campo provincia es obligatorio para cada residencia.',
            'residencias.*.zona.string' => 'El campo provincia debe ser una cadena de texto.',
            'residencias.*.zona.max' => 'El campo provincia no puede tener más de 255 caracteres.',
            'residencias.*.direccion.required' => 'El campo dirección es obligatorio para cada residencia.',
            'residencias.*.direccion.string' => 'El campo dirección debe ser una cadena de texto.',
            'residencias.*.direccion.max' => 'El campo dirección no puede tener más de 255 caracteres.',
            'residencias.*.referencia.required' => 'El campo referencia es obligatorio para cada residencia.',
            'residencias.*.referencia.string' => 'El campo referencia debe ser una cadena de texto.',
            'residencias.*.referencia.max' => 'El campo referencia no puede tener más de 255 caracteres.',
            'residencias.*.detalle_plan.required' => 'El campo detalle del plan es obligatorio para cada residencia.',
            'residencias.*.detalle_plan.string'=> 'El campo detalle del plan debe ser una cadena de texto',
            'residencias.*.medio_venta_id.required' => 'El campo medio de venta es obligatorio para cada residencia.',
            'residencias.*.medio_venta_id.exists' => 'El ID del medio de venta proporcionado no existe en nuestra base de datos.',
            'residencias.*.tipo.required' => 'El campo tipo es obligatorio para cada residencia.',
            'residencias.*.tipo.string' => 'El campo tipo debe ser una cadena de texto.',
            'residencias.*.tipo.max' => 'El campo tipo no puede tener más de 255 caracteres.',
            'residencias.*.latitud.required' => 'El campo latitud es obligatorio para cada residencia.',
            'residencias.*.latitud.numeric' => 'El campo latitud debe ser un número.',
            'residencias.*.latitud.max' => 'El campo latitud no puede ser mayor que 90.',
            'residencias.*.latitud.min' => 'El campo latitud no puede ser menor que -90.',
            'residencias.*.longitud.required' => 'El campo longitud es obligatorio para cada residencia.',
            'residencias.*.longitud.numeric' => 'El campo longitud debe ser un número.',
            'residencias.*.longitud.max' => 'El campo longitud no puede ser mayor que 180.',
            'residencias.*.longitud.min' => 'El campo longitud no puede ser menor que -180.',
        ]);
        DB::beginTransaction();
        try {
            // Obtener la persona por su ID
            $persona = Persona::findOrFail($validatedData['persona_id']);
            // Creación de registros de residencias asociados
            foreach ($validatedData['residencias'] as $residenciaData) {
                $residencia = new Residencia();
                $residencia->persona_id = $persona->id;
                $residencia->departamento = $residenciaData['departamento'];
                $residencia->provincia = $residenciaData['provincia'];
                $residencia->distrito = $residenciaData['distrito'];
                $residencia->zona = $residenciaData['zona'];
                $residencia->direccion = $residenciaData['direccion'];
                $residencia->referencia = $residenciaData['referencia'];
                $residencia->detalle_plan = $residenciaData['detalle_plan'];
                $residencia->medio_venta_id = $residenciaData['medio_venta_id'];
                $residencia->tipo = $residenciaData['tipo'];
                $residencia->latitud = $residenciaData['latitud'];
                $residencia->longitud = $residenciaData['longitud'];
                // Guardar imágenes
                foreach ([
                    'uri_foto_doc_frente',
                    'uri_foto_doc_dorso',
                    'uri_foto_recibo',
                    'uri_foto_fachada'
                ] as $field) {
                    if (isset($residenciaData[$field])) {
                        $originalName = $residenciaData[$field]->getClientOriginalName();
                        $uniqueName = time() . '_' . $originalName;
                        $residencia->$field = $residenciaData[$field]->storeAs("fotos", $uniqueName, 'public');
                    }
                }
                $residencia->save();
            }
            DB::commit();
            return redirect()->route('residencias.index');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Ocurrió un error al procesar la solicitud: ' . $e->getMessage()]);
        }
    }
    public function updatePersona(Request $request)
    {
        $validatedData = $request->validate([
            'tipo_documento' => 'required|string|max:20',
            'numero_documento' => 'required|string|max:20',
            'nombre_completo' => 'required|string|max:255',
            'representante' => 'nullable|string|max:255',
            'nacionalidad' => 'required|string|max:100',
            'telefonop' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);
        $persona = Persona::updateOrCreate(
            ['numero_documento' => $validatedData['numero_documento']],
            $validatedData
        );
        $persona->loadCount('residencias');
        return response()->json(['persona_id' => $persona->id]);
    }
    public function checkNumeroDocumento(Request $request)
    {
        $request->validate([
            'numero_documento' => 'required|string|max:20',
        ]);
        $persona = Persona::where('numero_documento', $request->numero_documento)->withCount('residencias')->first();
        if ($persona) {
            return response()->json([
                'exists' => true,
                'data' => $persona
            ]);
        }
        return response()->json(['exists' => false]);
    }
}
