<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the categories table.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'T-Shirts',
                'slug' => 'tshirts',
                'seo_title' => 'Custom T-Shirts | INSIGNIA Premium Merchandise',
                'meta_description' => 'High-quality custom t-shirts with premium printing and personalization options.',
            ],
            [
                'name' => 'Hoodies',
                'slug' => 'hoodies',
                'seo_title' => 'Custom Hoodies | INSIGNIA Premium Apparel',
                'meta_description' => 'Premium custom hoodies perfect for branding and personal expression.',
            ],
            [
                'name' => 'Sweatshirts',
                'slug' => 'sweatshirts',
                'seo_title' => 'Custom Sweatshirts | INSIGNIA Merchandise',
                'meta_description' => 'Comfortable custom sweatshirts ideal for team uniforms and promotions.',
            ],
            [
                'name' => 'Mugs',
                'slug' => 'mugs',
                'seo_title' => 'Custom Mugs | INSIGNIA Drinkware',
                'meta_description' => 'Personalized ceramic mugs perfect for gifts and office merchandise.',
            ],
            [
                'name' => 'Caps',
                'slug' => 'caps',
                'seo_title' => 'Custom Caps | INSIGNIA Headwear',
                'meta_description' => 'Premium custom caps with embroidery and print options.',
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }
    }
}
