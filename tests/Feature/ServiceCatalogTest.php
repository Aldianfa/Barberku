<?php

namespace Tests\Feature;

use App\Contract\ServiceCatalogContract;
use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_crud_service_category_and_service(): void
    {
        $serviceCatalog = app(ServiceCatalogContract::class);

        // 1. Service Category CRUD
        $category = $serviceCatalog->createCategory([
            'name' => 'Haircuts',
        ]);

        $this->assertDatabaseHas('service_categories', [
            'id' => $category->id,
            'name' => 'Haircuts',
        ]);

        $updatedCategory = $serviceCatalog->updateCategory($category->id, [
            'name' => 'Haircut & Styling',
        ]);

        $this->assertEquals('Haircut & Styling', $updatedCategory->name);

        // 2. Service CRUD
        $service = $serviceCatalog->createService([
            'category_id' => $category->id,
            'name' => 'Gentlemen Haircut',
            'description' => 'Classic haircut service',
            'duration' => 30,
            'price' => 50000,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Gentlemen Haircut',
        ]);

        $updatedService = $serviceCatalog->updateService($service->id, [
            'category_id' => $category->id,
            'name' => 'Gentlemen Haircut Luxe',
            'description' => 'Premium haircut service',
            'duration' => 45,
            'price' => 75000,
            'is_active' => true,
        ]);

        $this->assertEquals('Gentlemen Haircut Luxe', $updatedService->name);
        $this->assertEquals(75000, $updatedService->price);

        // 3. Pagination & Filters
        $paginated = $serviceCatalog->getPaginatedServices('Luxe', $category->id, 10);
        $this->assertCount(1, $paginated->items());

        // 4. Delete Service
        $deletedService = $serviceCatalog->deleteService($service->id);
        $this->assertTrue($deletedService);
        $this->assertDatabaseMissing('services', ['id' => $service->id]);

        // 5. Delete Category
        $deletedCategory = $serviceCatalog->deleteCategory($category->id);
        $this->assertTrue($deletedCategory);
        $this->assertDatabaseMissing('service_categories', ['id' => $category->id]);
    }
}
