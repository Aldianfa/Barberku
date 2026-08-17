<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\MembershipPackage;
use App\Enums\MembershipStatus;
use App\Contract\CustomerContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_deletion_cascades_and_removes_memberships(): void
    {
        // 1. Arrange
        $branch = Branch::create([
            'name' => 'Test Branch',
            'phone' => '0812',
            'address' => 'Test Address',
        ]);

        $customer = Customer::create([
            'customer_code' => 'CUST-TEST01',
            'name' => 'John Doe',
            'phone' => '0813',
            'gender' => 'male',
            'birthday' => '1990-01-01',
            'email' => 'john@test.com',
            'notes' => 'Test Notes',
        ]);

        $package = MembershipPackage::create([
            'name' => 'Test Package',
            'description' => 'Test Description',
            'price' => 100000,
            'duration_days' => 30,
            'visit_limit' => 5,
        ]);

        $membership = CustomerMembership::create([
            'customer_id' => $customer->id,
            'membership_package_id' => $package->id,
            'purchase_date' => now()->toDateString(),
            'expired_date' => now()->addDays(30)->toDateString(),
            'remaining_visit' => 5,
            'status' => MembershipStatus::ACTIVE,
        ]);

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
        $this->assertDatabaseHas('customer_memberships', ['id' => $membership->id]);

        // 2. Act
        $customerService = app(CustomerContract::class);
        $result = $customerService->delete($customer->id);

        // 3. Assert
        $this->assertTrue($result);
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
        $this->assertDatabaseMissing('customer_memberships', ['id' => $membership->id]);
    }
}
