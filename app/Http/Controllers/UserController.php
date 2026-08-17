<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\EmployeeRole;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::with('employee')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:users,employee_id',
            'username' => 'required|string|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => ['required', new Enum(EmployeeRole::class)],
            'is_active' => 'boolean',
        ]);

        $user = User::create($validated);
        return response()->json($user, 201);
    }

    public function show(User $user)
    {
        return response()->json($user->load('employee'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'employee_id' => 'sometimes|required|exists:employees,id|unique:users,employee_id,' . $user->id,
            'username' => 'sometimes|required|string|unique:users,username,' . $user->id,
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|required|string|min:6',
            'role' => ['sometimes', 'required', new Enum(EmployeeRole::class)],
            'is_active' => 'boolean',
        ]);

        $user->update($validated);
        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->json(null, 204);
    }
}
