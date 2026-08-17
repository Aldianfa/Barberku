<?php

namespace App\Services;

use App\Contract\MembershipContract;
use App\Models\CustomerMembership;
use App\Models\MembershipPackage;
use App\Enums\MembershipStatus;
use Illuminate\Database\Eloquent\Collection;

class MembershipService implements MembershipContract
{
    public function getPackages(): Collection
    {
        return MembershipPackage::all();
    }

    public function purchase(int $customerId, int $packageId): CustomerMembership
    {
        $package = MembershipPackage::findOrFail($packageId);

        // Cancel previous active memberships
        CustomerMembership::where('customer_id', $customerId)
            ->where('status', MembershipStatus::ACTIVE)
            ->update(['status' => MembershipStatus::CANCELLED]);

        return CustomerMembership::create([
            'customer_id' => $customerId,
            'membership_package_id' => $package->id,
            'purchase_date' => now()->toDateString(),
            'expired_date' => now()->addDays($package->duration_days)->toDateString(),
            'remaining_visit' => $package->visit_limit,
            'status' => MembershipStatus::ACTIVE,
        ]);
    }

    public function getActiveMembership(int $customerId): ?CustomerMembership
    {
        $membership = CustomerMembership::with('membershipPackage')
            ->where('customer_id', $customerId)
            ->where('status', MembershipStatus::ACTIVE)
            ->first();

        if ($membership) {
            // Check if expired
            if (now()->toDateString() > $membership->expired_date->toDateString()) {
                $membership->update(['status' => MembershipStatus::EXPIRED]);
                return null;
            }

            // Check if visits left
            if ($membership->remaining_visit <= 0) {
                $membership->update(['status' => MembershipStatus::EXPIRED]);
                return null;
            }

            return $membership;
        }

        return null;
    }

    public function recordVisit(int $customerId): bool
    {
        $membership = $this->getActiveMembership($customerId);

        if ($membership && $membership->remaining_visit > 0) {
            $membership->decrement('remaining_visit');
            
            if ($membership->remaining_visit <= 0) {
                $membership->update(['status' => MembershipStatus::EXPIRED]);
            }
            
            return true;
        }

        return false;
    }

    public function cancel(int $id): bool
    {
        $membership = CustomerMembership::findOrFail($id);
        $membership->status = MembershipStatus::CANCELLED;
        return $membership->save();
    }

    public function delete(int $id): bool
    {
        $membership = CustomerMembership::findOrFail($id);
        return $membership->delete();
    }

    public function createPackage(array $data): MembershipPackage
    {
        return MembershipPackage::create($data);
    }

    public function updatePackage(int $id, array $data): MembershipPackage
    {
        $package = MembershipPackage::findOrFail($id);
        $package->update($data);
        return $package;
    }

    public function deletePackage(int $id): bool
    {
        $package = MembershipPackage::findOrFail($id);
        return $package->delete();
    }
}
