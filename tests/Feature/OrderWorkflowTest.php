<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Stock;
use App\Models\User;
use App\Services\OrderWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_transitioning_an_order_to_packing_deducts_stock_once(): void
    {
        Role::firstOrCreate(['name' => 'warehouse']);
        $user = User::factory()->create();
        $user->assignRole('warehouse');

        $product = Product::create([
            'name' => 'Quần Test Jeans',
            'slug' => 'quan-test-jeans',
            'category' => 'denim',
            'base_price' => 500000,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'wash_name' => 'Test Wash',
            'size' => 'M',
            'sku' => 'TEST-SKU-M',
            'price' => 500000,
        ]);

        $stock = Stock::create([
            'product_variant_id' => $variant->id,
            'quantity' => 10,
            'low_stock_threshold' => 2,
        ]);

        $order = Order::create([
            'order_number' => 'DH-TEST-0001',
            'customer_name' => 'Khách test',
            'customer_phone' => '0900000000',
            'customer_address' => 'Địa chỉ test',
            'status' => 'confirmed',
            'total' => 1000000,
        ]);

        $order->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => 3,
            'unit_price' => 500000,
        ]);

        $service = app(OrderWorkflowService::class);
        $service->transitionTo($order, 'packing', $user);

        $this->assertSame(7, $stock->fresh()->quantity);
        $this->assertSame('packing', $order->fresh()->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'from_status' => 'confirmed',
            'to_status' => 'packing',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_variant_id' => $variant->id,
            'type' => 'out',
            'quantity' => 3,
        ]);

        // Transitioning again (e.g. shipping) must not deduct stock a second time.
        $service->transitionTo($order, 'shipping', $user);
        $this->assertSame(7, $stock->fresh()->quantity);
    }
}
