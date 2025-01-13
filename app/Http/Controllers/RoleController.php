<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//agregados
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;


class RoleController extends Controller
{
    const ITEMS_PER_PAGE = 10;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $roles = Role::latest('id')->paginate( self::ITEMS_PER_PAGE);
        if ($request->has('buscador')) {
            $searchTerms = "%{$request->query('buscador')}%";
            $roles = Role::where(function ($query) use ($searchTerms) {
                $query->where('name', 'like', $searchTerms)
                      ->orWhere('guard_name', 'like', $searchTerms)
                      ->orWhere('created_at', 'like', $searchTerms)
                      ->orWhere('updated_at', 'like', $searchTerms);
            })->latest('id')->paginate(self::ITEMS_PER_PAGE);
        }
        return inertia('Roles/Index', ['roles' => $roles]);

    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $permissions = Permission::all();
        return inertia('Roles/Create', [ 'permissions' => $permissions]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:roles|max:255',
            'guard_name' => 'required|max:255',
            'permissions' => 'required|array',
        ]);

        $role = Role::create(['name' => $validatedData['name'], 'guard_name' => $validatedData['guard_name']]);
        $role->syncPermissions($validatedData['permissions']);

        return redirect()->route('roles.index')->with('success', 'Rol creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolepermissions = $role->permissions->pluck('id')->toArray();
        return Inertia::render('Roles/Show', [
            'role' => $role,
            'permissions' => $permissions,
            'rolepermissions' => $rolepermissions,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolepermissions = $role->permissions->pluck('id')->toArray();
        return Inertia::render('Roles/Edit', [
            'role' => $role,
            'permissions' => $permissions,
            'rolepermissions' => $rolepermissions,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);
        $validatedData = $request->validate([
            'name' => 'required|max:255|unique:roles,name,' . $role->id,
            'guard_name' => 'required|max:255',
            'permissions' => 'required|array',
        ]);

        $role->update(['name' => $validatedData['name'], 'guard_name' => $validatedData['guard_name']]);
        $role->syncPermissions($validatedData['permissions']);

        return redirect()->route('roles.index', $role->id)->with('success', 'Rol actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Encuentra el rol por su ID
        $role = Role::findOrFail($id);

        // Verifica si el rol está asignado a algún usuario
        if ($role->users()->exists()) {
            return redirect()->route('roles.index')->with('error', 'El rol está asignado a uno o más usuarios y no se puede eliminar.');
        }

        // Elimina los permisos asociados
        $role->permissions()->detach();

        // Elimina el rol
        $role->delete();

        // Redirige a la lista de roles con un mensaje de éxito
        return redirect()->route('roles.index')->with('success', 'Rol eliminado exitosamente.');
    }
}
