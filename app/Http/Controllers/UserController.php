<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\User;
 use Spatie\Permission\Models\Role;
 use Illuminate\Support\Facades\Hash;
 use Illuminate\Support\Facades\DB;
 use Illuminate\Support\Arr;
 use Inertia\Inertia;


class UserController extends Controller
{
    const ITEMS_PER_PAGE = 10;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('roles'); // Eager load roles

    // Apply search filter if provided
    if ($request->has('buscador')) {
        $searchTerms = "%{$request->query('buscador')}%";
        $query->where(function ($q) use ($searchTerms) {
            $q->where('name', 'like', $searchTerms)
              ->orWhere('email', 'like', $searchTerms)
              ->orWhere('created_at', 'like', $searchTerms)
              ->orWhere('updated_at', 'like', $searchTerms);
        });
    }

    // Paginate results
    $users = $query->orderBy('updated_at', 'desc')
                   ->paginate(self::ITEMS_PER_PAGE);

    // Get authenticated user permissions
    $permissions = auth()->user()->permissions->pluck('name');

    // Pass users along with pagination links and permissions
    return Inertia::render('Users/Index', [
        'users' => $users,
        'permissions' => $permissions,
    ]);


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return Inertia::render('Users/Create', ['roles' => $roles]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed',
            'roles' => 'required'
        ]);

        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')
                         ->with('success', 'Usuario creado satisfactoriamente');


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $roles = Role::all();
        $user = User::findOrFail($id);

        return Inertia::render('Users/Show', [
            'userdata' => $user->toArray(),
            'roles' => $roles->toArray(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return Inertia::render('Users/Edit', [
            'userdata' => $user,
            'roles' => $roles,
            'userRole' => $userRole
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        /*
        $request->validate([
            'roles' => 'required|array',
        ]);

        $user = User::findOrFail($id);

        // Limpiar roles anteriores antes de asignar los nuevos roles
        $user->syncRoles(input('roles'));

        return redirect()->route('users.index')
                         ->with('success', 'Roles del usuario actualizados correctamente.');*/

        /*
        $request->validate([
            'roles' => 'required'
        ]);

        $user = User::findOrFail($id);
        $user->syncRoles($request->input('roles'));

        return redirect()->route('users.index')
                         ->with('success', 'Rol del usuario actualizado satisfactoriamente');*/



        $request->validate([
            'name' => 'required',
            'email' => "required|email|unique:users,email,$id",
            'password' => 'sometimes|confirmed',
            'roles' => 'required'
        ]);

        $user = User::find($id);
        $user->update([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->filled('password') ? Hash::make($request->input('password')) : $user->password,
        ]);

        $user->syncRoles($request->input('roles'));

        return redirect()->route('users.index')
                         ->with('success', 'Usuario actualizado satisfactoriamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        try {
            // Obtener el ID del usuario autenticado
            $authenticatedUserId = auth()->id();

            // Verificar si el ID del usuario autenticado es el mismo que el ID del usuario a eliminar
            if ($id == $authenticatedUserId) {
                return redirect()->back()->withErrors([
                    'message' => 'No se puede eliminar tu propio usuario.',
                ]);
            }

            // Si no son el mismo, proceder con la eliminación
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('users.index')
                            ->with('success', 'Usuario eliminado satisfactoriamente');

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

        return redirect()->route('users.index');
    }
}
