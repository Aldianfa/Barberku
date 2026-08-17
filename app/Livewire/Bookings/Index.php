<?php

namespace App\Livewire\Bookings;

use App\Contract\BookingContract;
use App\Contract\EmployeeContract;
use App\Contract\ServiceCatalogContract;
use App\Models\Customer;
use App\Models\Branch;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // View Tabs
    public string $bookingTab = 'daily'; // 'daily', 'weekly', or 'hourly'

    // Filters & Navigation
    public string $search = '';
    public string $filterDate = '';
    public string $filterWeekStart = '';
    public ?int $filterBarber = null;

    // Booking Details Modal
    public bool $isOpen = false;
    public bool $isEditMode = false;

    // Form fields
    public ?int $bookingId = null;
    public ?int $customer_id = null;
    public ?int $barber_id = null;
    public string $booking_date = '';
    public string $start_time = '';
    public string $notes = '';
    public string $status = 'booked';
    public array $selectedServices = [];

    // Form search fields
    public string $customerSearch = '';
    public string $serviceSearch = '';

    // Quick Add Customer fields
    public bool $showQuickCustomerForm = false;
    public string $newCustomerName = '';
    public string $newCustomerPhone = '';

    // Quick Checkout properties
    public bool $isCheckoutOpen = false;
    public ?int $checkoutBookingId = null;
    public string $checkoutClientName = '';
    public string $checkoutBarberName = '';
    public float $checkoutGrandTotal = 0;
    public array $checkoutServices = [];
    public string $checkoutPaymentMethod = 'cash';
    public string $checkoutAmountPaid = '';
    public string $checkoutReferenceNo = '';
    public float $checkoutChange = 0;

    // Dynamic UI states
    public array $availableSlots = [];
    public int $totalDuration = 0;
    public float $totalPrice = 0;

    protected function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'barber_id' => 'required|exists:employees,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|string',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:booked,confirmed,waiting,in_service,completed,cancelled,no_show',
            'selectedServices' => 'required|array|min:1',
            'selectedServices.*' => 'exists:services,id',
        ];
    }

    public function mount()
    {
        $this->filterDate = date('Y-m-d');
        $this->booking_date = date('Y-m-d');
        $this->filterWeekStart = date('Y-m-d');
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['barber_id', 'booking_date', 'selectedServices']) || str_starts_with($propertyName, 'selectedServices.')) {
            $this->recalculateSlots();
        }
    }

    public function setBookingTab(string $tab)
    {
        $this->bookingTab = $tab;
    }

    public function changeDate(string $direction)
    {
        $current = strtotime($this->filterDate);
        if ($direction === 'next') {
            $this->filterDate = date('Y-m-d', strtotime('+1 day', $current));
        } elseif ($direction === 'prev') {
            $this->filterDate = date('Y-m-d', strtotime('-1 day', $current));
        } else {
            $this->filterDate = date('Y-m-d');
        }
        $this->resetPage();
    }

    public function changeWeek(string $direction)
    {
        $current = strtotime($this->filterWeekStart);
        if ($direction === 'next') {
            $this->filterWeekStart = date('Y-m-d', strtotime('+1 week', $current));
        } elseif ($direction === 'prev') {
            $this->filterWeekStart = date('Y-m-d', strtotime('-1 week', $current));
        } else {
            $this->filterWeekStart = date('Y-m-d');
        }
    }

    public function recalculateSlots()
    {
        if (empty($this->selectedServices)) {
            $this->totalDuration = 0;
            $this->totalPrice = 0;
            $this->availableSlots = [];
            return;
        }

        $services = Service::whereIn('id', $this->selectedServices)->get();
        $this->totalDuration = $services->sum('duration');
        $this->totalPrice = $services->sum('price');

        if ($this->barber_id && $this->booking_date && $this->totalDuration > 0) {
            $bookingService = app(BookingContract::class);
            $this->availableSlots = $bookingService->getAvailableSlots(
                $this->barber_id,
                $this->booking_date,
                $this->totalDuration
            );

            if ($this->isEditMode && $this->bookingId) {
                $booking = Booking::find($this->bookingId);
                if ($booking && $booking->barber_id == $this->barber_id && $booking->booking_date->toDateString() == $this->booking_date) {
                    $formattedTime = substr($booking->start_time, 0, 5);
                    if (!in_array($formattedTime, $this->availableSlots)) {
                        $this->availableSlots[] = $formattedTime;
                        sort($this->availableSlots);
                    }
                }
            }
        } else {
            $this->availableSlots = [];
        }
    }

    public function openModal()
    {
        $this->resetForm();
        $this->isOpen = true;
    }

    public function openQuickBook(int $barberId, string $date)
    {
        $this->resetForm();
        $this->barber_id = $barberId;
        $this->booking_date = $date;
        $this->recalculateSlots();
        $this->isOpen = true;
    }

    public function openQuickBookSlot(int $barberId, string $date, string $startTime)
    {
        $this->resetForm();
        $this->barber_id = $barberId;
        $this->booking_date = $date;
        $this->start_time = $startTime;
        $this->recalculateSlots();
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function resetForm()
    {
        $this->bookingId = null;
        $this->customer_id = null;
        $this->customerSearch = '';
        $this->serviceSearch = '';
        $this->showQuickCustomerForm = false;
        $this->newCustomerName = '';
        $this->newCustomerPhone = '';
        $this->barber_id = null;
        $this->booking_date = date('Y-m-d');
        $this->start_time = '';
        $this->notes = '';
        $this->status = 'booked';
        $this->selectedServices = [];
        $this->availableSlots = [];
        $this->totalDuration = 0;
        $this->totalPrice = 0;
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function toggleQuickCustomerForm()
    {
        $this->showQuickCustomerForm = !$this->showQuickCustomerForm;
        $this->newCustomerName = '';
        $this->newCustomerPhone = '';
        $this->resetValidation([
            'newCustomerName',
            'newCustomerPhone'
        ]);
    }

    public function saveQuickCustomer()
    {
        $this->validate([
            'newCustomerName' => 'required|string|max:255',
            'newCustomerPhone' => 'nullable|string|max:50',
        ]);

        $customer = Customer::create([
            'customer_code' => 'CUST-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'name' => $this->newCustomerName,
            'phone' => $this->newCustomerPhone ?: null,
        ]);

        $this->customer_id = $customer->id;
        $this->customerSearch = $customer->name;
        $this->showQuickCustomerForm = false;
        $this->newCustomerName = '';
        $this->newCustomerPhone = '';
        
        session()->flash('message', 'New customer registered successfully.');
    }

    public function updatedCheckoutAmountPaid($value)
    {
        $paid = floatval($value);
        $this->checkoutChange = max(0, $paid - $this->checkoutGrandTotal);
    }

    public function openCheckout(int $bookingId)
    {
        $this->resetCheckout();
        $booking = Booking::with(['customer', 'barber', 'bookingServices.service'])->findOrFail($bookingId);
        
        $this->checkoutBookingId = $booking->id;
        $this->checkoutClientName = $booking->customer->name;
        $this->checkoutBarberName = $booking->barber->name;
        
        $this->checkoutServices = [];
        $totalPrice = 0;
        foreach ($booking->bookingServices as $bs) {
            $this->checkoutServices[] = [
                'name' => $bs->service->name,
                'price' => $bs->service->price,
                'duration' => $bs->duration,
            ];
            $totalPrice += $bs->service->price;
        }
        
        $this->checkoutGrandTotal = $totalPrice;
        $this->checkoutAmountPaid = (string)$totalPrice;
        $this->checkoutChange = 0;
        
        $this->isCheckoutOpen = true;
    }

    public function resetCheckout()
    {
        $this->isCheckoutOpen = false;
        $this->checkoutBookingId = null;
        $this->checkoutClientName = '';
        $this->checkoutBarberName = '';
        $this->checkoutGrandTotal = 0;
        $this->checkoutServices = [];
        $this->checkoutPaymentMethod = 'cash';
        $this->checkoutAmountPaid = '';
        $this->checkoutReferenceNo = '';
        $this->checkoutChange = 0;
    }

    public function submitCheckout(BookingContract $bookingService)
    {
        $this->validate([
            'checkoutPaymentMethod' => 'required|string|in:cash,qris,debit,credit_card,ewallet',
            'checkoutAmountPaid' => 'required|numeric|min:' . $this->checkoutGrandTotal,
            'checkoutReferenceNo' => 'nullable|string|max:100',
        ], [
            'checkoutAmountPaid.min' => 'The amount paid must be at least the grand total (Rp ' . number_format($this->checkoutGrandTotal, 0, ',', '.') . ').',
        ]);

        try {
            DB::transaction(function () use ($bookingService) {
                $booking = Booking::with(['customer', 'barber', 'bookingServices.service'])->findOrFail($this->checkoutBookingId);
                
                // 1. Create Sale
                $sale = Sale::create([
                    'invoice_no' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(4)),
                    'branch_id' => $booking->branch_id,
                    'booking_id' => $booking->id,
                    'customer_id' => $booking->customer_id,
                    'cashier_id' => $booking->barber_id, // Default cashier is the barber who served them
                    'subtotal' => $this->checkoutGrandTotal,
                    'discount' => 0,
                    'membership_discount' => 0,
                    'tax' => 0,
                    'grand_total' => $this->checkoutGrandTotal,
                    'payment_status' => PaymentStatus::PAID,
                    'paid_at' => now(),
                ]);

                // 2. Create Sale Items
                foreach ($booking->bookingServices as $bs) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'service_id' => $bs->service_id,
                        'qty' => 1,
                        'price' => $bs->service->price,
                        'discount' => 0,
                        'subtotal' => $bs->service->price,
                    ]);
                }

                // 3. Create Payment
                Payment::create([
                    'sale_id' => $sale->id,
                    'payment_method' => PaymentMethod::from($this->checkoutPaymentMethod),
                    'amount' => floatval($this->checkoutAmountPaid),
                    'reference_no' => $this->checkoutReferenceNo ?: null,
                ]);

                if (PaymentMethod::from($this->checkoutPaymentMethod) === PaymentMethod::CASH) {
                    $change = floatval($this->checkoutAmountPaid) - floatval($this->checkoutGrandTotal);
                    if ($change > 0) {
                        Payment::create([
                            'sale_id' => $sale->id,
                            'payment_method' => PaymentMethod::CHANGE,
                            'amount' => $change,
                            'reference_no' => null,
                        ]);
                    }
                }

                // 4. Update Booking Status
                $bookingService->updateStatus($booking->id, BookingStatus::COMPLETED);
            });

            session()->flash('message', 'Checkout completed and invoice generated successfully.');
            $this->resetCheckout();
        } catch (\Exception $e) {
            session()->flash('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function edit(int $id, BookingContract $bookingService)
    {
        $this->resetForm();
        $booking = Booking::with(['bookingServices', 'customer'])->findOrFail($id);

        $this->bookingId = $booking->id;
        $this->customer_id = $booking->customer_id;
        $this->customerSearch = $booking->customer->name;
        $this->barber_id = $booking->barber_id;
        $this->booking_date = $booking->booking_date->toDateString();
        $this->start_time = substr($booking->start_time, 0, 5);
        $this->status = $booking->status->value;
        $this->notes = $booking->notes ?? '';
        $this->selectedServices = $booking->bookingServices->pluck('service_id')->toArray();

        $this->isEditMode = true;
        $this->recalculateSlots();
        $this->isOpen = true;
    }

    public function save(BookingContract $bookingService)
    {
        $validatedData = $this->validate();
 
        $bookingData = [
            'customer_id' => $validatedData['customer_id'],
            'barber_id' => $validatedData['barber_id'],
            'booking_date' => $validatedData['booking_date'],
            'start_time' => $validatedData['start_time'],
            'status' => BookingStatus::from($validatedData['status']),
            'notes' => $validatedData['notes'] ?: null,
        ];
 
        try {
            if ($this->isEditMode && $this->bookingId) {
                $existing = Booking::findOrFail($this->bookingId);
                if (in_array($existing->status->value, ['completed', 'cancelled'])) {
                    throw new \Exception("Cannot modify a completed or cancelled booking.");
                }
                $bookingService->update($this->bookingId, $bookingData, $this->selectedServices);
                session()->flash('message', 'Booking updated successfully.');
            } else {
                $bookingService->create($bookingData, $this->selectedServices);
                session()->flash('message', 'Booking created successfully.');
            }
            $this->closeModal();
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }
 
    public function updateBookingStatus(int $id, string $statusValue, BookingContract $bookingService)
    {
        try {
            $existing = Booking::findOrFail($id);
            if (in_array($existing->status->value, ['completed', 'cancelled'])) {
                throw new \Exception("Cannot change status of a completed or cancelled booking.");
            }
            $status = BookingStatus::from($statusValue);
            $bookingService->updateStatus($id, $status);
            session()->flash('message', "Booking status updated to " . ucfirst($statusValue) . ".");
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }
 
    public function destroy(int $id, BookingContract $bookingService)
    {
        $existing = Booking::findOrFail($id);
        if (in_array($existing->status->value, ['completed', 'cancelled'])) {
            session()->flash('error', 'Cannot cancel a completed or already cancelled booking.');
            return;
        }
        $bookingService->cancel($id);
        session()->flash('message', 'Booking cancelled successfully.');
    }

    public function render(BookingContract $bookingService, EmployeeContract $employeeService)
    {
        $bookings = $bookingService->getBookingsForDate($this->filterDate);
        
        if (!empty($this->filterBarber)) {
            $bookings = $bookings->where('barber_id', $this->filterBarber);
        }

        $barbers = $employeeService->getAllActiveBarbers();
        
        $customersQuery = Customer::query();
        if (!empty($this->customerSearch)) {
            $customersQuery->where('name', 'like', '%' . $this->customerSearch . '%')
                ->orWhere('phone', 'like', '%' . $this->customerSearch . '%');
        }
        $customers = $customersQuery->orderBy('name')->get();

        $servicesQuery = Service::where('is_active', true);
        if (!empty($this->serviceSearch)) {
            $servicesQuery->where('name', 'like', '%' . $this->serviceSearch . '%')
                ->orWhere('description', 'like', '%' . $this->serviceSearch . '%');
        }
        $services = $servicesQuery->orderBy('name')->get();

        // Paginated list for bottom table
        $paginatedBookings = $bookingService->getPaginated(
            $this->search,
            $this->filterDate,
            $this->filterBarber,
            5
        );

        // Weekly schedule calculations
        $weekDates = [];
        $start = strtotime($this->filterWeekStart);
        for ($i = 0; $i < 7; $i++) {
            $weekDates[] = date('Y-m-d', strtotime("+{$i} days", $start));
        }

        $weekStart = $weekDates[0];
        $weekEnd = $weekDates[6];
        $weeklyBookings = Booking::with(['customer', 'barber', 'bookingServices.service'])
            ->whereBetween('booking_date', [$weekStart, $weekEnd])
            ->whereNotIn('status', [BookingStatus::CANCELLED, BookingStatus::NO_SHOW])
            ->get();

        return view('livewire.bookings.index', [
            'bookings' => $bookings,
            'barbers' => $barbers,
            'customers' => $customers,
            'services' => $services,
            'paginatedBookings' => $paginatedBookings,
            'weekDates' => $weekDates,
            'weeklyBookings' => $weeklyBookings,
        ])->layout('components.layouts.app');
    }
}
