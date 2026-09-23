<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\RecentProject;
use App\Models\Review;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $announcements = collect();
        $testimonials = collect();
        $recentProjects = collect();

        if (Schema::hasTable('announcements')) {
            $announcements = Announcement::query()
                ->where('status', 'active')
                ->orderBy('sort_order')
                ->orderByDesc('created_at')
                ->get();
        }

        if (Schema::hasTable('reviews')) {
            $testimonials = Review::query()
                ->where('status', 'approved')
                ->where('type', 'testimonial')
                ->with(['user', 'product'])
                ->latest()
                ->take(12)
                ->get();
        }

        if (Schema::hasTable('recent_projects')) {
            $recentProjectsQuery = RecentProject::query()
                ->where('status', 'published');

            if (Schema::hasTable('recent_project_media')) {
                $recentProjectsQuery->with('media');
            }

            $recentProjects = $recentProjectsQuery
                ->latest('sort_order')
                ->latest()
                ->take(10)
                ->get();
        }

        return view('home', compact('announcements', 'testimonials', 'recentProjects'));
    }
}
