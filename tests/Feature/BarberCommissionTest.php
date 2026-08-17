<?php

namespace Tests\Feature;

use App\Contract\POSContract;
use App\Contract\ReportContract;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Employee;
use App\Models\Branch;
use App\Models\Customer;
use App\Enums\PaymentMethod;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarberCommissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_barber_commission_calculations(): void
    {
        // 1. Setup Branch, Customer, cashier (Employee), and barber (Employee)
        $branch = Branch::create([
            'name' => 'Test Branch',
            'address' => 'Test Address',
            'phone' => '1234567890',
        ]);

        $customer = Customer::create([
            'customer_code' => 'CUST001',
            'name' => 'John Doe',
            'phone' => '08123456789',
            'gender' => 'male',
        ]);

        $cashier = Employee::create([
            'branch_id' => $branch->id,
            'employee_code' => 'EMP001',
            'name' => 'Cashier Employee',
            'phone' => '08211111111',
            'gender' => 'male',
            'specialty' => 'Cashier',
            'hire_date' => now(),
            'is_active' => true,
        ]);

        $barber = Employee::create([
            'branch_id' => $branch->id,
            'employee_code' => 'EMP002',
            'name' => 'Barber Employee',
            'phone' => '08222222222',
            'gender' => 'male',
            'specialty' => 'Senior Barber',
            'hire_date' => now(),
            'is_active' => true,
        ]);

        \App\Models\User::create([
            'employee_id' => $barber->id,
            'username' => 'testbarber',
            'email' => 'barber@test.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => \App\Enums\EmployeeRole::BARBER,
            'is_active' => true,
        ]);

        // 2. Setup Services with flat and percentage commissions
        $category = ServiceCategory::create(['name' => 'Haircuts']);
        
        $flatService = Service::create([
            'category_id' => $category->id,
            'name' => 'Flat Comm Service',
            'duration' => 30,
            'price' => 50000,
            'is_active' => true,
            'commission_type' => 'flat',
            'commission_value' => 15000, // Rp 15.000 flat commission per item
        ]);

        $percentService = Service::create([
            'category_id' => $category->id,
            'name' => 'Percent Comm Service',
            'duration' => 30,
            'price' => 80000,
            'is_active' => true,
            'commission_type' => 'percentage',
            'commission_value' => 20, // 20% commission on item subtotal
        ]);

        $posService = app(POSContract::class);

        // 3. Process Checkout with flat commission service
        $sale1 = $posService->processCheckout([
            'customer_id' => $customer->id,
            'cashier_id' => $cashier->id,
            'branch_id' => $branch->id,
            'barber_id' => $barber->id,
            'subtotal' => 100000, // 2 qty * 50k
            'discount' => 0,
            'tax' => 11000,
            'grand_total' => 111000,
            'payment_method' => PaymentMethod::CASH->value,
            'amount_paid' => 150000,
            'reference_no' => null,
            'use_membership' => false,
            'items' => [
                [
                    'type' => 'service',
                    'id' => $flatService->id,
                    'qty' => 2,
                    'price' => 50000,
                    'discount' => 0,
                    'subtotal' => 100000,
                ]
            ]
        ]);

        // Verify database records for Flat commission
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale1->id,
            'service_id' => $flatService->id,
            'barber_id' => $barber->id,
            'commission_earned' => 30000, // 15000 * 2
        ]);

        // 4. Process Checkout with percentage commission service (with item-level discount)
        $sale2 = $posService->processCheckout([
            'customer_id' => $customer->id,
            'cashier_id' => $cashier->id,
            'branch_id' => $branch->id,
            'barber_id' => $barber->id,
            'subtotal' => 70000, // (80000 price - 10000 discount) * 1 qty
            'discount' => 0,
            'tax' => 7700,
            'grand_total' => 77700,
            'payment_method' => PaymentMethod::CASH->value,
            'amount_paid' => 100000,
            'reference_no' => null,
            'use_membership' => false,
            'items' => [
                [
                    'type' => 'service',
                    'id' => $percentService->id,
                    'qty' => 1,
                    'price' => 80000,
                    'discount' => 10000,
                    'subtotal' => 70000,
                ]
            ]
        ]);

        // Verify database records for Percentage commission (applied after discount: 70000 subtotal * 20% = 14000)
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale2->id,
            'service_id' => $percentService->id,
            'barber_id' => $barber->id,
            'commission_earned' => 14000,
        ]);

        // 5. Verify Report Statistics
        $reportService = app(ReportContract::class);
        $commissions = $reportService->getBarberCommissions(date('Y-m-d'), date('Y-m-d'));

        $barberReport = collect($commissions)->firstWhere('barber_id', $barber->id);
        $this->assertNotNull($barberReport);
        $this->assertEquals(44000, $barberReport['total_commission']); // 30000 + 14000
        $this->assertCount(2, $barberReport['transactions']);
    }
}
