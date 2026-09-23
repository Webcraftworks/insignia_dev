@extends('admin.layouts.app')

@section('title', $recentProject->title)
@section('page-title', 'Recent Project Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $recentProject->title }}</h1>
        <p class="text-secondary mb-0">Project detail preview and media gallery.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.recent-projects.edit', $recentProject) }}" class="btn btn-dark">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('admin.recent-projects.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-semibold mb-1">Project Gallery</h5>
            </div>
            <div class="card-body p-4">
                @if($recentProject->media->isNotEmpty())
                    <div class="row g-3">
                        @foreach($recentProject->media as $media)
                            <div class="col-md-6">
                                <div class="border rounded overflow-hidden bg-light" style="min-height: 220px;">
                                    @if($media->file_type === 'video')
                                        <video src="{{ asset('storage/' . $media->file_path) }}" class="w-100 h-100 object-fit-cover" controls></video>
                                    @else
                                        <img src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $media->original_name ?? $recentProject->title }}" class="w-100 h-100 object-fit-cover">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-secondary py-5">
                        <i class="bi bi-images fs-2 d-block mb-2"></i>
                        No media uploaded for this project yet.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-semibold mb-1">Project Info</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <small class="text-secondary d-block">Client</small>
                    <strong>{{ $recentProject->client_name ?? '—' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Category</small>
                    <strong>{{ $recentProject->category ?? '—' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Location</small>
                    <strong>{{ $recentProject->location ?? '—' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Year</small>
                    <strong>{{ $recentProject->project_year ?? '—' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Status</small>
                    <span class="badge text-bg-{{ $recentProject->status === 'published' ? 'success' : 'warning' }}">{{ ucfirst($recentProject->status ?? 'draft') }}</span>
                </div>
                <div>
                    <small class="text-secondary d-block">Short Description</small>
                    <p class="mb-0 mt-2 text-secondary">{{ $recentProject->short_description ?? 'No short description.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white border-0 p-4">
        <h5 class="fw-semibold mb-1">Full Description</h5>
    </div>
    <div class="card-body p-4">
        <p class="mb-0 text-secondary">{{ $recentProject->description ?? 'No full description provided.' }}</p>
    </div>
</div>

@endsection
