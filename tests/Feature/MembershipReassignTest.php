<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\MembershipPackage;
use App\Enums\MembershipStatus;
use App\Contract\MembershipContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipReassignTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_cancel_and_delete_specific_membership(): void
    {
        // 1. Arrange
        $branch = Branch::create([
            'name' => 'Test Branch',
            'phone' => '0812',
            'address' => 'Test Address',
        ]);

        $customer = Customer::create([
            'customer_code' => 'CUST-TEST02',
            'name' => 'Jane Doe',
            'phone' => '0814',
            'gender' => 'female',
            'birthday' => '1995-05-05',
            'email' => 'jane@test.com',
            'notes' => 'Test Notes',
        ]);

        $package = MembershipPackage::create([
            'name' => 'Test Package 2',
            'description' => 'Test Description 2',
            'price' => 120000,
            'duration_days' => 30,
            'visit_limit' => 6,
        ]);

        $membershipService = app(MembershipContract::class);
        $membership = $membershipService->purchase($customer->id, $package->id);

        $this->assertEquals(MembershipStatus::ACTIVE, $membership->status);
        $this->assertEquals(6, $membership->remaining_visit);

        // 2. Act (Cancel)
        $cancelResult = $membershipService->cancel($membership->id);
        $membership->refresh();

        $this->assertTrue($cancelResult);
        $this->assertEquals(MembershipStatus::CANCELLED, $membership->status);

        // 3. Act (Delete)
        $deleteResult = $membershipService->delete($membership->id);

        $this->assertTrue($deleteResult);
        $this->assertDatabaseMissing('customer_memberships', ['id' => $membership->id]);
    }
}
