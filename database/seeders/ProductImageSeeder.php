<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the product_images table.
     */
    public function run(): void
    {
        $images = [
            'classic-premium-tshirt' => [
                [
                    'image_path' => 'products/placeholders/classic-premium-tshirt-front.jpg',
                    'alt_text' => 'Classic Premium T-Shirt - Front View',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 150,
                        'y' => 120,
                        'width' => 200,
                        'height' => 250,
                    ],
                ],
                [
                    'image_path' => 'products/placeholders/classic-premium-tshirt-back.jpg',
                    'alt_text' => 'Classic Premium T-Shirt - Back View',
                    'is_mockup_base' => false,
                    'print_area_coordinates' => [
                        'x' => 150,
                        'y' => 120,
                        'width' => 200,
                        'height' => 250,
                    ],
                ],
            ],
            'oversized-signature-tshirt' => [
                [
                    'image_path' => 'products/placeholders/oversized-signature-tshirt.jpg',
                    'alt_text' => 'Oversized Signature T-Shirt',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 140,
                        'y' => 110,
                        'width' => 220,
                        'height' => 280,
                    ],
                ],
            ],
            'essential-cotton-hoodie' => [
                [
                    'image_path' => 'products/placeholders/essential-cotton-hoodie-front.jpg',
                    'alt_text' => 'Essential Cotton Hoodie - Front',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 160,
                        'y' => 180,
                        'width' => 180,
                        'height' => 220,
                    ],
                ],
                [
                    'image_path' => 'products/placeholders/essential-cotton-hoodie-detail.jpg',
                    'alt_text' => 'Essential Cotton Hoodie - Detail',
                    'is_mockup_base' => false,
                    'print_area_coordinates' => null,
                ],
            ],
            'premium-pullover-hoodie' => [
                [
                    'image_path' => 'products/placeholders/premium-pullover-hoodie.jpg',
                    'alt_text' => 'Premium Pullover Hoodie',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 170,
                        'y' => 190,
                        'width' => 160,
                        'height' => 200,
                    ],
                ],
            ],
            'classic-crewneck-sweatshirt' => [
                [
                    'image_path' => 'products/placeholders/classic-crewneck-sweatshirt.jpg',
                    'alt_text' => 'Classic Crewneck Sweatshirt',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 155,
                        'y' => 150,
                        'width' => 190,
                        'height' => 240,
                    ],
                ],
            ],
            'signature-ceramic-mug' => [
                [
                    'image_path' => 'products/placeholders/signature-ceramic-mug.jpg',
                    'alt_text' => 'Signature Ceramic Mug',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 80,
                        'y' => 60,
                        'width' => 140,
                        'height' => 120,
                    ],
                ],
            ],
            'minimal-logo-mug' => [
                [
                    'image_path' => 'products/placeholders/minimal-logo-mug.jpg',
                    'alt_text' => 'Minimal Logo Mug',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 90,
                        'y' => 70,
                        'width' => 120,
                        'height' => 100,
                    ],
                ],
            ],
            'classic-baseball-cap' => [
                [
                    'image_path' => 'products/placeholders/classic-baseball-cap-front.jpg',
                    'alt_text' => 'Classic Baseball Cap - Front',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 100,
                        'y' => 30,
                        'width' => 100,
                        'height' => 60,
                    ],
                ],
                [
                    'image_path' => 'products/placeholders/classic-baseball-cap-side.jpg',
                    'alt_text' => 'Classic Baseball Cap - Side View',
                    'is_mockup_base' => false,
                    'print_area_coordinates' => null,
                ],
            ],
            'premium-embroidered-cap' => [
                [
                    'image_path' => 'products/placeholders/premium-embroidered-cap.jpg',
                    'alt_text' => 'Premium Embroidered Cap',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 100,
                        'y' => 25,
                        'width' => 110,
                        'height' => 70,
                    ],
                ],
            ],
            'heavyweight-streetwear-hoodie' => [
                [
                    'image_path' => 'products/placeholders/heavyweight-streetwear-hoodie-front.jpg',
                    'alt_text' => 'Heavyweight Streetwear Hoodie - Front',
                    'is_mockup_base' => true,
                    'print_area_coordinates' => [
                        'x' => 165,
                        'y' => 200,
                        'width' => 170,
                        'height' => 210,
                    ],
                ],
                [
                    'image_path' => 'products/placeholders/heavyweight-streetwear-hoodie-detail.jpg',
                    'alt_text' => 'Heavyweight Streetwear Hoodie - Detail',
                    'is_mockup_base' => false,
                    'print_area_coordinates' => null,
                ],
            ],
        ];

        foreach ($images as $productSlug => $imagesList) {
            $product = Product::where('slug', $productSlug)->first();

            if ($product) {
                foreach ($imagesList as $imageData) {
                    $imageData['product_id'] = $product->id;

                    ProductImage::updateOrCreate(
                        [
                            'product_id' => $imageData['product_id'],
                            'image_path' => $imageData['image_path'],
                        ],
                        $imageData
                    );
                }
            }
        }
    }
}
