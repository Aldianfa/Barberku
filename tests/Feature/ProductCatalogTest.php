<?php

namespace Tests\Feature;

use App\Contract\ProductCatalogContract;
use App\Models\ProductCategory;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_crud_product_category_and_product(): void
    {
        $productCatalog = app(ProductCatalogContract::class);

        // 1. Product Category CRUD
        $category = $productCatalog->createCategory([
            'name' => 'Pomade',
        ]);

        $this->assertDatabaseHas('product_categories', [
            'id' => $category->id,
            'name' => 'Pomade',
        ]);

        $updatedCategory = $productCatalog->updateCategory($category->id, [
            'name' => 'Hair Styling Products',
        ]);

        $this->assertEquals('Hair Styling Products', $updatedCategory->name);

        // 2. Product CRUD
        $product = $productCatalog->createProduct([
            'category_id' => $category->id,
            'sku' => 'POM-001',
            'name' => 'Suavecito Original Hold',
            'selling_price' => 150000,
            'cost_price' => 100000,
            'stock' => 20,
            'minimum_stock' => 5,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'sku' => 'POM-001',
        ]);

        $updatedProduct = $productCatalog->updateProduct($product->id, [
            'category_id' => $category->id,
            'sku' => 'POM-001',
            'name' => 'Suavecito Original Hold Strong',
            'selling_price' => 160000,
            'cost_price' => 105000,
            'stock' => 20,
            'minimum_stock' => 5,
            'is_active' => true,
        ]);

        $this->assertEquals('Suavecito Original Hold Strong', $updatedProduct->name);
        $this->assertEquals(160000, $updatedProduct->selling_price);

        // 3. Update stock
        $updatedStockProduct = $productCatalog->updateStock($product->id, 15);
        $this->assertEquals(15, $updatedStockProduct->stock);

        // 4. Pagination & Filters
        $paginated = $productCatalog->getPaginatedProducts('Strong', $category->id, 10);
        $this->assertCount(1, $paginated->items());

        // 5. Delete Product
        $deletedProduct = $productCatalog->deleteProduct($product->id);
        $this->assertTrue($deletedProduct);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);

        // 6. Delete Category
        $deletedCategory = $productCatalog->deleteCategory($category->id);
        $this->assertTrue($deletedCategory);
        $this->assertDatabaseMissing('product_categories', ['id' => $category->id]);
    }
}
