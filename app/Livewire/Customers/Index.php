<?php

namespace App\Livewire\Customers;

use App\Contract\CustomerContract;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $isOpen = false;
    public bool $isEditMode = false;
    
    // Form fields
    public ?int $customerId = null;
    public string $customer_code = '';
    public string $name = '';
    public string $phone = '';
    public string $gender = 'male';
    public ?string $birthday = null;
    public string $email = '';
    public string $notes = '';

    protected function rules(): array
    {
        return [
            'customer_code' => 'nullable|string|unique:customers,customer_code,' . ($this->customerId ?? 'NULL'),
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'gender' => 'required|string|in:male,female',
            'birthday' => 'nullable|date',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ];
    }

    public function updatingSearch()
    {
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
        $this->customerId = null;
        $this->customer_code = '';
        $this->name = '';
        $this->phone = '';
        $this->gender = 'male';
        $this->birthday = null;
        $this->email = '';
        $this->notes = '';
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function edit(int $id, CustomerContract $customerService)
    {
        $customer = $customerService->findWithDetails($id);
        $this->customerId = $customer->id;
        $this->customer_code = $customer->customer_code;
        $this->name = $customer->name;
        $this->phone = $customer->phone ?? '';
        $this->gender = $customer->gender ?? 'male';
        $this->birthday = $customer->birthday ? $customer->birthday->toDateString() : null;
        $this->email = $customer->email ?? '';
        $this->notes = $customer->notes ?? '';
        
        $this->isEditMode = true;
        $this->isOpen = true;
    }

    public function save(CustomerContract $customerService)
    {
        $validatedData = $this->validate();

        if ($this->isEditMode && $this->customerId) {
            $customerService->update($this->customerId, $validatedData);
            session()->flash('message', 'Customer updated successfully.');
        } else {
            $customerService->create($validatedData);
            session()->flash('message', 'Customer created successfully.');
        }

        $this->closeModal();
        $this->resetForm();
    }

    public function destroy(int $id, CustomerContract $customerService)
    {
        $customerService->delete($id);
        session()->flash('message', 'Customer and all associated records deleted successfully.');
    }

    public function render(CustomerContract $customerService)
    {
        $customers = $customerService->getPaginated($this->search, 10);

        return view('livewire.customers.index', [
            'customers' => $customers
        ])->layout('components.layouts.app');
    }
}
