<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ApiUserController extends Controller
{
    // Obtener todos los usuarios con sus roles y permisos
    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('roles')->get();

        $formattedUsers = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->toArray(),
            ];
        });

        return response()->json($formattedUsers);
    }

    // Crear un nuevo usuario con asignación de roles
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'roles' => 'required|array',  // Lista de roles
            'roles.*' => 'exists:roles,name',  // Validar que los roles existan
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Asignar roles al usuario
        $user->syncRoles($request->roles);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'user' => $user->load('roles'),
        ], 201);
    }

    // Actualizar un usuario existente, incluyendo roles
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:8',
            'roles' => 'sometimes|array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user->update([
            'name' => $request->name ?? $user->name,
            'email' => $request->email ?? $user->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return response()->json([
            'message' => 'Usuario actualizado correctamente',
            'user' => $user->load('roles'),
        ]);
    }

    // Eliminar un usuario
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente',
        ]);
    }

    // Asignar roles a un usuario
    public function assignRoles(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ]);

        $user->syncRoles($request->roles);

        return response()->json([
            'message' => 'Roles asignados correctamente',
            'user' => $user->load('roles'),
        ]);
    }

    // Ver roles de un usuario
    public function roles(User $user)
    {
        $this->authorize('view', $user);

        return response()->json($user->roles->pluck('name'));
    }

    // Obtener los roles y permisos del usuario autenticado
    public function current()
    {
        // Asegurarse de que solo el usuario autenticado pueda acceder a esta API
        $this->authorize('view', auth()->user());

        // Obtener el usuario autenticado
        $user = auth()->user();

        // Formatear los datos del usuario para incluir roles y permisos
        $formattedUser = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->map(function ($role) {
                return [
                    'name' => $role->name,
                    'permissions' => $role->permissions->pluck('name')->toArray(),
                ];
            })->toArray(),
        ];

        // Devolver la respuesta en formato JSON
        return response()->json($formattedUser);
    }
}
