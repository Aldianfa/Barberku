<?php

namespace App\Livewire\Customers;

use App\Contract\CustomerContract;
use App\Models\Customer;
use Livewire\Component;

class Show extends Component
{
    public int $customerId;
    
    // Hair Note properties
    public string $hair_style = '';
    public string $hair_type = '';
    public string $allergy = '';
    public string $notes = '';

    protected array $rules = [
        'hair_style' => 'nullable|string|max:255',
        'hair_type' => 'nullable|string|max:255',
        'allergy' => 'nullable|string',
        'notes' => 'nullable|string',
    ];

    public function mount(int $id, CustomerContract $customerService)
    {
        $this->customerId = $id;
        $customer = $customerService->findWithDetails($id);
        
        $note = $customer->customerNotes->first();
        if ($note) {
            $this->hair_style = $note->hair_style ?? '';
            $this->hair_type = $note->hair_type ?? '';
            $this->allergy = $note->allergy ?? '';
            $this->notes = $note->notes ?? '';
        }
    }

    public function saveNotes(CustomerContract $customerService)
    {
        $validatedData = $this->validate();
        $customerService->saveNotes($this->customerId, $validatedData);
        session()->flash('message', 'Hair preference notes saved successfully.');
    }

    public function render(CustomerContract $customerService)
    {
        $customer = $customerService->findWithDetails($this->customerId);

        return view('livewire.customers.show', [
            'customer' => $customer
        ])->layout('components.layouts.app');
    }
}
