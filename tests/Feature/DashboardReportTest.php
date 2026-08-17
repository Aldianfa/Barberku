<?php

namespace Tests\Feature;

use App\Contract\ReportContract;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use App\Models\Customer;
use App\Models\MembershipPackage;
use App\Models\CustomerMembership;
use App\Models\Booking;
use App\Models\Sale;
use App\Models\EmployeeSchedule;
use App\Enums\EmployeeRole;
use App\Enums\MembershipStatus;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use App\Models\SaleItem;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardReportTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;

    protected function setUp(): void
    {
        parent::setUp();

        $this->branch = Branch::create([
            'name' => 'Main Test Branch',
            'phone' => '08123456789',
            'address' => 'Test Address 123',
        ]);
    }

    public function test_dashboard_stats_and_reporting(): void
    {
        $reportService = app(ReportContract::class);

        // 1. Create a Barber Employee & User
        $barberEmployee = Employee::create([
            'branch_id' => $this->branch->id,
            'employee_code' => 'EMP-BAR-999',
            'name' => 'Test Barber',
            'phone' => '0811111111',
            'gender' => 'male',
            'birth_date' => '1990-01-01',
            'specialty' => 'Haircut',
            'hire_date' => '2020-01-01',
            'is_active' => true,
        ]);

        User::create([
            'employee_id' => $barberEmployee->id,
            'username' => 'testbarber',
            'email' => 'barber@test.com',
            'password' => bcrypt('password'),
            'role' => EmployeeRole::BARBER,
            'is_active' => true,
        ]);

        // 2. Create a Cashier Employee & User
        $cashierEmployee = Employee::create([
            'branch_id' => $this->branch->id,
            'employee_code' => 'EMP-CSH-999',
            'name' => 'Test Cashier',
            'phone' => '0822222222',
            'gender' => 'female',
            'birth_date' => '1992-02-02',
            'specialty' => 'Cashiering',
            'hire_date' => '2021-01-01',
            'is_active' => true,
        ]);

        User::create([
            'employee_id' => $cashierEmployee->id,
            'username' => 'testcashier',
            'email' => 'cashier@test.com',
            'password' => bcrypt('password'),
            'role' => EmployeeRole::CASHIER,
            'is_active' => true,
        ]);

        // 3. Create a Customer
        $customer = Customer::create([
            'customer_code' => 'CUST-001',
            'name' => 'John Doe',
            'phone' => '0812345678',
            'email' => 'john@doe.com',
        ]);

        // 4. Create Active Membership Package & subscription
        $package = MembershipPackage::create([
            'name' => 'VIP Gold',
            'description' => 'Test package description',
            'price' => 200000,
            'duration_days' => 30,
            'visit_limit' => 5,
        ]);

        $cm = CustomerMembership::create([
            'customer_id' => $customer->id,
            'membership_package_id' => $package->id,
            'purchase_date' => Carbon::today()->toDateString(),
            'expired_date' => Carbon::today()->addDays(30)->toDateString(),
            'remaining_visit' => 5,
            'status' => MembershipStatus::ACTIVE,
        ]);
        $cm->created_at = Carbon::now()->subMinutes(10);
        $cm->save();

        // 5. Create a Booking for Today (Completed so it counts in Top Barbers & Utilization)
        $booking = Booking::create([
            'booking_no' => 'BK-0001',
            'customer_id' => $customer->id,
            'barber_id' => $barberEmployee->id,
            'booking_date' => Carbon::today()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => BookingStatus::COMPLETED,
        ]);
        $booking->created_at = Carbon::now()->subMinutes(5);
        $booking->save();

        // 6. Create a Paid Sale for Today
        $sale = Sale::create([
            'invoice_no' => 'INV-0001',
            'branch_id' => $this->branch->id,
            'customer_id' => $customer->id,
            'cashier_id' => $cashierEmployee->id,
            'subtotal' => 150000,
            'discount' => 0,
            'membership_discount' => 0,
            'tax' => 15000,
            'grand_total' => 165000,
            'payment_status' => PaymentStatus::PAID,
            'paid_at' => Carbon::now(),
        ]);
        $sale->created_at = Carbon::now();
        $sale->save();

        // Create Payment record for Payment Method distribution checks
        \App\Models\Payment::create([
            'sale_id' => $sale->id,
            'payment_method' => PaymentMethod::CASH,
            'amount' => 165000,
            'reference_no' => 'REF-CASH-001',
        ]);

        // Create Service and SaleItem for Top Services checks
        $serviceCategory = \App\Models\ServiceCategory::create(['name' => 'Haircuts']);
        $service = \App\Models\Service::create([
            'category_id' => $serviceCategory->id,
            'name' => 'Premium Haircut',
            'description' => 'Test description',
            'duration' => 30,
            'price' => 150000,
            'is_active' => true,
        ]);

        SaleItem::create([
            'sale_id' => $sale->id,
            'service_id' => $service->id,
            'qty' => 1,
            'price' => 150000,
            'subtotal' => 150000,
        ]);

        // 7. Verify Dashboard Stats
        $stats = $reportService->getDashboardStats(Carbon::today()->toDateString(), Carbon::today()->toDateString());
        $this->assertEquals(165000, $stats['revenue_today']);
        $this->assertEquals(165000, $stats['revenue_month']);
        $this->assertEquals(1, $stats['total_transactions']);
        $this->assertEquals(1, $stats['total_customers']);
        $this->assertEquals(1, $stats['new_customers']);
        $this->assertEquals(0, $stats['returning_customers']);
        $this->assertEquals(1, $stats['total_bookings']);
        $this->assertEquals(1, $stats['membership_active']);
        $this->assertEquals(5, $stats['package_remaining']);
        $this->assertEquals(0, $stats['pending_payment']);
        $this->assertEquals(1, $stats['walkin_count']);
        $this->assertEquals(0, $stats['booking_sales_count']);
        $this->assertEquals(165000, $stats['payment_methods']['cash']);
        $this->assertEquals('Premium Haircut', $stats['top_services'][0]['name']);
        $this->assertEquals('Test Barber', $stats['top_barbers'][0]['name']);

        // 8. Verify Revenue Trend
        $trend = $reportService->getRevenueTrend(Carbon::today()->subDays(6)->toDateString(), Carbon::today()->toDateString());
        $this->assertCount(7, $trend);
        $todayTrend = collect($trend)->firstWhere('date', Carbon::today()->toDateString());
        $this->assertNotNull($todayTrend);
        $this->assertEquals(165000, $todayTrend['total']);

        // 9. Verify Barber Utilization
        // Create working schedule for target barber
        $dayOfWeek = Carbon::today()->dayOfWeek;
        EmployeeSchedule::create([
            'employee_id' => $barberEmployee->id,
            'day_of_week' => $dayOfWeek,
            'is_working' => true,
            'start_time' => '09:00:00',
            'end_time' => '17:00:00', // 8 hours = 480 minutes
        ]);

        $utilization = $reportService->getBarberUtilization(Carbon::today()->toDateString(), Carbon::today()->toDateString());
        $this->assertCount(1, $utilization);
        $this->assertEquals('Test Barber', $utilization[0]['name']);
        $this->assertEquals(60, $utilization[0]['booked_minutes']); // 10:00 to 11:00 = 60 minutes
        $this->assertEquals(480, $utilization[0]['shift_minutes']);
        $this->assertEquals(12.5, $utilization[0]['utilization_rate']); // (60/480)*100 = 12.5%

        // 10. Verify Unified Activities Feed
        $feed = $reportService->getRecentOperationsFeed(Carbon::today()->toDateString(), Carbon::today()->toDateString(), 10);
        $this->assertCount(3, $feed); // 1 booking, 1 sale, 1 membership
        
        // Assert sorting (all created / paid today, should be returned correctly)
        $this->assertEquals('sale_completed', $feed[0]['type']); // Sales paid_at is now() which has the latest time
        $this->assertEquals('INV-0001', substr($feed[0]['description'], 9, 8));

        // 11. Test Web Printing and CSV Export
        $user = User::where('username', 'testbarber')->first();
        
        $response = $this->actingAs($user)->get(route('reports.print', [
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->toDateString()
        ]));
        $response->assertStatus(200);
        $response->assertViewIs('reports.print');

        \Livewire\Livewire::actingAs($user)
            ->test(\App\Livewire\Dashboard::class)
            ->call('exportCSV')
            ->assertFileDownloaded();
    }

    public function test_barber_dashboard_view_and_actions(): void
    {
        // 1. Create a Barber Employee & User
        $barberEmployee = Employee::create([
            'branch_id' => $this->branch->id,
            'employee_code' => 'EMP-BAR-111',
            'name' => 'Barber John',
            'phone' => '08122334455',
            'gender' => 'male',
            'birth_date' => '1990-01-01',
            'specialty' => 'Haircut',
            'hire_date' => '2025-01-01',
            'is_active' => true,
        ]);

        $barberUser = User::create([
            'employee_id' => $barberEmployee->id,
            'username' => 'barberjohn',
            'email' => 'john@barberku.com',
            'password' => bcrypt('password'),
            'role' => EmployeeRole::BARBER,
            'is_active' => true,
        ]);

        // 2. Create customer and booking
        $customer = Customer::create([
            'customer_code' => 'CUST-333',
            'name' => 'John Client',
            'phone' => '082233445566',
        ]);

        $booking = Booking::create([
            'booking_no' => 'B-777',
            'customer_id' => $customer->id,
            'barber_id' => $barberEmployee->id,
            'booking_date' => Carbon::today()->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'status' => BookingStatus::BOOKED,
        ]);

        // 3. Render Dashboard Livewire component as Barber and verify properties
        \Livewire\Livewire::actingAs($barberUser)
            ->test(\App\Livewire\Dashboard::class)
            ->assertViewHas('isBarber', true)
            ->assertViewHas('barberRevenueToday', 0.0)
            ->assertSee('John Client')
            // Test updating booking status to IN_SERVICE
            ->call('updateBookingStatus', $booking->id, 'in_service')
            ->assertHasNoErrors();

        // 4. Assert that booking status was updated in database
        $this->assertEquals(BookingStatus::IN_SERVICE, $booking->fresh()->status);
    }
}
