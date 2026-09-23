<?php

namespace Tests\Feature;

use App\Models\RecentProject;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RecentProjectsPublicPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('recent_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client_name')->nullable();
            $table->string('category')->nullable();
            $table->string('location')->nullable();
            $table->year('project_year')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('status')->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('recent_project_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recent_project_id')->constrained()->cascadeOnDelete();
            $table->string('file_type')->default('image');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function test_public_recent_projects_index_loads(): void
    {
        RecentProject::create([
            'title' => 'Studio Launch Campaign',
            'slug' => 'studio-launch-campaign',
            'client_name' => 'Northstar Labs',
            'category' => 'Branding',
            'location' => 'Bengaluru',
            'project_year' => 2026,
            'short_description' => 'Launch campaign for a premium creative studio.',
            'status' => 'published',
            'sort_order' => 1,
        ]);

        $response = $this->get('/recent-projects');

        $response->assertOk();
        $response->assertSee('Studio Launch Campaign');
    }

    public function test_public_recent_project_detail_loads(): void
    {
        RecentProject::create([
            'title' => 'Client Gift Box Rollout',
            'slug' => 'client-gift-box-rollout',
            'client_name' => 'Northstar Labs',
            'category' => 'Gifting',
            'location' => 'Delhi',
            'project_year' => 2026,
            'short_description' => 'Gift box rollout across client onboarding.',
            'status' => 'published',
            'sort_order' => 2,
        ]);

        $response = $this->get('/recent-projects/client-gift-box-rollout');

        $response->assertOk();
        $response->assertSee('Client Gift Box Rollout');
    }

    public function test_recent_project_detail_reveal_script_tracks_gallery_cards(): void
    {
        RecentProject::create([
            'title' => 'Luxury Packaging Story',
            'slug' => 'luxury-packaging-story',
            'client_name' => 'Oak & Co.',
            'category' => 'Packaging',
            'location' => 'Mumbai',
            'project_year' => 2026,
            'short_description' => 'Premium packaging story for a luxury brand.',
            'status' => 'published',
            'sort_order' => 3,
        ]);

        $response = $this->get('/recent-projects/luxury-packaging-story');

        $response->assertOk();
        $response->assertSee(".project-gallery-item");
        $response->assertSee(".project-story-card");
    }
}
