<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Stock;
use Illuminate\Support\Str;
use Livewire\Component;

class ProductManager extends Component
{
    public ?int $editingProductId = null;

    public string $name = '';

    public string $category = 'denim';

    public string $description = '';

    public string $basePrice = '';

    public ?int $variantsForProductId = null;

    public string $variantWashName = '';

    public string $variantSize = '';

    public string $variantPrice = '';

    public function newProduct(): void
    {
        $this->editingProductId = 0;
        $this->name = '';
        $this->category = 'denim';
        $this->description = '';
        $this->basePrice = '';
    }

    public function editProduct(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $this->editingProductId = $product->id;
        $this->name = $product->name;
        $this->category = $product->category;
        $this->description = (string) $product->description;
        $this->basePrice = (string) $product->base_price;
    }

    public function cancelEdit(): void
    {
        $this->editingProductId = null;
    }

    public function saveProduct(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'basePrice' => 'required|integer|min:0',
        ]);

        $product = $this->editingProductId
            ? Product::findOrFail($this->editingProductId)
            : new Product;

        $product->name = $this->name;
        $product->slug = $product->slug ?: Str::slug($this->name).'-'.Str::random(4);
        $product->category = $this->category;
        $product->description = $this->description;
        $product->base_price = (int) $this->basePrice;
        $product->is_active = true;
        $product->save();

        $this->cancelEdit();
    }

    public function toggleActive(int $productId): void
    {
        $product = Product::findOrFail($productId);
        $product->update(['is_active' => ! $product->is_active]);
    }

    public function manageVariants(int $productId): void
    {
        $this->variantsForProductId = $productId;
        $this->variantWashName = '';
        $this->variantSize = '';
        $this->variantPrice = '';
    }

    public function closeVariants(): void
    {
        $this->variantsForProductId = null;
    }

    public function addVariant(): void
    {
        $this->validate([
            'variantWashName' => 'required|string|max:255',
            'variantSize' => 'required|string|max:20',
            'variantPrice' => 'required|integer|min:0',
        ]);

        $product = Product::findOrFail($this->variantsForProductId);

        $sku = Str::upper(Str::slug($product->name.'-'.$this->variantWashName.'-'.$this->variantSize, ''));

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'wash_name' => $this->variantWashName,
            'size' => $this->variantSize,
            'sku' => $sku,
            'price' => (int) $this->variantPrice,
        ]);

        Stock::create([
            'product_variant_id' => $variant->id,
            'quantity' => 0,
            'low_stock_threshold' => 5,
        ]);

        $this->variantWashName = '';
        $this->variantSize = '';
        $this->variantPrice = '';
    }

    public function deleteVariant(int $variantId): void
    {
        ProductVariant::findOrFail($variantId)->delete();
    }

    public function render()
    {
        return view('livewire.admin.product-manager', [
            'products' => Product::with('variants')->orderBy('name')->get(),
        ]);
    }
}
