<?php

namespace App\Contract;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface EmployeeContract
{
    /**
     * Get paginated employees with search filter.
     */
    public function getPaginated(string $search = '', int $perPage = 10): LengthAwarePaginator;

    /**
     * Get all active barbers for schedule selection.
     */
    public function getAllActiveBarbers(): Collection;

    /**
     * Find an employee by ID with branch and user details.
     */
    public function findWithDetails(int $id): Employee;

    /**
     * Create a new employee and optional user login.
     */
    public function create(array $employeeData, array $userData = []): Employee;

    /**
     * Update an employee and optional user login.
     */
    public function update(int $id, array $employeeData, array $userData = []): Employee;

    /**
     * Delete an employee and their user login.
     */
    public function delete(int $id): bool;

    /**
     * Get all weekly schedules for an employee.
     */
    public function getSchedules(int $employeeId): Collection;

    /**
     * Update a single day's schedule for an employee.
     */
    public function updateSchedule(int $employeeId, int $dayOfWeek, array $scheduleData): \App\Models\EmployeeSchedule;

    /**
     * Initialize default schedules for a new employee.
     */
    public function initializeDefaultSchedules(int $employeeId): void;
}
