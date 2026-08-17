<?php

namespace App\Services;

use App\Contract\ServiceCatalogContract;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ServiceCatalogService implements ServiceCatalogContract
{
    // Service Categories
    public function getAllCategories(): Collection
    {
        return ServiceCategory::orderBy('name')->get();
    }

    public function createCategory(array $data): ServiceCategory
    {
        return ServiceCategory::create($data);
    }

    public function updateCategory(int $id, array $data): ServiceCategory
    {
        $category = ServiceCategory::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function deleteCategory(int $id): bool
    {
        $category = ServiceCategory::findOrFail($id);
        return $category->delete();
    }

    // Services
    public function getPaginatedServices(string $search = '', ?int $categoryId = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Service::with('category');

        if (!empty($search)) {
            $query->where('name', 'like', "%{$search}%");
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function createService(array $data): Service
    {
        return Service::create($data);
    }

    public function updateService(int $id, array $data): Service
    {
        $service = Service::findOrFail($id);
        $service->update($data);
        return $service;
    }

    public function deleteService(int $id): bool
    {
        $service = Service::findOrFail($id);
        return $service->delete();
    }
}
