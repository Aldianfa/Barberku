<?php

namespace App\Services;

use App\Contract\POSContract;
use App\Contract\MembershipContract;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Service;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class POSService implements POSContract
{
    protected MembershipContract $membershipService;

    public function __construct(MembershipContract $membershipService)
    {
        $this->membershipService = $membershipService;
    }

    public function processCheckout(array $checkoutData): Sale
    {
        return DB::transaction(function () use ($checkoutData) {
            // 1. Generate Invoice Number
            $invoiceNo = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // 2. Validate and adjust membership visits if needed
            $membershipDiscount = 0;
            if (!empty($checkoutData['use_membership']) && !empty($checkoutData['customer_id'])) {
                $customerId = $checkoutData['customer_id'];
                $activeMembership = $this->membershipService->getActiveMembership($customerId);

                if (!$activeMembership) {
                    throw new \Exception("The customer does not have an active membership.");
                }

                // Record the membership visit
                $recorded = $this->membershipService->recordVisit($customerId);
                if (!$recorded) {
                    throw new \Exception("Failed to record membership visit. No remaining visits.");
                }
            }

            // 3. Create Sale Record
            $sale = Sale::create([
                'invoice_no' => $invoiceNo,
                'branch_id' => $checkoutData['branch_id'],
                'booking_id' => $checkoutData['booking_id'] ?? null,
                'customer_id' => $checkoutData['customer_id'] ?? null,
                'cashier_id' => $checkoutData['cashier_id'],
                'subtotal' => $checkoutData['subtotal'],
                'discount' => $checkoutData['discount'] ?? 0,
                'membership_discount' => $checkoutData['membership_discount'] ?? 0,
                'tax' => $checkoutData['tax'] ?? 0,
                'grand_total' => $checkoutData['grand_total'],
                'payment_status' => PaymentStatus::PAID,
                'paid_at' => now(),
            ]);

            // Transition associated booking status to completed
            if (!empty($checkoutData['booking_id'])) {
                $booking = \App\Models\Booking::find($checkoutData['booking_id']);
                if ($booking) {
                    $booking->update(['status' => \App\Enums\BookingStatus::COMPLETED]);
                }
            }

            // 4. Create Sale Items & Update Stock
            foreach ($checkoutData['items'] as $item) {
                if ($item['type'] === 'product') {
                    $product = Product::findOrFail($item['id']);
                    
                    // Inventory check
                    if ($product->stock < $item['qty']) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Available stock: {$product->stock}.");
                    }
                    
                    // Decrement stock
                    $product->decrement('stock', $item['qty']);

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'discount' => $item['discount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                    ]);
                } elseif ($item['type'] === 'service') {
                    $service = Service::findOrFail($item['id']);
                    $barberId = $checkoutData['barber_id'] ?? null;
                    
                    // Calculate commission
                    $commissionEarned = 0;
                    if ($barberId) {
                        if ($service->commission_type === 'flat') {
                            $commissionEarned = floatval($service->commission_value) * intval($item['qty']);
                        } else {
                            $commissionEarned = floatval($item['subtotal']) * (floatval($service->commission_value) / 100);
                        }
                    }

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'service_id' => $service->id,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'discount' => $item['discount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                        'barber_id' => $barberId,
                        'commission_earned' => $commissionEarned,
                    ]);
                }
            }

            // 5. Create Payment Details
            Payment::create([
                'sale_id' => $sale->id,
                'payment_method' => PaymentMethod::from($checkoutData['payment_method']),
                'amount' => floatval($checkoutData['amount_paid']),
                'reference_no' => $checkoutData['reference_no'] ?: null,
            ]);

            if (PaymentMethod::from($checkoutData['payment_method']) === PaymentMethod::CASH) {
                $change = floatval($checkoutData['amount_paid']) - floatval($checkoutData['grand_total']);
                if ($change > 0) {
                    Payment::create([
                        'sale_id' => $sale->id,
                        'payment_method' => PaymentMethod::CHANGE,
                        'amount' => $change,
                        'reference_no' => null,
                    ]);
                }
            }

            return $sale;
        });
    }

    public function updateCheckout(int $saleId, array $checkoutData): Sale
    {
        return DB::transaction(function () use ($saleId, $checkoutData) {
            $sale = Sale::with('items')->findOrFail($saleId);

            // 1. Map old product quantities
            $oldItemsMap = [];
            foreach ($sale->items as $item) {
                if ($item->product_id) {
                    $oldItemsMap[$item->product_id] = $item->qty;
                }
            }

            // 2. Map new product quantities
            $newItemsMap = [];
            foreach ($checkoutData['items'] as $item) {
                if ($item['type'] === 'product') {
                    $newItemsMap[$item['id']] = $item['qty'];
                }
            }

            // 3. Adjust inventory stock level differences
            // Case A: Products deleted from invoice
            foreach ($oldItemsMap as $prodId => $oldQty) {
                if (!isset($newItemsMap[$prodId])) {
                    $product = Product::findOrFail($prodId);
                    $product->increment('stock', $oldQty);
                }
            }

            // Case B: Products updated or newly added to invoice
            foreach ($newItemsMap as $prodId => $newQty) {
                $product = Product::findOrFail($prodId);
                $oldQty = $oldItemsMap[$prodId] ?? 0;

                if ($newQty > $oldQty) {
                    $diff = $newQty - $oldQty;
                    if ($product->stock < $diff) {
                        throw new \Exception("Insufficient stock for product: {$product->name}. Remaining stock: {$product->stock}. Additional quantity requested: {$diff}.");
                    }
                    $product->decrement('stock', $diff);
                } elseif ($newQty < $oldQty) {
                    $diff = $oldQty - $newQty;
                    $product->increment('stock', $diff);
                }
            }

            // 4. Update the Sale record
            $sale->update([
                'customer_id' => $checkoutData['customer_id'] ?? null,
                'cashier_id' => $checkoutData['cashier_id'],
                'subtotal' => $checkoutData['subtotal'],
                'discount' => $checkoutData['discount'] ?? 0,
                'membership_discount' => $checkoutData['membership_discount'] ?? 0,
                'tax' => $checkoutData['tax'] ?? 0,
                'grand_total' => $checkoutData['grand_total'],
            ]);

            // 5. Delete existing SaleItems and create new ones
            $sale->items()->delete();

            foreach ($checkoutData['items'] as $item) {
                if ($item['type'] === 'product') {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['id'],
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'discount' => $item['discount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                    ]);
                } elseif ($item['type'] === 'service') {
                    $service = Service::findOrFail($item['id']);
                    $barberId = $checkoutData['barber_id'] ?? null;

                    // Calculate commission
                    $commissionEarned = 0;
                    if ($barberId) {
                        if ($service->commission_type === 'flat') {
                            $commissionEarned = floatval($service->commission_value) * intval($item['qty']);
                        } else {
                            $commissionEarned = floatval($item['subtotal']) * (floatval($service->commission_value) / 100);
                        }
                    }

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'service_id' => $item['id'],
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'discount' => $item['discount'] ?? 0,
                        'subtotal' => $item['subtotal'],
                        'barber_id' => $barberId,
                        'commission_earned' => $commissionEarned,
                    ]);
                }
            }

            // 6. Update the associated Payment details
            Payment::where('sale_id', $sale->id)->delete();

            Payment::create([
                'sale_id' => $sale->id,
                'payment_method' => PaymentMethod::from($checkoutData['payment_method']),
                'amount' => floatval($checkoutData['amount_paid']),
                'reference_no' => $checkoutData['reference_no'] ?: null,
            ]);

            if (PaymentMethod::from($checkoutData['payment_method']) === PaymentMethod::CASH) {
                $change = floatval($checkoutData['amount_paid']) - floatval($checkoutData['grand_total']);
                if ($change > 0) {
                    Payment::create([
                        'sale_id' => $sale->id,
                        'payment_method' => PaymentMethod::CHANGE,
                        'amount' => $change,
                        'reference_no' => null,
                    ]);
                }
            }

            return $sale;
        });
    }
}
