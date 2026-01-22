<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RolePermissionController extends Controller
{
    /**
     * Display the role permissions management page.
     */
    public function index()
    {
        $roles = Role::with('permissions')->orderBy('level', 'desc')->get();
        $permissions = Permission::all()->groupBy('group');
        $permissionGroups = Permission::getGroups();

        return view('auth.role-permissions.index', compact('roles', 'permissions', 'permissionGroups'));
    }

    /**
     * Update role permissions.
     */
    public function update(Request $request, Role $role)
    {
        // Prevent modifying system roles for non-super admins
        if ($role->is_system && !auth()->user()->hasRole('super_admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify system roles.'
            ], 403);
        }

        $validated = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role->permissions()->sync($validated['permissions']);

        return response()->json([
            'success' => true,
            'message' => 'Permissions updated successfully.',
            'role' => $role->load('permissions')
        ]);
    }

    /**
     * Get role permissions for editing.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy('group');
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $permissionGroups = Permission::getGroups();

        return view('auth.role-permissions.edit', compact('role', 'permissions', 'rolePermissions', 'permissionGroups'))
            ->with('roleData', value: $role->loadCount('users'))
            ->with('rolePermissionsData', $rolePermissions);
    }

    /**
     * Create a new role.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'slug' => ['required', 'string', 'max:255', 'unique:roles,slug'],
            'description' => ['nullable', 'string', 'max:500'],
            'level' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $role = Role::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully.',
            'role' => $role
        ]);
    }

    /**
     * Update role details.
     */
    public function updateRole(Request $request, Role $role)
    {
        if ($role->is_system && !auth()->user()->hasRole('super_admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify system roles.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles')->ignore($role->id)],
            'description' => ['nullable', 'string', 'max:500'],
            'level' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $role->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully.',
            'role' => $role
        ]);
    }

    /**
     * Delete a role.
     */
    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return redirect()->back()->with('error', 'Cannot delete system roles.');
        }

        if ($role->users()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete role with assigned users.');
        }

        $role->delete();

        return redirect()->route('auth..index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Get role details and permissions.
     */
    public function show(Role $role)
    {
        $role->load('permissions', 'users');

        return view('auth..show', compact('role'));
    }
}
