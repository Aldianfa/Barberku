<?php

namespace App\Livewire\Memberships;

use App\Contract\MembershipContract;
use App\Contract\CustomerContract;
use App\Models\CustomerMembership;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public bool $isOpen = false;
    
    // Form fields for subscribing customer
    public ?int $selectedCustomerId = null;
    public ?int $selectedPackageId = null;

    protected $rules = [
        'selectedCustomerId' => 'required|exists:customers,id',
        'selectedPackageId' => 'required|exists:membership_packages,id',
    ];

    // Form fields for package CRUD
    public bool $isPackageModalOpen = false;
    public bool $isPackageEditMode = false;
    public ?int $packageId = null;
    public string $packageName = '';
    public string $packageDescription = '';
    public int $packagePrice = 0;
    public int $packageDurationDays = 30;
    public int $packageVisitLimit = 10;

    protected function packageRules(): array
    {
        return [
            'packageName' => 'required|string|max:255',
            'packageDescription' => 'nullable|string',
            'packagePrice' => 'required|numeric|min:0',
            'packageDurationDays' => 'required|integer|min:1',
            'packageVisitLimit' => 'required|integer|min:1',
        ];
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
        $this->selectedCustomerId = null;
        $this->selectedPackageId = null;
        $this->resetValidation();
    }

    public function subscribe(MembershipContract $membershipService)
    {
        $this->validate();

        $membershipService->purchase($this->selectedCustomerId, $this->selectedPackageId);
        
        session()->flash('message', 'Membership successfully purchased for customer.');
        
        $this->closeModal();
        $this->resetForm();
    }

    public function cancelMembership(int $id, MembershipContract $membershipService)
    {
        $membershipService->cancel($id);
        session()->flash('message', 'Membership cancelled successfully.');
    }

    public function deleteMembership(int $id, MembershipContract $membershipService)
    {
        $membershipService->delete($id);
        session()->flash('message', 'Membership record deleted successfully.');
    }

    public function openPackageModal()
    {
        $this->resetPackageForm();
        $this->isPackageModalOpen = true;
    }

    public function closePackageModal()
    {
        $this->isPackageModalOpen = false;
    }

    public function resetPackageForm()
    {
        $this->packageId = null;
        $this->packageName = '';
        $this->packageDescription = '';
        $this->packagePrice = 0;
        $this->packageDurationDays = 30;
        $this->packageVisitLimit = 10;
        $this->isPackageEditMode = false;
        $this->resetValidation();
    }

    public function editPackage(int $id, MembershipContract $membershipService)
    {
        $package = \App\Models\MembershipPackage::findOrFail($id);
        $this->packageId = $package->id;
        $this->packageName = $package->name;
        $this->packageDescription = $package->description ?? '';
        $this->packagePrice = (int) $package->price;
        $this->packageDurationDays = $package->duration_days;
        $this->packageVisitLimit = $package->visit_limit;

        $this->isPackageEditMode = true;
        $this->isPackageModalOpen = true;
    }

    public function savePackage(MembershipContract $membershipService)
    {
        $this->validate($this->packageRules());

        $data = [
            'name' => $this->packageName,
            'description' => $this->packageDescription,
            'price' => $this->packagePrice,
            'duration_days' => $this->packageDurationDays,
            'visit_limit' => $this->packageVisitLimit,
        ];

        if ($this->isPackageEditMode && $this->packageId) {
            $membershipService->updatePackage($this->packageId, $data);
            session()->flash('message', 'Membership package updated successfully.');
        } else {
            $membershipService->createPackage($data);
            session()->flash('message', 'Membership package created successfully.');
        }

        $this->closePackageModal();
        $this->resetPackageForm();
    }

    public function destroyPackage(int $id, MembershipContract $membershipService)
    {
        $membershipService->deletePackage($id);
        session()->flash('message', 'Membership package deleted successfully.');
    }

    public function render(MembershipContract $membershipService)
    {
        $packages = $membershipService->getPackages();
        
        $memberships = CustomerMembership::with('customer', 'membershipPackage')
            ->latest()
            ->paginate(10);

        $customers = \App\Models\Customer::orderBy('name')->get();

        return view('livewire.memberships.index', [
            'packages' => $packages,
            'memberships' => $memberships,
            'customers' => $customers
        ])->layout('components.layouts.app');
    }
}
