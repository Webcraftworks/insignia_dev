<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AnnouncementBarTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->default('New');
            $table->string('message');
            $table->string('status')->default('active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function test_announcement_bar_uses_dynamic_admin_message(): void
    {
        \App\Models\Announcement::create([
            'badge' => 'VIP',
            'message' => 'Free shipping on all bulk orders',
            'status' => 'active',
            'sort_order' => 1,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('VIP');
        $response->assertSee('Free shipping on all bulk orders');
    }
}
