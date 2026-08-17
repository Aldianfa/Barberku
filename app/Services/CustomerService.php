<?php

namespace App\Services;

use App\Contract\CustomerContract;
use App\Models\Customer;
use App\Models\CustomerNote;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class CustomerService implements CustomerContract
{
    public function getPaginated(string $search = '', int $perPage = 10): LengthAwarePaginator
    {
        $query = Customer::query();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function findWithDetails(int $id): Customer
    {
        return Customer::with(['customerNotes', 'memberships.membershipPackage', 'sales.branch', 'sales.cashier', 'bookings.barber'])->findOrFail($id);
    }

    public function create(array $data): Customer
    {
        if (empty($data['customer_code'])) {
            $data['customer_code'] = 'CUST-' . strtoupper(Str::random(6));
        }

        return Customer::create($data);
    }

    public function update(int $id, array $data): Customer
    {
        $customer = Customer::findOrFail($id);
        $customer->update($data);
        return $customer;
    }

    public function saveNotes(int $customerId, array $noteData): CustomerNote
    {
        return CustomerNote::updateOrCreate(
            ['customer_id' => $customerId],
            [
                'hair_style' => $noteData['hair_style'] ?? null,
                'hair_type' => $noteData['hair_type'] ?? null,
                'allergy' => $noteData['allergy'] ?? null,
                'notes' => $noteData['notes'] ?? null,
            ]
        );
    }

    public function delete(int $id): bool
    {
        $customer = Customer::findOrFail($id);
        return $customer->delete();
    }
}
