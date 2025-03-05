<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NodoController;
use App\Http\Controllers\ZonaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ActivoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\NapController;
use App\Http\Controllers\Medio_ventaController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\ProvinciaController;
use App\Http\Controllers\DistritoController;
use App\Http\Controllers\ResidenciaController;
use App\Http\Controllers\Coleccion_FotoController;
use App\Http\Controllers\InstalacionController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\MapasController;
use App\Http\Controllers\VentaController;


//rutas sn autenticacion
Route::get('/', [DashboardController::class, 'index']);

Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified'])->group(function () {

    //rutas con autenticacion
    Route::get('/export-installas/{id}', [PDFController::class, 'exportInstalacion'])->name('export.installas');

    Route::get('instalacions/export', [InstalacionController::class, 'export'])->name('instalacions.export');

    Route::get('tareas/export', [TareaController::class, 'export'])->name('tareas.export');

    Route::get('nodos/export', [NodoController::class, 'export'])->name('nodos.export');

    Route::get('zonas/export', [ZonaController::class, 'export'])->name('zonas.export');

    Route::get('materials/export', [MaterialController::class, 'export'])->name('materials.export');

    Route::get('/residencias/export', [ResidenciaController::class, 'export'])->name('residencias.export');

    Route::get('/encargados/export', [EncargadoController::class, 'export'])->name('encargados.export');

    Route::get('/coleccion_fotos/export', [Coleccion_FotoController::class, 'export'])->name('coleccion_fotos.export');

    Route::get('/activos/export', [ActivoController::class, 'export'])->name('activos.export');

    Route::get('/medio_ventas/export', [Medio_ventaController::class, 'export'])->name('medio_ventas.export');

    Route::get('/plans/export', [PlanController::class, 'export'])->name('plans.export');

    Route::get('/personas/export', [PersonaController::class, 'export'])->name('personas.export');

    Route::get('/naps/export', [NapController::class, 'export'])->name('naps.export');

    Route::get('/dni/{dni}', function ($dni) {
        try {
            $response = \Illuminate\Support\Facades\Http::get('https://tecnotrends.pe/api_dni/index.php?dni=' . $dni);
            return $response->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch DNI data'], 500);
        }
    });

    Route::get('/ruc/{ruc}', function ($ruc) {
        try {
            $response = \Illuminate\Support\Facades\Http::get('https://tecnotrends.pe/padron_sunat/?ruc=' . $ruc);
            return $response->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch RUC data'], 500);
        }
    });

    Route::post('/filtrar-residencias', [ResidenciaController::class, 'getResidenciasByDocumento'])->name('filtrar-residencias');

    Route::get('/get-next-correlativo/{nodoId}', [InstalacionController::class, 'getNextCorrelativo'])->name('get-next-correlativo');

    Route::post('/filtered-naps', [ActivoController::class, 'filteredNaps'])->name('filtered-naps');
    Route::get('/activos/available-ports/{napId}', [ActivoController::class, 'getAvailablePorts'])->name('activos.available-ports');

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/mapas', [MapasController::class, 'index'])->name('mapas.index');

    //Route::get('/ventas', [VentaController::class, 'create'])->name('ventas.create');

    Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
    Route::post('/ventas/check-numero-documento', [VentaController::class, 'checkNumeroDocumento']);
    Route::post('/ventas/update-persona', [VentaController::class, 'updatePersona'])->name('ventas.updatePersona');

    Route::Resource('/provincias/{departmentId}', ProvinciaController::class, ['only' => ['index']]);
    Route::Resource('/distritos/{provinceId}', DistritoController::class, ['only' => ['index']]);


    Route::post('/filtered-provincias', [ZonaController::class, 'filteredProvincias'])->name('filtered-provincias');
    Route::post('/filtered-distritos', [ZonaController::class, 'filteredDistritos'])->name('filtered-distritos');

    Route::get('/departamentos-residencias', [DepartamentoController::class, 'getDepartamentosResidencias']);
    Route::get('/get-provincias', [ZonaController::class, 'getProvincias']);
    Route::get('/get-distritos', [ZonaController::class, 'getDistritos']);
    Route::get('/get-zonas', [ZonaController::class, 'getZonas']);

    Route::post('/filtered-provincias', [ZonaController::class, 'filteredProvincias'])->name('filtered-provincias');
    Route::post('/filtered-distritos', [ZonaController::class, 'filteredDistritos'])->name('filtered-distritos');

    Route::Resource('/provincias/{departmentId}', ProvinciaController::class, ['only' => ['index']]);
    Route::Resource('/distritos/{provinceId}', DistritoController::class, ['only' => ['index']]);

    Route::get('/departamentos-zonas', [DepartamentoController::class, 'getDepartamentosZonas']);
    Route::get('/get-provinciasZonas', [ZonaController::class, 'getProvinciasZonas']);
    Route::get('/get-distritosZonas', [ZonaController::class, 'getDistritosZonas']);
    Route::resource('departamentos', DepartamentoController::class);



    Route::get('/get-provincias', [ZonaController::class, 'getProvincias']);
    Route::get('/get-distritos', [ZonaController::class, 'getDistritos']);

    Route::get('/get-zonas', [ZonaController::class, 'getZonas']);

    Route::resource('departamentos', DepartamentoController::class);
    Route::resource('provincias', ProvinciaController::class);
    Route::resource('distritos', DistritoController::class);

    Route::resource('/users', UserController::class);
    Route::resource('/roles', RoleController::class);
    Route::resource('/nodos', NodoController::class);
    Route::resource('/zonas', ZonaController::class);
    Route::resource('/plans', PlanController::class);
    Route::resource('/naps', NapController::class);
    Route::resource('/activos', ActivoController::class);
    Route::resource('/medio_ventas', Medio_ventaController::class);
    Route::resource('/personas', PersonaController::class);
    Route::resource('/residencias', ResidenciaController::class);

    Route::resource('/coleccion_fotos', Coleccion_FotoController::class);
    Route::resource('/instalacions', InstalacionController::class);
    route::resource('/encargados', EncargadoController::class);
    route::resource('/materials', MaterialController::class);
    route::resource('/tareas', TareaController::class);
});
