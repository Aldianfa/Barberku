<?php

namespace Tests\Feature;

use App\Models\MembershipPackage;
use App\Contract\MembershipContract;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MembershipPackageCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_crud_membership_package(): void
    {
        $membershipService = app(MembershipContract::class);

        // 1. Create package
        $package = $membershipService->createPackage([
            'name' => 'Bronze Basic',
            'description' => '3 visits basic package',
            'price' => 90000,
            'duration_days' => 15,
            'visit_limit' => 3,
        ]);

        $this->assertDatabaseHas('membership_packages', [
            'id' => $package->id,
            'name' => 'Bronze Basic'
        ]);

        // 2. Update package
        $updated = $membershipService->updatePackage($package->id, [
            'name' => 'Bronze Basic Plus',
            'price' => 95000,
            'duration_days' => 15,
            'visit_limit' => 3,
        ]);

        $this->assertEquals('Bronze Basic Plus', $updated->name);
        $this->assertEquals(95000, $updated->price);

        // 3. Delete package
        $deleted = $membershipService->deletePackage($package->id);

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('membership_packages', ['id' => $package->id]);
    }
}
