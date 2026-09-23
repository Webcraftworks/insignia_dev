<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $productId = Product::query()->value('id');

        $testimonials = [
            [
                'company_name' => 'Aarav Studio',
                'comment' => 'Our bulk order was delivered exactly on time, and the print quality was better than expected. The team was professional, responsive, and thoughtful throughout the process.',
                'rating' => 5,
                'status' => 'approved',
                'type' => 'testimonial',
                'user_id' => $user?->id,
                'product_id' => $productId,
            ],
            [
                'company_name' => 'Northline Events',
                'comment' => 'From design approvals to final delivery, the experience was smooth and premium. Our team loved the finish and the communication was excellent.',
                'rating' => 5,
                'status' => 'approved',
                'type' => 'testimonial',
                'user_id' => $user?->id,
                'product_id' => $productId,
            ],
            [
                'company_name' => 'Urban Nest',
                'comment' => 'We ordered custom merchandise for our launch and the final output looked premium. The turnaround time was fast and the support team helped us through every step.',
                'rating' => 4,
                'status' => 'approved',
                'type' => 'testimonial',
                'user_id' => $user?->id,
                'product_id' => $productId,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Review::updateOrCreate(
                [
                    'company_name' => $testimonial['company_name'],
                    'type' => 'testimonial',
                ],
                $testimonial
            );
        }
    }
}
