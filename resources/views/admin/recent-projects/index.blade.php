@extends('admin.layouts.app')

@section('title', 'Recent Projects')
@section('page-title', 'Recent Projects')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Recent Projects</h1>
        <p class="text-secondary mb-0">Upload project visuals, videos, and portfolio highlights.</p>
    </div>

    <a href="{{ route('admin.recent-projects.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Project
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    @forelse($recentProjects as $project)
        <div class="col-xl-4 col-lg-6">
            <div class="card border-0 shadow-sm h-100 overflow-hidden">
                <div class="position-relative" style="height: 220px; background: #f3f4f6;">
                    @if($project->featured_image)
                        <img src="{{ asset('storage/' . $project->featured_image) }}" alt="{{ $project->title }}" class="w-100 h-100 object-fit-cover">
                    @else
                        <div class="d-flex align-items-center justify-content-center w-100 h-100 text-secondary">
                            <i class="bi bi-image fs-1"></i>
                        </div>
                    @endif
                    <span class="position-absolute top-0 end-0 m-3 badge text-bg-dark">{{ ucfirst($project->status ?? 'draft') }}</span>
                </div>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $project->title }}</h5>
                            <small class="text-secondary">{{ $project->client_name ?? 'Client' }}</small>
                        </div>
                        <span class="badge text-bg-light">{{ $project->category ?? 'General' }}</span>
                    </div>

                    <p class="text-secondary small mb-3">{{ Str::limit($project->short_description ?? $project->description ?? 'No description available.', 120) }}</p>

                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <div class="small text-secondary">
                            {{ $project->project_year ?? '—' }}
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('admin.recent-projects.show', $project) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('admin.recent-projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.recent-projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5 text-secondary">
                    <i class="bi bi-images fs-2 d-block mb-2"></i>
                    No recent projects found.
                    <div class="mt-3">
                        <a href="{{ route('admin.recent-projects.create') }}" class="btn btn-dark btn-sm">Add your first project</a>
                    </div>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if($recentProjects->hasPages())
    <div class="mt-4">
        {{ $recentProjects->links() }}
    </div>
@endif

@endsection
