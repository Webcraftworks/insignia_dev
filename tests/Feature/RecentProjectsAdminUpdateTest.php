<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\RecentProject;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RecentProjectsAdminUpdateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('status')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });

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
    }

    public function test_admin_can_publish_recent_project(): void
    {
        $admin = Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('secret123'),
            'status' => true,
        ]);

        $project = RecentProject::create([
            'title' => 'Old Project',
            'slug' => 'old-project',
            'status' => 'draft',
        ]);

        $this->actingAs($admin, 'admin')
            ->put('/admin/recent-projects/' . $project->id, [
                'title' => 'Old Project',
                'status' => 'Published',
                '_token' => csrf_token(),
            ]);

        $this->assertDatabaseHas('recent_projects', [
            'id' => $project->id,
            'status' => 'published',
        ]);
    }
}
