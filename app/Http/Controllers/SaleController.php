<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\PaymentStatus;

class SaleController extends Controller
{
    public function index()
    {
        return response()->json(Sale::with('branch', 'booking', 'customer', 'cashier')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_no' => 'required|string|unique:sales,invoice_no',
            'branch_id' => 'required|exists:branches,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'customer_id' => 'required|exists:customers,id',
            'cashier_id' => 'required|exists:employees,id',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'numeric|min:0',
            'membership_discount' => 'numeric|min:0',
            'tax' => 'numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
            'payment_status' => ['required', new Enum(PaymentStatus::class)],
            'paid_at' => 'nullable|date',
        ]);

        $sale = Sale::create($validated);
        return response()->json($sale, 201);
    }

    public function show(Sale $sale)
    {
        return response()->json($sale->load('branch', 'booking', 'customer', 'cashier', 'items', 'payments'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'invoice_no' => 'sometimes|required|string|unique:sales,invoice_no,' . $sale->id,
            'branch_id' => 'sometimes|required|exists:branches,id',
            'booking_id' => 'nullable|exists:bookings,id',
            'customer_id' => 'sometimes|required|exists:customers,id',
            'cashier_id' => 'sometimes|required|exists:employees,id',
            'subtotal' => 'sometimes|required|numeric|min:0',
            'discount' => 'numeric|min:0',
            'membership_discount' => 'numeric|min:0',
            'tax' => 'numeric|min:0',
            'grand_total' => 'sometimes|required|numeric|min:0',
            'payment_status' => ['sometimes', 'required', new Enum(PaymentStatus::class)],
            'paid_at' => 'nullable|date',
        ]);

        $sale->update($validated);
        return response()->json($sale);
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return response()->json(null, 204);
    }
}
