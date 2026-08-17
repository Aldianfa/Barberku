<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return response()->json(Customer::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|unique:customers,customer_code',
            'name' => 'required|string',
            'phone' => 'nullable|string',
            'gender' => 'nullable|string',
            'birthday' => 'nullable|date',
            'email' => 'nullable|email',
            'notes' => 'nullable|string',
        ]);

        $customer = Customer::create($validated);
        return response()->json($customer, 201);
    }

    public function show(Customer $customer)
    {
        return response()->json($customer->load('customerNotes', 'memberships'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'customer_code' => 'sometimes|required|string|unique:customers,customer_code,' . $customer->id,
            'name' => 'sometimes|required|string',
            'phone' => 'nullable|string',
            'gender' => 'nullable|string',
            'birthday' => 'nullable|date',
            'email' => 'nullable|email',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);
        return response()->json($customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(null, 204);
    }
}
