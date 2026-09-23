<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        Announcement::query()->delete();

        $items = [
            [
                'badge' => 'New',
                'message' => 'Free Delivery on orders above ₹1499',
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'badge' => 'Hot',
                'message' => 'Free Shipping across India',
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'badge' => 'Deal',
                'message' => 'First order coupon: INSIGNIA10',
                'status' => 'active',
                'sort_order' => 3,
            ],
            [
                'badge' => 'VIP',
                'message' => 'Bulk gifting for teams & events',
                'status' => 'active',
                'sort_order' => 4,
            ],
        ];

        foreach ($items as $item) {
            Announcement::create($item);
        }
    }
}
