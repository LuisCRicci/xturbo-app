

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ApiUserController;
use App\Http\Controllers\API\UsuarioController;
use App\Http\Controllers\API\ApiNodoController;
use App\Http\Controllers\API\ApiPlanController;
use App\Http\Controllers\API\ApiMedio_ventaController;
use App\Http\Controllers\API\ApiDepartamentoController;
use App\Http\Controllers\API\ApiProvinciaController;
use App\Http\Controllers\API\ApiDistritoController;
use App\Http\Controllers\API\ApiZonaController;
use App\Http\Controllers\Api\ApiPersonaController;
use App\Http\Controllers\API\ApiNapController;
use App\Http\Controllers\Api\ApiActivoController;
use App\Http\Controllers\Api\ApiResidenciaController;
use App\Http\Controllers\Api\ApiInstalacionController;
use Fruitcake\Cors\HandleCors;


Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum','throttle:60,1')->group(function () {
    // Ruta para obtener el usuario autenticado
    Route::get('/user', [AuthController::class, 'user']);

    // Rutas para el recurso 'users'
    // Rutas para el recurso 'users'
    Route::apiResource('users', ApiUserController::class)->except(['show'])->names([
        'index' => 'api.users.index',
        'store' => 'api.users.store',
        'update' => 'api.users.update',
        'destroy' => 'api.users.destroy',
    ]);

    // Ruta adicional para asignar roles a un usuario
    Route::post('users/{user}/assign-roles', [ApiUserController::class, 'assignRoles'])->name('api.users.assignRoles');

    // Ruta adicional para ver los roles de un usuario
    Route::get('users/{user}/roles', [ApiUserController::class, 'roles'])->name('api.users.roles');

    // Ruta para obtener los roles y permisos del usuario autenticado
    Route::get('/current-user', [ApiUserController::class, 'current'])->name('api.users.current');

    // Rutas para el recurso 'plans'
    Route::apiResource('plans', ApiPlanController::class)->names([
        'index' => 'api.plans.index',
        'store' => 'api.plans.store',
        'show' => 'api.plans.show',
        'update' => 'api.plans.update',
        'destroy' => 'api.plans.destroy',
    ]);

    // Ruta para búsqueda
    Route::get('plans/search', [ApiPlanController::class, 'search']);


    // Rutas para obtener departamentos, provincias y distritos
    Route::get('/departamentos', [ApiDepartamentoController::class, 'index']);
    Route::get('/provincias', [ApiProvinciaController::class, 'index']);
    Route::get('/distritos', [ApiDistritoController::class, 'index']);

    // Rutas de zonas
    Route::get('/zonas', [ApiZonaController::class, 'index']);
    Route::post('/zonas', [ApiZonaController::class, 'store']);
    Route::get('/zonas/{id}', [ApiZonaController::class, 'show']);
    Route::put('/zonas/{zona}', [ApiZonaController::class, 'update']);
    Route::delete('/zonas/{zona}', [ApiZonaController::class, 'destroy']);

    // Rutas auxiliares para provincias, distritos, etc.
    Route::get('/zonas/provincias', [ApiZonaController::class, 'getProvincias']);
    Route::get('/zonas/distritos', [ApiZonaController::class, 'getDistritos']);
    Route::get('/zonas/zonas-by-distrito', [ApiZonaController::class, 'getZonas']);

    // Rutas para el recurso 'medios_ventas'
    Route::apiResource('medios-ventas', ApiMedio_ventaController::class)->names([
        'index' => 'api.medios_ventas.index',
        'store' => 'api.medios_ventas.store',
        'show' => 'api.medios_ventas.show',
        'update' => 'api.medios_ventas.update',
        'destroy' => 'api.medios_ventas.destroy',
    ]);

    Route::apiResource('personas', ApiPersonaController::class);


    // Rutas para el recurso 'nodos'
    Route::apiResource('nodos', ApiNodoController::class)->names([
        'index' => 'api.nodos.index',
        'store' => 'api.nodos.store',
        'show' => 'api.nodos.show',
        'update' => 'api.nodos.update',
        'destroy' => 'api.nodos.destroy',
    ]);

    // Rutas para busqueda
    Route::get('nodos/search', [ApiNodoController::class, 'search']);


    Route::apiResource('naps', ApiNapController::class);

    // Rutas para el recurso 'activos'
    Route::get('/activos', [ApiActivoController::class, 'index']);
    Route::post('/activos', [ApiActivoController::class, 'store']);
    Route::get('/activos/{id}', [ApiActivoController::class, 'show']);
    Route::put('/activos/{activo}', [ApiActivoController::class, 'update']);
    Route::delete('/activos/{activo}', [ApiActivoController::class, 'destroy']);

    Route::get('/activos/naps/filtradas', [ApiActivoController::class, 'filteredNaps']);
    Route::get('/activos/naps/{napId}/puertos-disponibles', [ApiActivoController::class, 'getAvailablePorts']);
    Route::get('/activos/exportar', [ApiActivoController::class, 'export']);

    // Rutas para el recurso 'residencias'

    Route::apiResource('residencias', ApiResidenciaController::class);

    // Ruta adicional para la exportación de residencias
    Route::get('residencias/export', [ApiResidenciaController::class, 'export'])->name('api.residencias.export');


    Route::prefix('instalacions')->group(function () {
        Route::get('/', [ApiInstalacionController::class, 'index']); // Listar instalaciones
        Route::post('/', [ApiInstalacionController::class, 'store']); // Crear instalación
        Route::get('/{id}', [ApiInstalacionController::class, 'show']); // Mostrar instalación específica
        Route::put('/{instalacion}', [ApiInstalacionController::class, 'update']); // Actualizar instalación
        Route::delete('/{instalacion}', [ApiInstalacionController::class, 'destroy']); // Eliminar instalación

        // Rutas adicionales
        Route::get('/next-correlativo/{nodo_id}', [ApiInstalacionController::class, 'getNextCorrelativo']); // Obtener correlativo
        Route::get('/export', [ApiInstalacionController::class, 'export']); // Exportar instalaciones
    });
});
