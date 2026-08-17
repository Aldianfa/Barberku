<?php

namespace App\Contract;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductCatalogContract
{
    // Product Categories
    public function getAllCategories(): Collection;
    public function createCategory(array $data): ProductCategory;
    public function updateCategory(int $id, array $data): ProductCategory;
    public function deleteCategory(int $id): bool;

    // Products
    public function getPaginatedProducts(string $search = '', ?int $categoryId = null, int $perPage = 10): LengthAwarePaginator;
    public function createProduct(array $data): Product;
    public function updateProduct(int $id, array $data): Product;
    public function deleteProduct(int $id): bool;
    public function updateStock(int $id, int $quantity): Product;
}
