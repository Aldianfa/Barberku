<?php

namespace App\Livewire\Products;

use App\Contract\ProductCatalogContract;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // View states
    public string $activeTab = 'products'; // 'products' or 'categories'
    public string $search = '';
    public ?int $selectedCategoryId = null;

    // Modals
    public bool $isCategoryModalOpen = false;
    public bool $isProductModalOpen = false;
    public bool $isStockModalOpen = false;
    public bool $isEditMode = false;

    // Product Category Form fields
    public ?int $catId = null;
    public string $catName = '';

    // Product Form fields
    public ?int $productId = null;
    public ?int $productCategoryId = null;
    public string $productSku = '';
    public string $productName = '';
    public float $productSellingPrice = 0.0;
    public float $productCostPrice = 0.0;
    public int $productStock = 0;
    public int $productMinimumStock = 0;
    public bool $productIsActive = true;

    // Quick stock update field
    public int $quickStockQty = 0;

    protected function rules(): array
    {
        if ($this->activeTab === 'categories') {
            return [
                'catName' => 'required|string|max:255',
            ];
        }

        return [
            'productCategoryId' => 'required|exists:product_categories,id',
            'productSku' => 'required|string|max:100|unique:products,sku,' . ($this->productId ?? 'NULL'),
            'productName' => 'required|string|max:255',
            'productSellingPrice' => 'required|numeric|min:0',
            'productCostPrice' => 'required|numeric|min:0',
            'productStock' => 'required|integer|min:0',
            'productMinimumStock' => 'required|integer|min:0',
            'productIsActive' => 'required|boolean',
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

    public function openProductModal()
    {
        $this->resetProductForm();
        $this->isProductModalOpen = true;
    }

    public function closeProductModal()
    {
        $this->isProductModalOpen = false;
    }

    public function resetProductForm()
    {
        $this->productId = null;
        $this->productCategoryId = $this->selectedCategoryId ?? null;
        $this->productSku = '';
        $this->productName = '';
        $this->productSellingPrice = 0.0;
        $this->productCostPrice = 0.0;
        $this->productStock = 0;
        $this->productMinimumStock = 0;
        $this->productIsActive = true;
        $this->isEditMode = false;
        $this->resetValidation();
    }

    public function editCategory(int $id, ProductCatalogContract $productCatalog)
    {
        $categories = $productCatalog->getAllCategories();
        $category = $categories->firstWhere('id', $id);
        if ($category) {
            $this->catId = $category->id;
            $this->catName = $category->name;
            $this->isEditMode = true;
            $this->isCategoryModalOpen = true;
        }
    }

    public function saveCategory(ProductCatalogContract $productCatalog)
    {
        $this->activeTab = 'categories';
        $this->validate([
            'catName' => 'required|string|max:255',
        ]);

        if ($this->isEditMode && $this->catId) {
            $productCatalog->updateCategory($this->catId, ['name' => $this->catName]);
            session()->flash('message', 'Product category updated successfully.');
        } else {
            $productCatalog->createCategory(['name' => $this->catName]);
            session()->flash('message', 'Product category created successfully.');
        }

        $this->closeCategoryModal();
        $this->resetCategoryForm();
    }

    public function destroyCategory(int $id, ProductCatalogContract $productCatalog)
    {
        $productCatalog->deleteCategory($id);
        session()->flash('message', 'Product category and all its products deleted successfully.');
    }

    public function editProduct(int $id, ProductCatalogContract $productCatalog)
    {
        $this->activeTab = 'products';
        $product = \App\Models\Product::findOrFail($id);
        
        $this->productId = $product->id;
        $this->productCategoryId = $product->category_id;
        $this->productSku = $product->sku;
        $this->productName = $product->name;
        $this->productSellingPrice = (float) $product->selling_price;
        $this->productCostPrice = (float) $product->cost_price;
        $this->productStock = $product->stock;
        $this->productMinimumStock = $product->minimum_stock;
        $this->productIsActive = $product->is_active;

        $this->isEditMode = true;
        $this->isProductModalOpen = true;
    }

    public function openStockModal(int $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $this->productId = $product->id;
        $this->productName = $product->name;
        $this->quickStockQty = $product->stock;
        $this->isStockModalOpen = true;
    }

    public function closeStockModal()
    {
        $this->isStockModalOpen = false;
    }

    public function saveStock(ProductCatalogContract $productCatalog)
    {
        $this->validate([
            'quickStockQty' => 'required|integer|min:0',
        ]);

        if ($this->productId) {
            $productCatalog->updateStock($this->productId, $this->quickStockQty);
            session()->flash('message', 'Product stock level updated successfully.');
        }

        $this->closeStockModal();
    }

    public function saveProduct(ProductCatalogContract $productCatalog)
    {
        $this->activeTab = 'products';
        $this->validate([
            'productCategoryId' => 'required|exists:product_categories,id',
            'productSku' => 'required|string|max:100|unique:products,sku,' . ($this->productId ?? 'NULL'),
            'productName' => 'required|string|max:255',
            'productSellingPrice' => 'required|numeric|min:0',
            'productCostPrice' => 'required|numeric|min:0',
            'productStock' => 'required|integer|min:0',
            'productMinimumStock' => 'required|integer|min:0',
            'productIsActive' => 'required|boolean',
        ]);

        $data = [
            'category_id' => $this->productCategoryId,
            'sku' => $this->productSku,
            'name' => $this->productName,
            'selling_price' => $this->productSellingPrice,
            'cost_price' => $this->productCostPrice,
            'stock' => $this->productStock,
            'minimum_stock' => $this->productMinimumStock,
            'is_active' => $this->productIsActive,
        ];

        if ($this->isEditMode && $this->productId) {
            $productCatalog->updateProduct($this->productId, $data);
            session()->flash('message', 'Product updated successfully.');
        } else {
            $productCatalog->createProduct($data);
            session()->flash('message', 'Product created successfully.');
        }

        $this->closeProductModal();
        $this->resetProductForm();
    }

    public function toggleProductStatus(int $id, ProductCatalogContract $productCatalog)
    {
        $product = \App\Models\Product::findOrFail($id);
        $productCatalog->updateProduct($id, ['is_active' => !$product->is_active]);
        session()->flash('message', 'Product status updated.');
    }

    public function destroyProduct(int $id, ProductCatalogContract $productCatalog)
    {
        $productCatalog->deleteProduct($id);
        session()->flash('message', 'Product deleted successfully.');
    }

    public function render(ProductCatalogContract $productCatalog)
    {
        $categories = $productCatalog->getAllCategories();
        $products = $productCatalog->getPaginatedProducts($this->search, $this->selectedCategoryId, 10);

        return view('livewire.products.index', [
            'categories' => $categories,
            'products' => $products,
        ])->layout('components.layouts.app', ['header' => 'Product Inventory']);
    }
}
