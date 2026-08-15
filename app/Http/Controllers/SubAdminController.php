<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SubAdminController extends Controller
{
    /**
     * List all sub-admins.
     */
    public function index()
    {
        $subAdmins = User::where('role', 'sub_admin')->cursorPaginate(30);
        return $this->successResponse($subAdmins, 'Sub-admins retrieved successfully', 200);
    }

    /**
     * Create a new sub-admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $subAdmin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'sub_admin',
        ]);

        // Explicitly set email_verified_at since it may not be in mass-assignable fillable
        $subAdmin->email_verified_at = now();
        $subAdmin->save();

        return $this->successResponse($subAdmin, 'Sub-admin created successfully', 201);
    }

    /**
     * Update a sub-admin.
     */
    public function update(Request $request, string $id)
    {
        $subAdmin = User::where('id', $id)->where('role', 'sub_admin')->first();

        if (!$subAdmin) {
            return $this->errorResponse('Sub-admin not found', 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|required|string|min:8',
        ]);

        if (isset($validated['name'])) {
            $subAdmin->name = $validated['name'];
        }
        if (isset($validated['email'])) {
            $subAdmin->email = $validated['email'];
        }
        if (isset($validated['password'])) {
            $subAdmin->password = Hash::make($validated['password']);
        }

        $subAdmin->save();

        return $this->successResponse($subAdmin, 'Sub-admin updated successfully', 200);
    }

    /**
     * Delete a sub-admin.
     */
    public function destroy(string $id)
    {
        $subAdmin = User::where('id', $id)->where('role', 'sub_admin')->first();

        if (!$subAdmin) {
            return $this->errorResponse('Sub-admin not found', 404);
        }

        $subAdmin->delete();

        return $this->successResponse(null, 'Sub-admin deleted successfully', 200);
    }
}
