<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        return response()->json(Employee::with('branch')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'employee_code' => 'required|string|unique:employees,employee_code',
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'gender' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'specialty' => 'nullable|string',
            'hire_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $employee = Employee::create($validated);
        return response()->json($employee, 201);
    }

    public function show(Employee $employee)
    {
        return response()->json($employee->load('branch', 'user'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'branch_id' => 'sometimes|required|exists:branches,id',
            'employee_code' => 'sometimes|required|string|unique:employees,employee_code,' . $employee->id,
            'name' => 'sometimes|required|string',
            'phone' => 'nullable|string',
            'gender' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'specialty' => 'nullable|string',
            'hire_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $employee->update($validated);
        return response()->json($employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(null, 204);
    }
}
