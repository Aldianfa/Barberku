<div>
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900">Product Inventory</h1>
            <p class="text-neutral-500 text-sm mt-1">Manage retail goods, hair styling pomades, stock levels, and cost margins</p>
        </div>
        <div class="flex items-center gap-2">
            @if($activeTab === 'products')
                <button wire:click="openProductModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    Add Product
                </button>
            @else
                <button wire:click="openCategoryModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    Add Category
                </button>
            @endif
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="border-b border-neutral-200 mb-6">
        <nav class="flex gap-6" aria-label="Tabs">
            <button wire:click="$set('activeTab', 'products')" class="pb-4 text-sm font-bold border-b-2 {{ $activeTab === 'products' ? 'border-red-600 text-red-600' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:border-neutral-300' }} transition-all">
                Products
            </button>
            <button wire:click="$set('activeTab', 'categories')" class="pb-4 text-sm font-bold border-b-2 {{ $activeTab === 'categories' ? 'border-red-600 text-red-600' : 'border-transparent text-neutral-500 hover:text-neutral-700 hover:border-neutral-300' }} transition-all">
                Categories
            </button>
        </nav>
    </div>

    <!-- Alert Message -->
    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg mb-6 flex items-center justify-between shadow-sm">
            <span class="font-semibold">{{ session('message') }}</span>
            <button class="text-green-500 hover:text-green-700" onclick="this.parentElement.remove()">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    @endif

    @if($activeTab === 'products')
        <!-- Products Tab Content -->
        <!-- Filter/Search Panel -->
        <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="relative w-full sm:w-80">
                <input wire:model.live="search" type="text" 
                    class="w-full pl-9 pr-4 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-sm transition-all bg-neutral-50/50"
                    placeholder="Search by name or SKU...">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="w-full sm:w-auto">
                <select wire:model.live="selectedCategoryId" class="w-full sm:w-56 px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Products Grid/Table -->
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">SKU</th>
                            <th class="px-6 py-4">Product Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Pricing</th>
                            <th class="px-6 py-4">Stock Levels</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                        @forelse ($products as $product)
                            @php
                                $isLowStock = $product->stock <= $product->minimum_stock;
                            @endphp
                            <tr class="hover:bg-neutral-50/30 transition-colors {{ $isLowStock ? 'bg-red-50/10' : '' }}" wire:key="product-{{ $product->id }}">
                                <td class="px-6 py-4 font-mono text-xs text-neutral-500 font-bold uppercase">{{ $product->sku }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-neutral-900">{{ $product->name }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-neutral-100 text-neutral-700 border border-neutral-200">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-neutral-900 font-bold">Sell: Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                                    <div class="text-[10px] text-neutral-400 font-normal mt-0.5">Cost: Rp {{ number_format($product->cost_price, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <button wire:click="openStockModal({{ $product->id }})" class="font-bold hover:underline {{ $isLowStock ? 'text-red-600 font-extrabold' : 'text-neutral-800' }}">
                                            📦 {{ $product->stock }} units
                                        </button>
                                        @if($isLowStock)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-bold bg-red-100 text-red-800 border border-red-200 uppercase tracking-wider animate-pulse">
                                                Low Stock
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] text-neutral-400 font-normal mt-0.5">Min Alert: {{ $product->minimum_stock }} units</div>
                                </td>
                                <td class="px-6 py-4">
                                    <button wire:click="toggleProductStatus({{ $product->id }})" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold transition-all border {{ $product->is_active ? 'bg-green-50 text-green-700 border-green-200 hover:bg-green-100' : 'bg-neutral-100 text-neutral-500 border-neutral-300 hover:bg-neutral-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-green-500' : 'bg-neutral-400' }}"></span>
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button wire:click="editProduct({{ $product->id }})" class="text-xs font-semibold text-neutral-600 hover:text-neutral-900 transition-colors">
                                        Edit
                                    </button>
                                    <span class="text-neutral-300">|</span>
                                    <button wire:click="destroyProduct({{ $product->id }})" wire:confirm="Are you sure you want to delete this product?" class="text-xs font-semibold text-red-500 hover:text-red-700 transition-colors">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                    No products found matching search or category filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    @else
        <!-- Categories Tab Content -->
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm max-w-2xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Category Name</th>
                        <th class="px-6 py-4">Total Products</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-neutral-50/30 transition-colors" wire:key="category-{{ $category->id }}">
                            <td class="px-6 py-4 font-bold text-neutral-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-neutral-500">{{ $category->products_count ?? $category->products()->count() }} product(s)</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="editCategory({{ $category->id }})" class="text-xs font-semibold text-neutral-600 hover:text-neutral-900 transition-colors">
                                    Edit
                                </button>
                                <span class="text-neutral-300">|</span>
                                <button wire:click="destroyCategory({{ $category->id }})" wire:confirm="Are you sure you want to delete this category? All products inside it will be permanently deleted too." class="text-xs font-semibold text-red-500 hover:text-red-700 transition-colors">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                No product categories created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- Category Modal (Create / Edit) -->
    @if($isCategoryModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-200 animate-scale-up">
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">
                        {{ $isEditMode ? 'Edit Product Category' : 'New Product Category' }}
                    </h3>
                    <button wire:click="closeCategoryModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit="saveCategory" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label for="catName" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Category Name</label>
                        <input wire:model="catName" type="text" id="catName" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="e.g. Pomade, Hair Tonic, Merch">
                        @error('catName') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeCategoryModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Product Modal (Create / Edit) -->
    @if($isProductModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-lg w-full overflow-hidden transform transition-all duration-200 animate-scale-up">
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">
                        {{ $isEditMode ? 'Edit Product' : 'New Product Registration' }}
                    </h3>
                    <button wire:click="closeProductModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit="saveProduct" class="p-6 space-y-4">
                    @csrf
                    
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Category Selection -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="productCategoryId" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Category</label>
                            <select wire:model="productCategoryId" id="productCategoryId" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('productCategoryId') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Product SKU -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="productSku" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">SKU / Code</label>
                            <input wire:model="productSku" type="text" id="productSku" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. POM-001">
                            @error('productSku') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Product Name -->
                    <div>
                        <label for="productName" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Product Name</label>
                        <input wire:model="productName" type="text" id="productName" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="e.g. Suavecito Pomade Original Hold">
                        @error('productName') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Cost Price -->
                        <div>
                            <label for="productCostPrice" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Cost Price (Rp)</label>
                            <input wire:model="productCostPrice" type="number" id="productCostPrice" min="0" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Cost price to buy">
                            @error('productCostPrice') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Selling Price -->
                        <div>
                            <label for="productSellingPrice" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Selling Price (Rp)</label>
                            <input wire:model="productSellingPrice" type="number" id="productSellingPrice" min="0" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Retail price to sell">
                            @error('productSellingPrice') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Stock -->
                        <div>
                            <label for="productStock" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Initial Stock Level</label>
                            <input wire:model="productStock" type="number" id="productStock" min="0" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('productStock') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Minimum Stock -->
                        <div>
                            <label for="productMinimumStock" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Min Stock Alert Level</label>
                            <input wire:model="productMinimumStock" type="number" id="productMinimumStock" min="0" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('productMinimumStock') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Active Status -->
                    <div>
                        <label class="inline-flex items-center cursor-pointer mt-2">
                            <input type="checkbox" wire:model="productIsActive" value="1" class="sr-only peer">
                            <div class="relative w-11 h-6 bg-neutral-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-neutral-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
                            <span class="ms-3 text-sm font-bold text-neutral-700">Active and available in POS</span>
                        </label>
                        @error('productIsActive') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeProductModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Stock Update Modal (Quick adjustment) -->
    @if($isStockModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-sm w-full overflow-hidden transform transition-all duration-200 animate-scale-up">
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">Quick Stock Adjustment</h3>
                    <button wire:click="closeStockModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit="saveStock" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <div class="text-xs text-neutral-400 font-bold mb-2 uppercase">Product</div>
                        <div class="text-sm font-bold text-neutral-900 mb-4">{{ $productName }}</div>

                        <label for="quickStockQty" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">New Stock Count</label>
                        <input wire:model="quickStockQty" type="number" id="quickStockQty" min="0" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-bold bg-neutral-50/50">
                        @error('quickStockQty') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeStockModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Update Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
