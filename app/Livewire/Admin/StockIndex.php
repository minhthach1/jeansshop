<?php

namespace App\Livewire\Admin;

use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class StockIndex extends Component
{
    public ?int $adjustingStockId = null;

    #[Validate('required|integer|not_in:0')]
    public string $adjustQuantity = '';

    #[Validate('nullable|string|max:255')]
    public string $adjustNote = '';

    public function startAdjust(int $stockId): void
    {
        $this->adjustingStockId = $stockId;
        $this->adjustQuantity = '';
        $this->adjustNote = '';
        $this->resetErrorBag();
    }

    public function cancelAdjust(): void
    {
        $this->adjustingStockId = null;
    }

    public function saveAdjust(): void
    {
        $this->validate();

        $stock = Stock::findOrFail($this->adjustingStockId);
        $delta = (int) $this->adjustQuantity;

        $stock->quantity = max(0, $stock->quantity + $delta);
        $stock->save();

        StockMovement::create([
            'product_variant_id' => $stock->product_variant_id,
            'type' => 'adjustment',
            'quantity' => $delta,
            'note' => $this->adjustNote ?: 'Điều chỉnh thủ công',
            'user_id' => Auth::id(),
        ]);

        $this->adjustingStockId = null;
        $this->adjustQuantity = '';
        $this->adjustNote = '';
    }

    public function render()
    {
        return view('livewire.admin.stock-index', [
            'stocks' => Stock::with('variant.product')->join('product_variants', 'stocks.product_variant_id', '=', 'product_variants.id')
                ->join('products', 'product_variants.product_id', '=', 'products.id')
                ->orderBy('products.name')
                ->orderBy('product_variants.wash_name')
                ->select('stocks.*')
                ->get(),
            'recentMovements' => StockMovement::with(['variant.product', 'user'])
                ->latest()
                ->limit(15)
                ->get(),
        ]);
    }
}
