<?php

namespace App\Http\Controllers;

use App\Models\RecentProject;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class RecentProjectPublicController extends Controller
{
    public function index(): View
    {
        $projectsQuery = RecentProject::query()
            ->where('status', 'published');

        if (Schema::hasTable('recent_project_media')) {
            $projectsQuery->with('media');
        }

        $projects = $projectsQuery
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('recent-projects.index', compact('projects'));
    }

    public function show(string $slug): View
    {
        $projectQuery = RecentProject::query()
            ->where('slug', $slug)
            ->where('status', 'published');

        if (Schema::hasTable('recent_project_media')) {
            $projectQuery->with('media');
        }

        $project = $projectQuery->firstOrFail();

        $relatedProjectsQuery = RecentProject::query()
            ->where('status', 'published')
            ->whereKeyNot($project->getKey());

        if (Schema::hasTable('recent_project_media')) {
            $relatedProjectsQuery->with('media');
        }

        $relatedProjects = $relatedProjectsQuery
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        return view('recent-projects.show', compact('project', 'relatedProjects'));
    }
}
