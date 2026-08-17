<?php

namespace App\Services;

use App\Contract\ProductCatalogContract;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductCatalogService implements ProductCatalogContract
{
    // Product Categories
    public function getAllCategories(): Collection
    {
        return ProductCategory::orderBy('name')->get();
    }

    public function createCategory(array $data): ProductCategory
    {
        return ProductCategory::create($data);
    }

    public function updateCategory(int $id, array $data): ProductCategory
    {
        $category = ProductCategory::findOrFail($id);
        $category->update($data);
        return $category;
    }

    public function deleteCategory(int $id): bool
    {
        $category = ProductCategory::findOrFail($id);
        return $category->delete();
    }

    // Products
    public function getPaginatedProducts(string $search = '', ?int $categoryId = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Product::with('category');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        return $query->latest()->paginate($perPage);
    }

    public function createProduct(array $data): Product
    {
        return Product::create($data);
    }

    public function updateProduct(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function deleteProduct(int $id): bool
    {
        $product = Product::findOrFail($id);
        return $product->delete();
    }

    public function updateStock(int $id, int $quantity): Product
    {
        $product = Product::findOrFail($id);
        $product->stock = $quantity;
        $product->save();
        return $product;
    }
}
