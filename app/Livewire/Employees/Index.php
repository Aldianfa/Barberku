<?php

namespace App\Livewire\Employees;

use App\Contract\EmployeeContract;
use App\Models\Branch;
use App\Enums\EmployeeRole;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $isOpen = false;
    public bool $isEditMode = false;

    // Tabs
    public string $activeTab = 'directory'; // 'directory' or 'roster'

    // Employee Form Fields
    public ?int $employeeId = null;
    public ?int $branch_id = null;
    public string $employee_code = '';
    public string $name = '';
    public string $phone = '';
    public string $gender = 'male';
    public ?string $birth_date = null;
    public string $specialty = '';
    public ?string $hire_date = null;
    public bool $is_active = true;

    // User Form Fields (Login Account)
    public bool $enable_login = false;
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'barber';

    // Roster Edit Properties
    public bool $isRosterOpen = false;
    public ?int $rosterEmployeeId = null;
    public string $rosterEmployeeName = '';
    public int $rosterDayOfWeek = 1;
    public string $rosterDayName = '';
    public bool $rosterIsWorking = true;
    public string $rosterStartTime = '09:00';
    public string $rosterEndTime = '17:00';

    protected function rules(): array
    {
        $rules = [
            'branch_id' => 'required|exists:branches,id',
            'employee_code' => 'nullable|string|unique:employees,employee_code,' . ($this->employeeId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'gender' => 'nullable|string|in:male,female',
            'birth_date' => 'nullable|date',
            'specialty' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'is_active' => 'required|boolean',
        ];

        if ($this->enable_login) {
            $userId = null;
            if ($this->employeeId) {
                $employee = \App\Models\Employee::find($this->employeeId);
                if ($employee && $employee->user) {
                    $userId = $employee->user->id;
                }
            }
            $rules['username'] = 'required|string|max:50|unique:users,username,' . ($userId ?? 'NULL');
            $rules['email'] = 'required|email|max:255|unique:users,email,' . ($userId ?? 'NULL');
            $rules['password'] = $this->isEditMode ? 'nullable|string|min:6' : 'required|string|min:6';
            $rules['role'] = 'required|string|in:owner,developer,cashier,barber';
        }

        return $rules;
    }

    public function mount()
    {
        $branch = Branch::first();
        if ($branch) {
            $this->branch_id = $branch->id;
        }
        $this->hire_date = date('Y-m-d');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetForm();
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function resetForm()
    {
        $this->employeeId = null;
        $branch = Branch::first();
        $this->branch_id = $branch ? $branch->id : null;
        $this->employee_code = '';
        $this->name = '';
        $this->phone = '';
        $this->gender = 'male';
        $this->birth_date = null;
        $this->specialty = '';
        $this->hire_date = date('Y-m-d');
        $this->is_active = true;

        $this->enable_login = false;
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'barber';

        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function edit(int $id, EmployeeContract $employeeService)
    {
        $this->resetForm();
        $employee = $employeeService->findWithDetails($id);

        $this->employeeId = $employee->id;
        $this->branch_id = $employee->branch_id;
        $this->employee_code = $employee->employee_code;
        $this->name = $employee->name;
        $this->phone = $employee->phone ?? '';
        $this->gender = $employee->gender ?? 'male';
        $this->birth_date = $employee->birth_date ? $employee->birth_date->toDateString() : null;
        $this->specialty = $employee->specialty ?? '';
        $this->hire_date = $employee->hire_date ? $employee->hire_date->toDateString() : null;
        $this->is_active = (bool) $employee->is_active;

        if ($employee->user) {
            $this->enable_login = true;
            $this->username = $employee->user->username;
            $this->email = $employee->user->email;
            $this->role = $employee->user->role->value;
            $this->password = '';
        }

        $this->isEditMode = true;
        $this->isOpen = true;
    }

    public function save(EmployeeContract $employeeService)
    {
        $validatedData = $this->validate();

        $employeeData = [
            'branch_id' => $validatedData['branch_id'],
            'employee_code' => $validatedData['employee_code'] ?: null,
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'] ?: null,
            'gender' => $validatedData['gender'] ?: null,
            'birth_date' => $validatedData['birth_date'] ?: null,
            'specialty' => $validatedData['specialty'] ?: null,
            'hire_date' => $validatedData['hire_date'] ?: null,
            'is_active' => $validatedData['is_active'],
        ];

        $userData = [];
        if ($this->enable_login) {
            $userData = [
                'username' => $validatedData['username'],
                'email' => $validatedData['email'],
                'role' => $validatedData['role'],
                'is_active' => $validatedData['is_active'],
            ];
            if (!empty($validatedData['password'])) {
                $userData['password'] = $validatedData['password'];
            }
        }

        if ($this->isEditMode && $this->employeeId) {
            $employeeService->update($this->employeeId, $employeeData, $userData);
            session()->flash('message', 'Employee updated successfully.');
        } else {
            $employeeService->create($employeeData, $userData);
            session()->flash('message', 'Employee created successfully.');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function destroy(int $id, EmployeeContract $employeeService)
    {
        $employeeService->delete($id);
        session()->flash('message', 'Employee deleted successfully.');
    }

    // Roster Event Handlers
    public function editRosterDay(int $employeeId, int $dayOfWeek, EmployeeContract $employeeService)
    {
        $employee = $employeeService->findWithDetails($employeeId);
        $this->rosterEmployeeId = $employee->id;
        $this->rosterEmployeeName = $employee->name;
        $this->rosterDayOfWeek = $dayOfWeek;

        $days = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];
        $this->rosterDayName = $days[$dayOfWeek] ?? 'Unknown';

        // Lazy load/retrieve roster schedules
        $schedules = $employeeService->getSchedules($employeeId);
        $schedule = $schedules->where('day_of_week', $dayOfWeek)->first();

        if ($schedule) {
            $this->rosterIsWorking = (bool) $schedule->is_working;
            $this->rosterStartTime = substr($schedule->start_time, 0, 5);
            $this->rosterEndTime = substr($schedule->end_time, 0, 5);
        } else {
            $this->rosterIsWorking = ($dayOfWeek >= 1 && $dayOfWeek <= 5);
            $this->rosterStartTime = '09:00';
            $this->rosterEndTime = '17:00';
        }

        $this->isRosterOpen = true;
    }

    public function closeRosterModal()
    {
        $this->isRosterOpen = false;
    }

    public function saveRosterDay(EmployeeContract $employeeService)
    {
        $this->validate([
            'rosterIsWorking' => 'required|boolean',
            'rosterStartTime' => 'required',
            'rosterEndTime' => 'required',
        ]);

        $employeeService->updateSchedule(
            $this->rosterEmployeeId,
            $this->rosterDayOfWeek,
            [
                'is_working' => $this->rosterIsWorking,
                'start_time' => $this->rosterStartTime,
                'end_time' => $this->rosterEndTime,
            ]
        );

        $this->isRosterOpen = false;
        session()->flash('message', 'Roster shift updated successfully.');
    }

    public function render(EmployeeContract $employeeService)
    {
        $employees = $employeeService->getPaginated($this->search, 10);
        
        // Trigger schedule generation check for each employee on the page
        foreach ($employees as $employee) {
            $employeeService->getSchedules($employee->id);
        }

        $branches = Branch::all();
        $roles = EmployeeRole::cases();

        return view('livewire.employees.index', [
            'employees' => $employees,
            'branches' => $branches,
            'roles' => $roles,
        ])->layout('components.layouts.app');
    }
}
