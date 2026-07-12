<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RolesController extends Controller {

    public function index() {
        $roles = Role::paginate(getPaginate());
        $page_title = "All Roles";
        return Inertia::render('admin/roles/index', [
            'title'        => $page_title,
            'roles'        => $roles
        ]);
    }

    public function add() {
        $page_title = "Add New Role";
        $permissionGroups = Permission::all()->groupBy('group');
        return Inertia::render('admin/roles/add', [
            'title'        => $page_title,
            'permissionGroups'        => $permissionGroups,
            'role'        => [],
            'permissions' => []
        ]);
    }

    public function edit($id) {
        $page_title = "Edit Role";
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = $role->permissions->pluck('pivot.permission_id');
        $permissionGroups = Permission::all()->groupBy('group');

        return Inertia::render('admin/roles/add', [
            'title'       => $page_title,
            'permissionGroups'        => $permissionGroups,
            'role'        => $role,
            'permissions' => $permissions
        ]);
    }

    public function save(Request $request, $id = 0) {
        $request->validate([
            'name'          => 'required|string',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'required|integer',
        ]);

        if (!$id) {
            $role = new Role();
            $notification = 'New role added successfully';
        } else {
            $role = Role::findOrFail($id);
            $notification = 'Role updated successfully';
        }
        $role->name = $request->name;
        $role->save();

        $role->permissions()->sync($request->permissions);
        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }
}

