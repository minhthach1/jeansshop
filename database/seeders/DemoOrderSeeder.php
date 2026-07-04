<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoOrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $variants = ProductVariant::all();

        if ($variants->isEmpty()) {
            return;
        }

        $statuses = ['new', 'confirmed', 'packing', 'shipping', 'completed'];

        for ($day = 6; $day >= 0; $day--) {
            $ordersToday = random_int(1, 5);

            for ($i = 0; $i < $ordersToday; $i++) {
                $createdAt = now()->subDays($day)->setTime(random_int(8, 20), random_int(0, 59));
                $variant = $variants->random();
                $quantity = random_int(1, 3);

                $order = Order::create([
                    'order_number' => 'DH'.$createdAt->format('Ymd').Str::upper(Str::random(4)),
                    'customer_name' => 'Khách hàng '.Str::random(5),
                    'customer_phone' => '09'.random_int(10000000, 99999999),
                    'customer_address' => 'Địa chỉ mẫu, Quận '.random_int(1, 12).', TP.HCM',
                    'status' => $statuses[array_rand($statuses)],
                    'total' => $variant->price * $quantity,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $order->items()->create([
                    'product_variant_id' => $variant->id,
                    'quantity' => $quantity,
                    'unit_price' => $variant->price,
                ]);

                $order->statusHistories()->create([
                    'from_status' => null,
                    'to_status' => $order->status,
                ]);
            }
        }
    }
}
