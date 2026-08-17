<?php

namespace App\Livewire\POS;

use App\Contract\POSContract;
use App\Contract\MembershipContract;
use App\Contract\EmployeeContract;
use App\Models\Service;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Sale;
use Livewire\Component;

class Index extends Component
{
    // Cart layout states
    public array $cart = [];
    public string $catalogTab = 'services'; // services, products, history
    
    // Edit mode parameters
    public bool $isEditMode = false;
    public ?int $editingSaleId = null;
    public string $editingInvoiceNo = '';
    
    // Search queries
    public string $searchCustomer = '';
    public string $searchService = '';
    public string $searchProduct = '';
    
    // Selection state
    public ?int $selectedCustomerId = null;
    public ?int $selectedBarberId = null;
    public $activeMembership = null;
    public ?int $associatedBookingId = null;
    public string $associatedBookingNo = '';

    // Billing variables
    public float $subtotal = 0;
    public float $discount = 0;
    public float $membershipDiscount = 0;
    public float $taxRate = 0.11; // 11% Tax rate
    public float $taxAmount = 0;
    public float $grandTotal = 0;
    public bool $useMembership = false;

    // Checkout forms
    public string $paymentMethod = 'cash';
    public string $amountPaid = '';
    public float $changeDue = 0;
    public string $referenceNo = '';

    // Receipt details
    public bool $isReceiptOpen = false;
    public ?int $completedSaleId = null;
    public $completedSale = null;

    protected $rules = [
        'selectedCustomerId' => 'required|exists:customers,id',
        'selectedBarberId' => 'required|exists:employees,id',
        'paymentMethod' => 'required|in:cash,qris,debit,credit_card,ewallet',
        'amountPaid' => 'required|numeric',
        'referenceNo' => 'nullable|string|max:100',
    ];

    protected $validationAttributes = [
        'selectedCustomerId' => 'customer',
        'selectedBarberId' => 'barber',
    ];

    public function mount()
    {
        $this->resetPOS();

        $bookingId = request()->query('booking_id');
        if ($bookingId) {
            $this->loadBooking($bookingId);
        }
    }

    public function loadBooking($bookingId)
    {
        $booking = \App\Models\Booking::with(['customer', 'bookingServices.service', 'barber'])->findOrFail($bookingId);

        $this->associatedBookingId = $booking->id;
        $this->associatedBookingNo = $booking->booking_no;
        $this->selectedCustomerId = $booking->customer_id;
        $this->searchCustomer = $booking->customer->name;
        $this->selectedBarberId = $booking->barber_id;

        // Load active membership
        $this->activeMembership = resolve(\App\Contract\MembershipContract::class)->getActiveMembership($booking->customer_id);

        $this->cart = [];
        foreach ($booking->bookingServices as $bs) {
            $price = floatval($bs->price);
            $this->cart[] = [
                'type' => 'service',
                'id' => $bs->service_id,
                'name' => $bs->service->name,
                'price' => $price,
                'qty' => 1,
                'discount' => 0.0,
                'subtotal' => $price,
            ];
        }

        $this->recalculateTotals();
    }

    public function selectCustomer($id, MembershipContract $membershipService)
    {
        $this->selectedCustomerId = $id;
        $customer = Customer::find($id);
        if ($customer) {
            $this->searchCustomer = $customer->name;
            $this->activeMembership = $membershipService->getActiveMembership($id);
        } else {
            $this->activeMembership = null;
        }
        $this->useMembership = false;
        $this->recalculateTotals();
    }

    public function deselectCustomer()
    {
        $this->selectedCustomerId = null;
        $this->searchCustomer = '';
        $this->activeMembership = null;
        $this->useMembership = false;
        $this->recalculateTotals();
    }

    public function selectBarber($id)
    {
        $this->selectedBarberId = $id;
    }

    public function addToCart($type, $id)
    {
        if ($type === 'service') {
            $service = Service::find($id);
            if (!$service) return;

            // Check if already in cart
            foreach ($this->cart as $index => $item) {
                if ($item['type'] === 'service' && $item['id'] === $id) {
                    session()->flash('cart_error', 'Service already added to the cart.');
                    return;
                }
            }

            $this->cart[] = [
                'type' => 'service',
                'id' => $service->id,
                'name' => $service->name,
                'price' => floatval($service->price),
                'qty' => 1,
                'discount' => 0,
                'subtotal' => floatval($service->price)
            ];
        } elseif ($type === 'product') {
            $product = Product::find($id);
            if (!$product) return;

            if ($product->stock <= 0) {
                session()->flash('cart_error', "Product {$product->name} is out of stock.");
                return;
            }

            // Check if already in cart
            foreach ($this->cart as $index => $item) {
                if ($item['type'] === 'product' && $item['id'] === $id) {
                    if ($item['qty'] >= $product->stock) {
                        session()->flash('cart_error', "Cannot add more. Only {$product->stock} items available in stock.");
                        return;
                    }
                    $this->cart[$index]['qty']++;
                    $this->cart[$index]['subtotal'] = $this->cart[$index]['qty'] * $this->cart[$index]['price'];
                    $this->recalculateTotals();
                    return;
                }
            }

            $this->cart[] = [
                'type' => 'product',
                'id' => $product->id,
                'name' => $product->name,
                'price' => floatval($product->selling_price),
                'qty' => 1,
                'discount' => 0,
                'subtotal' => floatval($product->selling_price)
            ];
        }

        $this->recalculateTotals();
    }

