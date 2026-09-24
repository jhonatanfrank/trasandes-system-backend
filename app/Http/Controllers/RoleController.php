<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->paginate(10); // ajusta per_page si deseas

        $allPermissions = Permission::all();

        // Mapear los roles con sus permisos agrupados
        $rolesTransformed = $roles->getCollection()->map(function ($role) use ($allPermissions) {
            $assigned = $role->permissions->pluck('name')->toArray();

            $permissionsGrouped = $allPermissions->groupBy('module')->map(function ($permissions, $module) use ($assigned) {
                return [
                    'module' => $module,
                    'permissions' => $permissions->map(function ($perm) use ($assigned) {
                        return [
                            'name' => $perm->name,
                            'display_name' => $perm->display_name,
                            'assigned' => in_array($perm->name, $assigned),
                        ];
                    })->values(),
                ];
            })->values();

            return [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $permissionsGrouped,
                'created_at' => $role->created_at->format('d-m-y h:i A'),
                'updated_at' => $role->updated_at->format('d-m-y h:i A'),
            ];
        });

        // Reemplazar la colección original con la transformada
        $paginatedRoles = $roles->setCollection($rolesTransformed);

        return response()->json([
            'success' => true,
            'message' => 'Lista de roles',
            'data' => $paginatedRoles,
        ]);
    }

    public function index_all()
    {
        $roles = Role::all();

        return response()->json([
            'success' => true,
            'message' => 'Lista de roles sin paginar',
            'data' => $roles
        ]);
    }

    public function store(Request $request)
    {
        if (Role::where('name', $request->name)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'El nombre de este rol ya existe'
            ]);
        }

        $role = Role::create(['name' => $request->name, 'guard_name' => 'api']);
        $role->givePermissionTo($request->permissions);

        return response()->json([
            'success' => true,
            'message' => 'Role creado exitosamente',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
                'created_at' => $role->created_at->format('Y-m-d h:i A'),
                'updated_at' => $role->updated_at->format('Y-m-d h:i A'),
            ],
        ]);
    }
    public function show($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $allPermissions = Permission::all();

        $assignedPermissions = $role->permissions->pluck('name')->toArray();
        $permissionsGrouped = $allPermissions->groupBy('module')->map(function ($permissions, $module) use ($assignedPermissions) {
            return [
                'module' => $module,
                'permissions' => $permissions->map(function ($permission) use ($assignedPermissions) {
                    return [
                        'name' => $permission->name,
                        'display_name' => $permission->display_name,
                        'assigned' => in_array($permission->name, $assignedPermissions),
                    ];
                })->values(),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Rol encontrado',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $permissionsGrouped,
                'created_at' => $role->created_at->format('Y-m-d h:i A'),
                'updated_at' => $role->updated_at->format('Y-m-d h:i A'),
            ],
        ]);
    }

    public function update(Request $request, string $id)
    {
        $role = Role::findOrFail($id);
        if ($role->name === 'Super-Admin') {
            return response()->json([
                'success' => false,
                'message' => 'El rol Super-Admin no puede ser modificado.'
            ], 403);
        }
        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return response()->json([
            'success' => true,
            'message' => 'Rol actualizado exitosamente',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name'),
                'created_at' => $role->created_at->format('Y-m-d h:i A'),
                'updated_at' => $role->updated_at->format('Y-m-d h:i A'),
            ],
        ]);
    }

    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);
        if ($role->name === 'Super-Admin') {
            return response()->json([
                'success' => false,
                'message' => 'El rol Super-Admin no puede ser eliminado.'
            ], 403);
        }
        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rol eliminado exitosamente',
        ], 200);
    }
}
