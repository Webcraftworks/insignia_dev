<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the product_variants table.
     */
    public function run(): void
    {
        $variants = [
            // Classic Premium T-Shirt
            'classic-premium-tshirt' => [
                [
                    'size' => 'S',
                    'color' => 'Black',
                    'stock_quantity' => 150,
                ],
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 200,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 180,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 120,
                ],
                [
                    'size' => 'S',
                    'color' => 'White',
                    'stock_quantity' => 140,
                ],
                [
                    'size' => 'M',
                    'color' => 'White',
                    'stock_quantity' => 190,
                ],
                [
                    'size' => 'L',
                    'color' => 'White',
                    'stock_quantity' => 170,
                ],
                [
                    'size' => 'XL',
                    'color' => 'White',
                    'stock_quantity' => 110,
                ],
                [
                    'size' => 'M',
                    'color' => 'Navy',
                    'stock_quantity' => 160,
                ],
                [
                    'size' => 'L',
                    'color' => 'Navy',
                    'stock_quantity' => 140,
                ],
            ],
            // Oversized Signature T-Shirt
            'oversized-signature-tshirt' => [
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 130,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 150,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 140,
                ],
                [
                    'size' => 'M',
                    'color' => 'Grey',
                    'stock_quantity' => 120,
                ],
                [
                    'size' => 'L',
                    'color' => 'Grey',
                    'stock_quantity' => 135,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Grey',
                    'stock_quantity' => 125,
                ],
                [
                    'size' => 'M',
                    'color' => 'White',
                    'stock_quantity' => 110,
                ],
                [
                    'size' => 'L',
                    'color' => 'White',
                    'stock_quantity' => 125,
                ],
            ],
            // Essential Cotton Hoodie
            'essential-cotton-hoodie' => [
                [
                    'size' => 'S',
                    'color' => 'Black',
                    'stock_quantity' => 80,
                ],
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 100,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 90,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 70,
                ],
                [
                    'size' => 'M',
                    'color' => 'Navy',
                    'stock_quantity' => 85,
                ],
                [
                    'size' => 'L',
                    'color' => 'Navy',
                    'stock_quantity' => 95,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Navy',
                    'stock_quantity' => 75,
                ],
                [
                    'size' => 'M',
                    'color' => 'Grey',
                    'stock_quantity' => 80,
                ],
                [
                    'size' => 'L',
                    'color' => 'Grey',
                    'stock_quantity' => 88,
                ],
            ],
            // Premium Pullover Hoodie
            'premium-pullover-hoodie' => [
                [
                    'size' => 'S',
                    'color' => 'Black',
                    'stock_quantity' => 60,
                    'price_override' => 59.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 75,
                    'price_override' => 59.99,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 70,
                    'price_override' => 59.99,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 50,
                    'price_override' => 64.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Navy',
                    'stock_quantity' => 65,
                    'price_override' => 59.99,
                ],
                [
                    'size' => 'L',
                    'color' => 'Navy',
                    'stock_quantity' => 72,
                    'price_override' => 59.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Charcoal',
                    'stock_quantity' => 55,
                    'price_override' => 59.99,
                ],
            ],
            // Classic Crewneck Sweatshirt
            'classic-crewneck-sweatshirt' => [
                [
                    'size' => 'S',
                    'color' => 'Black',
                    'stock_quantity' => 100,
                ],
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 120,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 110,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 90,
                ],
                [
                    'size' => 'S',
                    'color' => 'Grey',
                    'stock_quantity' => 95,
                ],
                [
                    'size' => 'M',
                    'color' => 'Grey',
                    'stock_quantity' => 115,
                ],
                [
                    'size' => 'L',
                    'color' => 'Grey',
                    'stock_quantity' => 105,
                ],
                [
                    'size' => 'M',
                    'color' => 'Navy',
                    'stock_quantity' => 110,
                ],
                [
                    'size' => 'L',
                    'color' => 'Navy',
                    'stock_quantity' => 100,
                ],
            ],
            // Signature Ceramic Mug
            'signature-ceramic-mug' => [
                [
                    'color' => 'White',
                    'stock_quantity' => 500,
                ],
                [
                    'color' => 'Black',
                    'stock_quantity' => 450,
                ],
            ],
            // Minimal Logo Mug
            'minimal-logo-mug' => [
                [
                    'color' => 'White',
                    'stock_quantity' => 400,
                ],
                [
                    'color' => 'Black',
                    'stock_quantity' => 380,
                ],
                [
                    'color' => 'Grey',
                    'stock_quantity' => 320,
                ],
            ],
            // Classic Baseball Cap
            'classic-baseball-cap' => [
                [
                    'color' => 'Black',
                    'stock_quantity' => 200,
                ],
                [
                    'color' => 'Navy',
                    'stock_quantity' => 180,
                ],
                [
                    'color' => 'White',
                    'stock_quantity' => 160,
                ],
                [
                    'color' => 'Red',
                    'stock_quantity' => 140,
                ],
            ],
            // Premium Embroidered Cap
            'premium-embroidered-cap' => [
                [
                    'color' => 'Black',
                    'stock_quantity' => 150,
                    'price_override' => 24.99,
                ],
                [
                    'color' => 'Navy',
                    'stock_quantity' => 140,
                    'price_override' => 24.99,
                ],
                [
                    'color' => 'White',
                    'stock_quantity' => 120,
                    'price_override' => 24.99,
                ],
            ],
            // Heavyweight Streetwear Hoodie
            'heavyweight-streetwear-hoodie' => [
                [
                    'size' => 'S',
                    'color' => 'Black',
                    'stock_quantity' => 50,
                    'price_override' => 69.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Black',
                    'stock_quantity' => 65,
                    'price_override' => 69.99,
                ],
                [
                    'size' => 'L',
                    'color' => 'Black',
                    'stock_quantity' => 60,
                    'price_override' => 69.99,
                ],
                [
                    'size' => 'XL',
                    'color' => 'Black',
                    'stock_quantity' => 45,
                    'price_override' => 74.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Charcoal',
                    'stock_quantity' => 55,
                    'price_override' => 69.99,
                ],
                [
                    'size' => 'L',
                    'color' => 'Charcoal',
                    'stock_quantity' => 50,
                    'price_override' => 69.99,
                ],
                [
                    'size' => 'M',
                    'color' => 'Navy',
                    'stock_quantity' => 60,
                    'price_override' => 69.99,
                ],
            ],
        ];

        foreach ($variants as $productSlug => $variantsList) {
            $product = Product::where('slug', $productSlug)->first();

            if ($product) {
                foreach ($variantsList as $variantData) {
                    $variantData['product_id'] = $product->id;

                    // Create unique identifier for updateOrCreate
                    $uniqueData = [
                        'product_id' => $variantData['product_id'],
                        'size' => $variantData['size'] ?? null,
                        'color' => $variantData['color'] ?? null,
                    ];

                    ProductVariant::updateOrCreate($uniqueData, $variantData);
                }
            }
        }
    }
}
