<?php

namespace App\Livewire\Services;

use App\Contract\ServiceCatalogContract;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // View states
    public string $activeTab = 'services'; // 'services' or 'categories'
    public string $search = '';
    public ?int $selectedCategoryId = null;

    // Modals
    public bool $isCategoryModalOpen = false;
    public bool $isServiceModalOpen = false;
    public bool $isEditMode = false;

    // Service Category Form fields
    public ?int $catId = null;
    public string $catName = '';

    // Service Form fields
    public ?int $serviceId = null;
    public ?int $serviceCategoryId = null;
    public string $serviceName = '';
    public string $serviceDescription = '';
    public int $serviceDuration = 30;
    public float $servicePrice = 0.0;
    public bool $serviceIsActive = true;
    public string $serviceCommissionType = 'percentage';
    public float $serviceCommissionValue = 0.0;

    protected function rules(): array
    {
        if ($this->activeTab === 'categories') {
            return [
                'catName' => 'required|string|max:255',
            ];
        }

        return [
            'serviceCategoryId' => 'required|exists:service_categories,id',
            'serviceName' => 'required|string|max:255',
            'serviceDescription' => 'nullable|string',
            'serviceDuration' => 'required|integer|min:1',
            'servicePrice' => 'required|numeric|min:0',
            'serviceIsActive' => 'required|boolean',
            'serviceCommissionType' => 'required|in:percentage,flat',
            'serviceCommissionValue' => 'required|numeric|min:0',
        ];
    }

    public function updatedActiveTab()
    {
        $this->resetPage();
        $this->search = '';
        $this->selectedCategoryId = null;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openCategoryModal()
    {
        $this->resetCategoryForm();
        $this->isCategoryModalOpen = true;
    }

    public function closeCategoryModal()
    {
        $this->isCategoryModalOpen = false;
    }

    public function resetCategoryForm()
    {
        $this->catId = null;
        $this->catName = '';
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function openServiceModal()
    {
        $this->resetServiceForm();
        $this->isServiceModalOpen = true;
    }

    public function closeServiceModal()
    {
        $this->isServiceModalOpen = false;
    }

    public function resetServiceForm()
    {
        $this->serviceId = null;
        $this->serviceCategoryId = $this->selectedCategoryId ?? null;
        $this->serviceName = '';
        $this->serviceDescription = '';
        $this->serviceDuration = 30;
        $this->servicePrice = 0.0;
        $this->serviceIsActive = true;
        $this->serviceCommissionType = 'percentage';
        $this->serviceCommissionValue = 0.0;
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function editCategory(int $id, ServiceCatalogContract $serviceCatalog)
    {
        $categories = $serviceCatalog->getAllCategories();
        $category = $categories->firstWhere('id', $id);
        if ($category) {
            $this->catId = $category->id;
            $this->catName = $category->name;
            $this->isEditMode = true;
            $this->isCategoryModalOpen = true;
        }
    }

    public function saveCategory(ServiceCatalogContract $serviceCatalog)
    {
        $this->activeTab = 'categories';
        $this->validate([
            'catName' => 'required|string|max:255',
        ]);

        if ($this->isEditMode && $this->catId) {
            $serviceCatalog->updateCategory($this->catId, ['name' => $this->catName]);
            session()->flash('message', 'Service category updated successfully.');
        } else {
            $serviceCatalog->createCategory(['name' => $this->catName]);
            session()->flash('message', 'Service category created successfully.');
        }

        $this->closeCategoryModal();
        $this->resetCategoryForm();
    }

    public function destroyCategory(int $id, ServiceCatalogContract $serviceCatalog)
    {
        $serviceCatalog->deleteCategory($id);
        session()->flash('message', 'Service category and all its services deleted successfully.');
    }

    public function editService(int $id, ServiceCatalogContract $serviceCatalog)
    {
        $this->activeTab = 'services';
        // Get paginated services or find the service directly
        $service = \App\Models\Service::findOrFail($id);
        
        $this->serviceId = $service->id;
        $this->serviceCategoryId = $service->category_id;
        $this->serviceName = $service->name;
        $this->serviceDescription = $service->description ?? '';
        $this->serviceDuration = $service->duration;
        $this->servicePrice = (float) $service->price;
        $this->serviceIsActive = $service->is_active;
        $this->serviceCommissionType = $service->commission_type ?? 'percentage';
        $this->serviceCommissionValue = (float) ($service->commission_value ?? 0.0);

        $this->isEditMode = true;
        $this->isServiceModalOpen = true;
    }

    public function saveService(ServiceCatalogContract $serviceCatalog)
    {
        $this->activeTab = 'services';
        $this->validate([
            'serviceCategoryId' => 'required|exists:service_categories,id',
            'serviceName' => 'required|string|max:255',
            'serviceDescription' => 'nullable|string',
            'serviceDuration' => 'required|integer|min:1',
            'servicePrice' => 'required|numeric|min:0',
            'serviceIsActive' => 'required|boolean',
        ]);

        $data = [
            'category_id' => $this->serviceCategoryId,
            'name' => $this->serviceName,
            'description' => $this->serviceDescription,
            'duration' => $this->serviceDuration,
            'price' => $this->servicePrice,
            'is_active' => $this->serviceIsActive,
            'commission_type' => $this->serviceCommissionType,
            'commission_value' => $this->serviceCommissionValue,
        ];

        if ($this->isEditMode && $this->serviceId) {
            $serviceCatalog->updateService($this->serviceId, $data);
            session()->flash('message', 'Service updated successfully.');
        } else {
            $serviceCatalog->createService($data);
            session()->flash('message', 'Service created successfully.');
        }

        $this->closeServiceModal();
        $this->resetServiceForm();
    }

    public function toggleServiceStatus(int $id, ServiceCatalogContract $serviceCatalog)
    {
        $service = \App\Models\Service::findOrFail($id);
        $serviceCatalog->updateService($id, ['is_active' => !$service->is_active]);
        session()->flash('message', 'Service status updated.');
    }

    public function destroyService(int $id, ServiceCatalogContract $serviceCatalog)
    {
        $serviceCatalog->deleteService($id);
        session()->flash('message', 'Service deleted successfully.');
    }

    public function render(ServiceCatalogContract $serviceCatalog)
    {
        $categories = $serviceCatalog->getAllCategories();
        $services = $serviceCatalog->getPaginatedServices($this->search, $this->selectedCategoryId, 10);

        return view('livewire.services.index', [
            'categories' => $categories,
            'services' => $services,
        ])->layout('components.layouts.app', ['header' => 'Service Catalog']);
    }
}
