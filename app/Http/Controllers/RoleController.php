<?php

namespace App\Http\Controllers;

use App\Models\RoleMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    /**
     * Get all roles
     */
    public function index(): JsonResponse
    {
        // $roles = RoleMaster::all();
        // return response()->json($roles);
        $user = Auth::user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'permissions' => $user->checkPermissions(), // send array of permission strings
            ],
            'roles' => RoleMaster::all(),
        ]);
    }

    /**
     * Show single role by ID
     */
    public function show($id): JsonResponse
    {
        $role = RoleMaster::find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        return response()->json($role);
    }


    /**
     * Delete role by ID
     */
    public function destroy($id): JsonResponse
    {
        $role = RoleMaster::find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        $role->delete();

        return response()->json([
            'message' => 'Role deleted successfully'
        ]);
    }
    //store method
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:role_master,name',
            'role' => 'required|string|max:50|unique:role_master,role',
            'short_name' => 'required|string|max:20|unique:role_master,short_name',
            'status' => 'required|integer',
        ]);

        $role = RoleMaster::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'short_name' => $validated['short_name'],
            'status' => $validated['status'],
            'is_active' => $validated['status'] == 1,
        ]);

        return response()->json([
            'message' => 'Role created successfully',
            'data' => $role
        ], 201);
    }

    //update method
    public function update(Request $request, $id)
    {
        $role = RoleMaster::find($id);

        if (!$role) {
            return response()->json([
                'message' => 'Role not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:role_master,name,' . $id,
            'role' => 'required|string|max:50|unique:role_master,role,' . $id,
            'short_name' => 'required|string|max:20|unique:role_master,short_name,' . $id,
            'status' => 'required|integer',
        ]);

        $role->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'short_name' => $validated['short_name'],
            'status' => $validated['status'],
            'is_active' => $validated['status'] == 1,
        ]);

        return response()->json([
            'message' => 'Role updated successfully',
            'data' => $role,
        ]);
    }
}
