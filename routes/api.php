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
use Fruitcake\Cors\HandleCors;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
//solicitudes a 60 por minuto por usuario.
Route::middleware('auth:sanctum','throttle:60,1')->group(function () {
    // Ruta para obtener el usuario autenticado
    Route::get('/user', [AuthController::class, 'user']);

    // Rutas para el recurso 'plans'
    Route::apiResource('plans', ApiPlanController::class);
    // ruta para búsqueda
    Route::get('plans/search', [ApiPlanController::class, 'search']);


    // Rutas para el recurso 'nodos'
    Route::apiResource('nodos', ApiNodoController::class);


    // Rutas para el recurso 'users'
    //Route::apiResource('users', ApiUserController::class)->except(['show', 'store', 'update', 'destroy']);


    // Rutas para el recurso 'users' con control de roles
    Route::apiResource('users', ApiUserController::class)->except(['show']);

    // Ruta adicional para asignar roles a un usuario
    Route::post('users/{user}/assign-roles', [ApiUserController::class, 'assignRoles']);

    // Ruta adicional para ver los roles de un usuario
    Route::get('users/{user}/roles', [ApiUserController::class, 'roles']);

    // Rutas para el recurso 'vendedores'
    //Route::apiResource('medios_ventas', ApiMedio_ventaController::class);
    // Ruta personalizada para búsqueda de vendedores
    //Route::get('medios-ventas/search', [ApiMedio_ventaController::class, 'index'])->name('api.medio_venta.search');

    // Ruta para el método current usuario-rol-permisos
    Route::get('/user', [ApiUserController::class, 'current']);

    // Ruta para obtener los departamentos
    Route::get('/departamentos', [ApiDepartamentoController::class ,'index']);

    //ruta para obtener los provincias
    Route::get('/provincias', [ApiProvinciaController::class ,'index']);

    //ruta para obtener los distritos
    Route::get('/distritos', [ApiDistritoController::class ,'index']);


    // Rutas de zonas (con middleware de autenticación)
    Route::get('/zonas', [ApiZonaController::class, 'index'])->name('api.zonas.index');
    Route::post('/zonas', [ApiZonaController::class, 'store'])->name('api.zonas.store');
    Route::get('/zonas/{id}', [ApiZonaController::class, 'show'])->name('api.zonas.show');
    Route::put('/zonas/{zona}', [ApiZonaController::class, 'update'])->name('api.zonas.update');
    Route::delete('/zonas/{zona}', [ApiZonaController::class, 'destroy'])->name('api.zonas.destroy');

    // Rutas auxiliares para provincias, distritos, etc.
    Route::get('/provincias', [ApiZonaController::class, 'getProvincias'])->name('api.zonas.getProvincias');
    Route::get('/distritos', [ApiZonaController::class, 'getDistritos'])->name('api.zonas.getDistritos');
    Route::get('/zonas-by-distrito', [ApiZonaController::class, 'getZonas'])->name('api.zonas.getZonas');

});
/*
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
});

/*
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{user}/roles', [UserController::class, 'roles']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('admin/users', [UserController::class, 'index']);
});
/*
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('usuarios', UsuarioController::class);
    return $request->user();
});
/
/*
Route::middleware([HandleCors::class])->group(function () {
    Route::group(['middleware' => ['auth:sanctum', 'abilities:manage-users']], function () {
        Route::apiResource('usuarios', \App\Http\Controllers\API\UsuarioController::class);
    });
});*/
