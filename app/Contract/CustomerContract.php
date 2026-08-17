<?php

namespace App\Contract;

use App\Models\Customer;
use App\Models\CustomerNote;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerContract
{
    /**
     * Get paginated customers with search filter.
     */
    public function getPaginated(string $search = '', int $perPage = 10): LengthAwarePaginator;

    /**
     * Find a customer by ID with notes and visit history.
     */
    public function findWithDetails(int $id): Customer;

    /**
     * Create a new customer.
     */
    public function create(array $data): Customer;

    /**
     * Update an existing customer.
     */
    public function update(int $id, array $data): Customer;

    /**
     * Store or update customer hair notes.
     */
    public function saveNotes(int $customerId, array $noteData): CustomerNote;

    /**
     * Delete a customer and cascade relations.
     */
    public function delete(int $id): bool;
}
