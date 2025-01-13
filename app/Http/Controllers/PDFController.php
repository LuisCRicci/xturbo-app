<?php
namespace App\Http\Controllers;
use App\Services\PDFService;
use App\Models\Instalacion;
use Carbon\Carbon;
class PDFController extends Controller
{
    protected $pdfService;
    public function __construct(PDFService $pdfService)
    {
        $this->pdfService = $pdfService;
    }
    public function exportInstalacion($id)
    {
        // Obtener los datos de la instalación
        $instalacion = Instalacion::with(['residencia', 'plan', 'nap','residencia.persona','nap.zona'])->findOrFail($id);
        // Transformar los datos de la instalación en un arreglo adecuado
        $data = [
            'estado_instalacion' => $instalacion->estado_instalacion ?? '',
            'estado_cliente' => $instalacion->estado_cliente ?? '',
            'residencia' => [
                'zona' => $instalacion->residencia->zona ?? '',
                'direccion' => $instalacion->residencia->direccion ?? '',
                'telefono' => $instalacion->residencia->telefono ?? '',
                'uri_foto_fachada' => $instalacion->residencia->uri_foto_fachada ?? '',
            ],
            'plan' => [
                'nombre' => $instalacion->plan->nombre ?? '',
                'costo' => $instalacion->plan->costo ?? '',
                'descuento' => $instalacion->plan->descuento ?? '',
            ],
            'telefono_add' => $instalacion->telefono_add ?? '',
            'costo_adicional' => $instalacion->costo_adicional ?? '',
            'descuento' => $instalacion->descuento?? '',
            'tipo_instalacion' => $instalacion->tipo_instalacion ?? '',
            'observacion' => $instalacion->observacion ?? '',
            'fecha_pactada' => Carbon::parse($instalacion->fecha_pactada)->format('d-m-Y') ?? '',
            'hora_pactada' => $instalacion->hora_pactada ?? '',
            'nap' => [
                'codigo' => $instalacion->nap->codigo ?? '',
            ],
            'distancia_nap' => $instalacion->distancia_nap ?? '',
            'cid' => $instalacion->cid ?? '',
            'created_at' => $instalacion->created_at ?? '',
            'updated_at' => $instalacion->updated_at ?? '',
            'persona' => [
                'nombre_completo' => $instalacion->residencia->persona->nombre_completo ?? '',
                'tipo_documento' => $instalacion->residencia->persona->tipo_documento ?? '',
                'numero_documento' => $instalacion->residencia->persona->numero_documento ?? '',
                'nacionalidad' => $instalacion->residencia->persona->nacionalidad ?? '',
                'email' => $instalacion->residencia->persona->email ?? '',
                'telefonop' => $instalacion->residencia->persona->telefonop ?? '',
                'representante' => $instalacion->residencia->persona->representante ?? '',
            ],
            'zona' => [
                'nombre' => $instalacion->nap->zona->nombre ?? '',
                'sigla' => $instalacion->nap->zona->sigla ?? '',
            ]


        ];
        // Generar el PDF
        $filePath = $this->pdfService->createPDF($data);
        // Devolver el archivo PDF como respuesta de descarga
        return response()->download($filePath);
    }
}
