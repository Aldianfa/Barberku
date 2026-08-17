<?php

namespace App\Http\Controllers;

use App\Models\CustomerNote;
use Illuminate\Http\Request;

class CustomerNoteController extends Controller
{
    public function index()
    {
        return response()->json(CustomerNote::with('customer')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'hair_style' => 'nullable|string',
            'hair_type' => 'nullable|string',
            'allergy' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $note = CustomerNote::create($validated);
        return response()->json($note, 201);
    }

    public function show(CustomerNote $customerNote)
    {
        return response()->json($customerNote->load('customer'));
    }

    public function update(Request $request, CustomerNote $customerNote)
    {
        $validated = $request->validate([
            'customer_id' => 'sometimes|required|exists:customers,id',
            'hair_style' => 'nullable|string',
            'hair_type' => 'nullable|string',
            'allergy' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $customerNote->update($validated);
        return response()->json($customerNote);
    }

    public function destroy(CustomerNote $customerNote)
    {
        $customerNote->delete();
        return response()->json(null, 204);
    }
}
