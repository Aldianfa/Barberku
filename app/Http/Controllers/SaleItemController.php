<?php

namespace App\Http\Controllers;

use App\Models\SaleItem;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function index()
    {
        return response()->json(SaleItem::with('sale', 'service', 'product')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'service_id' => 'nullable|exists:services,id',
            'product_id' => 'nullable|exists:products,id',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'discount' => 'numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $item = SaleItem::create($validated);
        return response()->json($item, 201);
    }

    public function show(SaleItem $saleItem)
    {
        return response()->json($saleItem->load('sale', 'service', 'product'));
    }

    public function update(Request $request, SaleItem $saleItem)
    {
        $validated = $request->validate([
            'sale_id' => 'sometimes|required|exists:sales,id',
            'service_id' => 'nullable|exists:services,id',
            'product_id' => 'nullable|exists:products,id',
            'qty' => 'sometimes|required|integer|min:1',
            'price' => 'sometimes|required|numeric|min:0',
            'discount' => 'numeric|min:0',
            'subtotal' => 'sometimes|required|numeric|min:0',
        ]);

        $saleItem->update($validated);
        return response()->json($saleItem);
    }

    public function destroy(SaleItem $saleItem)
    {
        $saleItem->delete();
        return response()->json(null, 204);
    }
}