    public function removeFromCart($index)
    {
        if (isset($this->cart[$index])) {
            unset($this->cart[$index]);
            $this->cart = array_values($this->cart);
        }
        $this->recalculateTotals();
    }

    public function updateQty($index, $qty)
    {
        $qty = intval($qty);
        if ($qty <= 0) {
            $this->removeFromCart($index);
            return;
        }

        if (isset($this->cart[$index])) {
            $item = $this->cart[$index];
            if ($item['type'] === 'product') {
                $product = Product::find($item['id']);
                if ($qty > $product->stock) {
                    session()->flash('cart_error', "Cannot set quantity to {$qty}. Only {$product->stock} items in stock.");
                    $this->cart[$index]['qty'] = $product->stock;
                } else {
                    $this->cart[$index]['qty'] = $qty;
                }
            } else {
                $this->cart[$index]['qty'] = 1; // Services quantity is always 1
            }
            $this->cart[$index]['subtotal'] = $this->cart[$index]['qty'] * $this->cart[$index]['price'];
        }

        $this->recalculateTotals();
    }

    public function recalculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cart as $item) {
            $this->subtotal += $item['subtotal'];
        }

        // Apply membership benefit if selected
        $this->membershipDiscount = 0;
        if ($this->useMembership && $this->selectedCustomerId && $this->activeMembership) {
            // Find first service in cart to apply 100% discount
            foreach ($this->cart as $index => $item) {
                if ($item['type'] === 'service') {
                    $this->membershipDiscount = $item['price'];
                    break;
                }
            }
        }

        // Calculate tax based on (subtotal - manual discount - membership discount)
        $taxableAmount = max(0, $this->subtotal - $this->discount - $this->membershipDiscount);
        $this->taxAmount = $taxableAmount * $this->taxRate;
        $this->grandTotal = $taxableAmount + $this->taxAmount;

        // Auto pre-fill Amount Paid if empty or smaller
        if (empty($this->amountPaid) || floatval($this->amountPaid) < $this->grandTotal) {
            $this->amountPaid = (string)$this->grandTotal;
        }

        $this->updatedAmountPaid($this->amountPaid);
    }

    public function updatedDiscount($value)
    {
        $this->discount = floatval($value);
        $this->recalculateTotals();
    }

    public function updatedUseMembership($value)
    {
        $this->useMembership = (bool)$value;
        $this->recalculateTotals();
    }

    public function updatedAmountPaid($value)
    {
        $paid = floatval($value);
        $this->changeDue = max(0, $paid - $this->grandTotal);
    }

    public function submitCheckout(POSContract $posService)
    {
        $this->validate();

        if (empty($this->cart)) {
            session()->flash('error', 'Cart is empty.');
            return;
        }

        if (floatval($this->amountPaid) < $this->grandTotal) {
            session()->flash('error', 'Amount paid is less than the grand total.');
            return;
        }

        // Cashier is the currently logged in user's employee model ID
        $cashierId = auth()->user()->employee->id ?? 1;
        $branchId = auth()->user()->employee->branch_id ?? 1;

        $checkoutData = [
            'booking_id' => $this->associatedBookingId,
            'customer_id' => $this->selectedCustomerId,
            'cashier_id' => $cashierId,
            'branch_id' => $branchId,
            'barber_id' => $this->selectedBarberId,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'membership_discount' => $this->membershipDiscount,
            'tax' => $this->taxAmount,
            'grand_total' => $this->grandTotal,
            'payment_method' => $this->paymentMethod,
            'amount_paid' => floatval($this->amountPaid),
            'reference_no' => $this->referenceNo,
            'use_membership' => $this->useMembership,
            'items' => $this->cart
        ];

        try {
            if ($this->isEditMode) {
                $sale = $posService->updateCheckout($this->editingSaleId, $checkoutData);
                session()->flash('message', 'Invoice updated successfully.');
            } else {
                $sale = $posService->processCheckout($checkoutData);
                session()->flash('message', 'Sale processed successfully.');
            }
            
            // Set completed details to render receipt
            $this->completedSaleId = $sale->id;
            $this->completedSale = Sale::with(['customer', 'cashier', 'items.service', 'items.product', 'payments'])->find($sale->id);
            $this->isReceiptOpen = true;

            // Clear edit mode state
            $this->isEditMode = false;
            $this->editingSaleId = null;
            $this->editingInvoiceNo = '';
        } catch (\Exception $e) {
            session()->flash('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function editInvoice($saleId, MembershipContract $membershipService)
    {
        $sale = Sale::with(['customer', 'items.service', 'items.product', 'payments'])->findOrFail($saleId);

        $this->isEditMode = true;
        $this->editingSaleId = $sale->id;
        $this->editingInvoiceNo = $sale->invoice_no;

        // Set customer
        $this->selectedCustomerId = $sale->customer_id;
        $this->searchCustomer = $sale->customer ? $sale->customer->name : '';
        if ($sale->customer_id) {
            $this->activeMembership = $membershipService->getActiveMembership($sale->customer_id);
        } else {
            $this->activeMembership = null;
        }

        // Set barber
        $this->selectedBarberId = $sale->cashier_id;

        // Set payment details
        $payment = $sale->payments->first();
        if ($payment) {
            $this->paymentMethod = $payment->payment_method->value;
            $this->amountPaid = (string)$payment->amount;
            $this->referenceNo = $payment->reference_no ?? '';
        }

        // Set discount
        $this->discount = floatval($sale->discount);
        $this->useMembership = $sale->membership_discount > 0;

        // Populate cart
        $this->cart = [];
        foreach ($sale->items as $item) {
            if ($item->product_id) {
                $this->cart[] = [
                    'type' => 'product',
                    'id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => floatval($item->price),
                    'qty' => $item->qty,
                    'discount' => floatval($item->discount),
                    'subtotal' => floatval($item->subtotal),
                ];
            } elseif ($item->service_id) {
                $this->cart[] = [
                    'type' => 'service',
                    'id' => $item->service_id,
                    'name' => $item->service->name,
                    'price' => floatval($item->price),
                    'qty' => $item->qty,
                    'discount' => floatval($item->discount),
                    'subtotal' => floatval($item->subtotal),
                ];
            }
        }

        $this->recalculateTotals();

        // Switch to services catalog tab for editing
        $this->catalogTab = 'services';
    }

    public function reprintReceipt($saleId)
    {
        $this->completedSaleId = $saleId;
        $this->completedSale = Sale::with(['customer', 'cashier', 'items.service', 'items.product', 'payments'])->find($saleId);
        $this->isReceiptOpen = true;
    }

    public function cancelEdit()
    {
        $this->resetPOS();
    }

    public function closeReceipt()
    {
        $this->resetPOS();
    }

    public function resetPOS()
    {
        $this->cart = [];
        $this->selectedCustomerId = null;
        $this->searchCustomer = '';
        $this->activeMembership = null;
        $this->useMembership = false;
        
        $this->subtotal = 0;
        $this->discount = 0;
        $this->membershipDiscount = 0;
        $this->taxAmount = 0;
        $this->grandTotal = 0;
        
        $this->paymentMethod = 'cash';
        $this->amountPaid = '';
        $this->changeDue = 0;
        $this->referenceNo = '';
        
        $this->isReceiptOpen = false;
        $this->completedSaleId = null;
        $this->completedSale = null;

        $this->isEditMode = false;
        $this->editingSaleId = null;
        $this->editingInvoiceNo = '';
        $this->associatedBookingId = null;
        $this->associatedBookingNo = '';
    }

    public function render(EmployeeContract $employeeService)
    {
        // 1. Fetch search suggestions
        $customers = [];
        if (!empty($this->searchCustomer) && !$this->selectedCustomerId) {
            $customers = Customer::where('name', 'like', '%' . $this->searchCustomer . '%')
                ->orWhere('phone', 'like', '%' . $this->searchCustomer . '%')
                ->orderBy('name')
                ->take(5)
                ->get();
        }

        $barbers = $employeeService->getAllActiveBarbers();

        // 2. Fetch catalogs
        $services = Service::where('is_active', true)
            ->when(!empty($this->searchService), function ($q) {
                $q->where('name', 'like', '%' . $this->searchService . '%');
            })
            ->orderBy('name')
            ->get();

        $products = Product::where('is_active', true)
            ->when(!empty($this->searchProduct), function ($q) {
                $q->where('name', 'like', '%' . $this->searchProduct . '%')
                  ->orWhere('sku', 'like', '%' . $this->searchProduct . '%');
            })
            ->orderBy('name')
            ->get();

        // 3. Fetch sales history
        $historySales = [];
        if ($this->catalogTab === 'history') {
            $historySales = Sale::with(['customer', 'cashier'])
                ->orderBy('paid_at', 'desc')
                ->take(30)
                ->get();
        }

        return view('livewire.pos.index', [
            'customers' => $customers,
            'barbers' => $barbers,
            'services' => $services,
            'products' => $products,
            'historySales' => $historySales,
        ])->layout('components.layouts.app', ['title' => 'Point of Sale (POS)']);
    }
}
