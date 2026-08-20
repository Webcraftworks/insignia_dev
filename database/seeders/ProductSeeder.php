<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the products table.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Classic Premium T-Shirt',
                'slug' => 'classic-premium-tshirt',
                'category' => 'tshirts',
                'base_price' => 24.99,
                'description' => 'A timeless premium t-shirt crafted from high-quality cotton. Perfect for corporate branding, promotional events, or personal customization. Features a comfortable fit and exceptional durability for everyday wear.',
                'seo_title' => 'Classic Premium T-Shirt | Custom Apparel',
                'meta_description' => 'Premium quality custom t-shirt available for bulk orders and personalization.',
                'focus_keyword' => 'custom t-shirt',
            ],
            [
                'name' => 'Oversized Signature T-Shirt',
                'slug' => 'oversized-signature-tshirt',
                'category' => 'tshirts',
                'base_price' => 28.99,
                'description' => 'Trendy oversized t-shirt with a relaxed fit design. Ideal for streetwear branding and contemporary looks. Made from premium organic cotton blend for maximum comfort and print retention.',
                'seo_title' => 'Oversized Signature T-Shirt | Premium Fit',
                'meta_description' => 'Custom oversized t-shirt perfect for modern branding and casual wear.',
                'focus_keyword' => 'oversized custom t-shirt',
            ],
            [
                'name' => 'Essential Cotton Hoodie',
                'slug' => 'essential-cotton-hoodie',
                'category' => 'hoodies',
                'base_price' => 45.99,
                'description' => 'A versatile and cozy hoodie made from premium cotton blend. Features a kangaroo pouch pocket, adjustable drawstrings, and spacious hood. Ideal for team uniforms, corporate gifting, and personal branding.',
                'seo_title' => 'Essential Cotton Hoodie | Custom Apparel',
                'meta_description' => 'Premium cotton hoodie with full customization options for corporate and casual wear.',
                'focus_keyword' => 'custom hoodie',
            ],
            [
                'name' => 'Premium Pullover Hoodie',
                'slug' => 'premium-pullover-hoodie',
                'category' => 'hoodies',
                'base_price' => 54.99,
                'description' => 'Luxurious pullover hoodie featuring premium fleece lining and reinforced seams. Perfect for premium brand promotions and high-end corporate gifting. Enhanced comfort with moisture-wicking properties.',
                'seo_title' => 'Premium Pullover Hoodie | High-End Custom',
                'meta_description' => 'Luxury pullover hoodie with superior printing surface for premium branding.',
                'focus_keyword' => 'premium hoodie',
            ],
            [
                'name' => 'Classic Crewneck Sweatshirt',
                'slug' => 'classic-crewneck-sweatshirt',
                'category' => 'sweatshirts',
                'base_price' => 34.99,
                'description' => 'Timeless crewneck sweatshirt combining comfort with style. Features ribbed cuffs and waistband for a secure fit. Ideal for university branding, team events, and casual corporate wear.',
                'seo_title' => 'Classic Crewneck Sweatshirt | Comfortable Fit',
                'meta_description' => 'Durable custom crewneck sweatshirt perfect for organizations and teams.',
                'focus_keyword' => 'custom sweatshirt',
            ],
            [
                'name' => 'Signature Ceramic Mug',
                'slug' => 'signature-ceramic-mug',
                'category' => 'mugs',
                'base_price' => 12.99,
                'description' => 'High-quality ceramic mug with a smooth print surface and exceptional color vibrancy. Perfect for office merchandising, promotional gifts, and brand awareness campaigns. Dishwasher and microwave safe.',
                'seo_title' => 'Signature Ceramic Mug | Custom Drinkware',
                'meta_description' => 'Premium ceramic mug ideal for custom printing and corporate gifting.',
                'focus_keyword' => 'custom mug',
            ],
            [
                'name' => 'Minimal Logo Mug',
                'slug' => 'minimal-logo-mug',
                'category' => 'mugs',
                'base_price' => 14.99,
                'description' => 'Sleek and modern ceramic mug designed for minimalist branding. Features a generous capacity and ergonomic handle. Ideal for tech startups and contemporary companies seeking sophisticated promotional items.',
                'seo_title' => 'Minimal Logo Mug | Modern Design',
                'meta_description' => 'Contemporary ceramic mug perfect for modern brand promotions and office use.',
                'focus_keyword' => 'promotional mug',
            ],
            [
                'name' => 'Classic Baseball Cap',
                'slug' => 'classic-baseball-cap',
                'category' => 'caps',
                'base_price' => 18.99,
                'description' => 'Traditional baseball cap with an adjustable back strap. Premium cotton twill construction ensures durability and comfort. Perfect for outdoor events, sports teams, and casual corporate branding.',
                'seo_title' => 'Classic Baseball Cap | Adjustable Headwear',
                'meta_description' => 'Premium quality custom baseball cap available for bulk orders and personalization.',
                'focus_keyword' => 'custom cap',
            ],
            [
                'name' => 'Premium Embroidered Cap',
                'slug' => 'premium-embroidered-cap',
                'category' => 'caps',
                'base_price' => 22.99,
                'description' => 'High-end baseball cap featuring embroidery-optimized fabric. Premium construction with structured crown and curved bill. Ideal for luxury brand promotion and premium corporate gifting.',
                'seo_title' => 'Premium Embroidered Cap | High-End Headwear',
                'meta_description' => 'Premium embroidered baseball cap perfect for upscale brand promotions.',
                'focus_keyword' => 'embroidered cap',
            ],
            [
                'name' => 'Heavyweight Streetwear Hoodie',
                'slug' => 'heavyweight-streetwear-hoodie',
                'category' => 'hoodies',
                'base_price' => 64.99,
                'description' => 'Ultimate streetwear hoodie engineered for durability and style. Heavyweight fleece construction with reinforced seams and premium hardware. Perfect for fashion-forward brands and lifestyle promotions.',
                'seo_title' => 'Heavyweight Streetwear Hoodie | Premium Quality',
                'meta_description' => 'Luxury heavyweight hoodie for premium streetwear branding and custom design.',
                'focus_keyword' => 'streetwear hoodie',
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('slug', $productData['category'])->first();

            if ($category) {
                $productData['category_id'] = $category->id;
                unset($productData['category']);
                $productData['status'] = 'active';

                Product::updateOrCreate(
                    ['slug' => $productData['slug']],
                    $productData
                );
            }
        }
    }
}
