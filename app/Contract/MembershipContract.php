<?php

namespace App\Contract;

use App\Models\CustomerMembership;
use App\Models\MembershipPackage;
use Illuminate\Database\Eloquent\Collection;

interface MembershipContract
{
    /**
     * Get all active membership packages.
     */
    public function getPackages(): Collection;

    /**
     * Subscribe a customer to a package.
     */
    public function purchase(int $customerId, int $packageId): CustomerMembership;

    /**
     * Get active membership for a customer (if valid).
     */
    public function getActiveMembership(int $customerId): ?CustomerMembership;

    /**
     * Record a visit usage on customer membership.
     */
    public function recordVisit(int $customerId): bool;

    /**
     * Cancel a specific customer membership.
     */
    public function cancel(int $id): bool;

    /**
     * Delete a specific customer membership record.
     */
    public function delete(int $id): bool;

    /**
     * Create a new membership package.
     */
    public function createPackage(array $data): MembershipPackage;

    /**
     * Update an existing membership package.
     */
    public function updatePackage(int $id, array $data): MembershipPackage;

    /**
     * Delete a membership package.
     */
    public function deletePackage(int $id): bool;
}
