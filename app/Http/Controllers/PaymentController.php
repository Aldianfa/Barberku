<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\PaymentMethod;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::with('sale')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'payment_method' => ['required', new Enum(PaymentMethod::class)],
            'amount' => 'required|numeric|min:0',
            'reference_no' => 'nullable|string',
        ]);

        $payment = Payment::create($validated);
        return response()->json($payment, 201);
    }

    public function show(Payment $payment)
    {
        return response()->json($payment->load('sale'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'sale_id' => 'sometimes|required|exists:sales,id',
            'payment_method' => ['sometimes', 'required', new Enum(PaymentMethod::class)],
            'amount' => 'sometimes|required|numeric|min:0',
            'reference_no' => 'nullable|string',
        ]);

        $payment->update($validated);
        return response()->json($payment);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(null, 204);
    }
}
