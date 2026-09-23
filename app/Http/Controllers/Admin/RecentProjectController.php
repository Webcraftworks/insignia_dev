<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RecentProjectRequest;
use App\Models\RecentProject;
use App\Models\RecentProjectMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecentProjectController extends Controller
{
    public function index(): View
    {
        $recentProjects = RecentProject::with('media')
            ->latest()
            ->paginate(12);

        return view('admin.recent-projects.index', compact('recentProjects'));
    }

    public function create(): View
    {
        return view('admin.recent-projects.create');
    }

    public function store(RecentProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['status'])) {
            $data['status'] = strtolower((string) $data['status']);
        }

        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        $project = RecentProject::create($data);

        $this->handleMediaUpload($project, $request);

        return redirect()
            ->route('admin.recent-projects.index')
            ->with('success', 'Recent project created successfully.');
    }

    public function show(RecentProject $recentProject): View
    {
        $recentProject->load('media');

        return view('admin.recent-projects.show', compact('recentProject'));
    }

    public function edit(RecentProject $recentProject): View
    {
        $recentProject->load('media');

        return view('admin.recent-projects.edit', compact('recentProject'));
    }

    public function update(
        RecentProjectRequest $request,
        RecentProject $recentProject
    ): RedirectResponse {
        $data = $request->validated();

        if (isset($data['status'])) {
            $data['status'] = strtolower((string) $data['status']);
        }

        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        $recentProject->update($data);

        $this->handleMediaUpload($recentProject, $request);

        return redirect()
            ->route('admin.recent-projects.index')
            ->with('success', 'Recent project updated successfully.');
    }

    public function destroy(RecentProject $recentProject): RedirectResponse
    {
        foreach ($recentProject->media as $media) {
            if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
                Storage::disk('public')->delete($media->file_path);
            }
        }

        $recentProject->delete();

        return redirect()
            ->route('admin.recent-projects.index')
            ->with('success', 'Recent project deleted successfully.');
    }

    public function destroyMedia(RecentProject $recentProject, RecentProjectMedia $media): RedirectResponse
    {
        if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return back()->with('success', 'Media removed successfully.');
    }

    protected function handleMediaUpload(RecentProject $project, $request): void
    {
        if (!$request->hasFile('media')) {
            return;
        }

        $count = 0;

        foreach ($request->file('media') as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $fileType = $this->detectMediaType($file);
            $path = $file->store('recent-projects', 'public');

            $project->media()->create([
                'file_type' => $fileType,
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'sort_order' => $count,
            ]);

            $count++;
        }

        if ($project->media()->exists() && empty($project->featured_image)) {
            $project->update([
                'featured_image' => $project->media()->first()->file_path,
            ]);
        }
    }

    protected function detectMediaType($file): string
    {
        $mimeType = $file->getClientMimeType();

        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }

        return 'image';
    }
}
