<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Stock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catalog = [
            [
                'name' => 'Quần Rockstar Jeans',
                'base_price' => 999000,
                'variants' => [
                    ['wash_name' => 'Jupiter Wash', 'sizes' => ['S', 'M', 'L']],
                    ['wash_name' => 'Moon Wash', 'sizes' => ['S', 'M', 'L']],
                ],
                'recipe_steps' => [
                    ['name' => 'Giặt enzyme', 'chemical_or_parameter' => 'Enzyme cellulase 2g/L', 'duration' => '45 phút'],
                    ['name' => 'Mài bụi (sanding)', 'chemical_or_parameter' => 'Giấy nhám #400', 'duration' => '20 phút'],
                    ['name' => 'Giặt trung hoà', 'chemical_or_parameter' => 'Soda ash 1g/L', 'duration' => '15 phút'],
                ],
            ],
            [
                'name' => 'Quần Soho Jeans',
                'base_price' => 999000,
                'variants' => [
                    ['wash_name' => 'Double Standard Blue', 'sizes' => ['S', 'M', 'L']],
                ],
                'recipe_steps' => [
                    ['name' => 'Giặt đá (stone wash)', 'chemical_or_parameter' => 'Đá bọt 1.5kg/kg vải', 'duration' => '60 phút'],
                    ['name' => 'Giặt xả', 'chemical_or_parameter' => 'Nước sạch', 'duration' => '10 phút'],
                ],
            ],
            [
                'name' => 'Quần Dad Jeans',
                'base_price' => 849000,
                'variants' => [
                    ['wash_name' => 'Blue Household', 'sizes' => ['S', 'M', 'L']],
                ],
                'recipe_steps' => [
                    ['name' => 'Giặt enzyme nhẹ', 'chemical_or_parameter' => 'Enzyme cellulase 1g/L', 'duration' => '30 phút'],
                    ['name' => 'Nhuộm lại (overdye)', 'chemical_or_parameter' => 'Indigo dye 0.5%', 'duration' => '25 phút'],
                ],
            ],
        ];

        foreach ($catalog as $productData) {
            $product = Product::firstOrCreate(
                ['slug' => Str::slug($productData['name'])],
                [
                    'name' => $productData['name'],
                    'category' => 'denim',
                    'description' => $productData['name'].' - chất liệu denim cao cấp.',
                    'base_price' => $productData['base_price'],
                    'is_active' => true,
                ]
            );

            $recipe = $product->recipes()->firstOrCreate(
                ['name' => 'Công thức wash mặc định'],
                ['description' => 'Quy trình xử lý wash tiêu chuẩn cho '.$productData['name']]
            );

            if ($recipe->steps()->count() === 0) {
                foreach ($productData['recipe_steps'] as $index => $step) {
                    $recipe->steps()->create([
                        'step_order' => $index + 1,
                        'name' => $step['name'],
                        'chemical_or_parameter' => $step['chemical_or_parameter'],
                        'duration' => $step['duration'],
                    ]);
                }
            }

            foreach ($productData['variants'] as $variant) {
                foreach ($variant['sizes'] as $size) {
                    $sku = Str::upper(Str::slug($productData['name'].'-'.$variant['wash_name'].'-'.$size, ''));

                    $productVariant = $product->variants()->firstOrCreate(
                        ['sku' => $sku],
                        [
                            'wash_name' => $variant['wash_name'],
                            'size' => $size,
                            'price' => $productData['base_price'],
                        ]
                    );

                    Stock::firstOrCreate(
                        ['product_variant_id' => $productVariant->id],
                        ['quantity' => random_int(10, 40), 'low_stock_threshold' => 5]
                    );
                }
            }
        }
    }
}
