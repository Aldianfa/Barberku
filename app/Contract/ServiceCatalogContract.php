<?php

namespace App\Contract;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ServiceCatalogContract
{
    // Service Categories
    public function getAllCategories(): Collection;
    public function createCategory(array $data): ServiceCategory;
    public function updateCategory(int $id, array $data): ServiceCategory;
    public function deleteCategory(int $id): bool;

    // Services
    public function getPaginatedServices(string $search = '', ?int $categoryId = null, int $perPage = 10): LengthAwarePaginator;
    public function createService(array $data): Service;
    public function updateService(int $id, array $data): Service;
    public function deleteService(int $id): bool;
}
