<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function print($id)
    {
        $sale = Sale::with(['customer', 'cashier', 'items.service', 'items.product', 'payments'])->findOrFail($id);
        
        return view('sales.receipt', [
            'sale' => $sale
        ]);
    }
}
