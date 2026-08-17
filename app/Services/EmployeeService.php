<?php

namespace App\Services;

use App\Contract\EmployeeContract;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmployeeService implements EmployeeContract
{
    public function getPaginated(string $search = '', int $perPage = 10): LengthAwarePaginator
    {
        $query = Employee::with(['branch', 'user']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('specialty', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    public function getAllActiveBarbers(): Collection
    {
        return Employee::where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('role', \App\Enums\EmployeeRole::BARBER);
            })
            ->get();
    }

    public function findWithDetails(int $id): Employee
    {
        return Employee::with(['branch', 'user'])->findOrFail($id);
    }

    public function create(array $employeeData, array $userData = []): Employee
    {
        return DB::transaction(function () use ($employeeData, $userData) {
            if (empty($employeeData['employee_code'])) {
                $employeeData['employee_code'] = 'EMP-' . strtoupper(Str::random(6));
            }

            $employee = Employee::create($employeeData);

            $this->initializeDefaultSchedules($employee->id);

            if (!empty($userData['username']) && !empty($userData['email'])) {
                User::create([
                    'employee_id' => $employee->id,
                    'username' => $userData['username'],
                    'email' => $userData['email'],
                    'password' => Hash::make($userData['password'] ?? 'password'),
                    'role' => $userData['role'] ?? \App\Enums\EmployeeRole::BARBER,
                    'is_active' => $userData['is_active'] ?? true,
                ]);
            }

            return $employee;
        });
    }

    public function update(int $id, array $employeeData, array $userData = []): Employee
    {
        return DB::transaction(function () use ($id, $employeeData, $userData) {
            $employee = Employee::findOrFail($id);
            $employee->update($employeeData);

            if (!empty($userData['username']) && !empty($userData['email'])) {
                $userFields = [
                    'username' => $userData['username'],
                    'email' => $userData['email'],
                    'role' => $userData['role'] ?? \App\Enums\EmployeeRole::BARBER,
                    'is_active' => $userData['is_active'] ?? true,
                ];

                if (!empty($userData['password'])) {
                    $userFields['password'] = Hash::make($userData['password']);
                }

                if ($employee->user) {
                    $employee->user->update($userFields);
                } else {
                    $userFields['employee_id'] = $employee->id;
                    User::create($userFields);
                }
            } else {
                if ($employee->user && isset($userData['is_active'])) {
                    $employee->user->update(['is_active' => $userData['is_active']]);
                }
            }

            return $employee;
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $employee = Employee::findOrFail($id);
            if ($employee->user) {
                $employee->user->delete();
            }
            return $employee->delete();
        });
    }

    public function getSchedules(int $employeeId): Collection
    {
        $employee = Employee::findOrFail($employeeId);
        if ($employee->schedules()->count() === 0) {
            $this->initializeDefaultSchedules($employeeId);
        }
        return $employee->schedules;
    }

    public function updateSchedule(int $employeeId, int $dayOfWeek, array $scheduleData): \App\Models\EmployeeSchedule
    {
        $employee = Employee::findOrFail($employeeId);
        return \App\Models\EmployeeSchedule::updateOrCreate(
            ['employee_id' => $employeeId, 'day_of_week' => $dayOfWeek],
            [
                'is_working' => $scheduleData['is_working'] ?? true,
                'start_time' => $scheduleData['start_time'] ?? '09:00:00',
                'end_time' => $scheduleData['end_time'] ?? '17:00:00',
            ]
        );
    }

    public function initializeDefaultSchedules(int $employeeId): void
    {
        for ($day = 0; $day <= 6; $day++) {
            $isWorking = ($day >= 1 && $day <= 5);
            \App\Models\EmployeeSchedule::updateOrCreate(
                ['employee_id' => $employeeId, 'day_of_week' => $day],
                [
                    'is_working' => $isWorking,
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                ]
            );
        }
    }
}
