@extends('layouts.app')

@section('title', $project->title . ' — INSIGNIA')

@section('meta_description')
{{ $project->short_description ?: Str::limit(strip_tags($project->description ?? ''), 160) }}
@endsection

@section('content')
<style>
    .project-hero-shell {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
        border: 1px solid rgba(201, 161, 90, 0.16);
        box-shadow: 0 22px 60px rgba(0,0,0,0.18);
    }

    .project-story-card {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(201, 161, 90, 0.18);
        border-radius: 24px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
    }

    .project-gallery-item {
        width: min(100%, 860px);
        height: 430px;
        border-radius: 26px;
        overflow: hidden;
        background: #0d1117;
        border: 1px solid rgba(201, 161, 90, 0.12);
        box-shadow: 0 18px 34px rgba(0,0,0,0.12);
        transform: translateY(0);
        transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }

    .project-gallery-item:hover {
        transform: translateY(-4px);
        border-color: rgba(201, 161, 90, 0.32);
        box-shadow: 0 22px 42px rgba(201, 161, 90, 0.08);
    }

    .project-gallery-media {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        background: #0d1117;
    }

    .project-story-copy {
        color: var(--insignia-muted);
        line-height: 1.9;
        font-size: 1.02rem;
    }

    .project-story-copy p {
        margin-bottom: 1.1rem;
    }

    .project-meta-list {
        display: grid;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding: 0;
        list-style: none;
    }

    .project-meta-list li {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.7rem;
        border-bottom: 1px solid rgba(201, 161, 90, 0.12);
        color: var(--insignia-muted);
    }

    .project-meta-list strong {
        color: var(--insignia-white);
        font-weight: 600;
    }
</style>

<section class="insignia-section insignia-section-dark">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('recent-projects.index') }}" class="text-decoration-none small" style="color: var(--insignia-muted);">Recent Projects</a>
            <span class="mx-2" style="color: var(--insignia-border);">/</span>
            <span class="small" style="color: var(--insignia-gold);">{{ $project->title }}</span>
        </div>

        <div class="project-hero-shell p-3 p-lg-4">
            <div class="row g-5 align-items-start">
                <div class="col-lg-8">
                    @php
                        $mediaItems = \Illuminate\Support\Facades\Schema::hasTable('recent_project_media') ? $project->media->take(8) : collect();
                    @endphp

                    @if($mediaItems->isNotEmpty())
                        @foreach($mediaItems as $media)
                            <div class="project-gallery-item mb-4 insignia-scroll-reveal">
                                @if($media->file_type === 'video')
                                    <video controls class="project-gallery-media" style="max-height:520px; background:#111;">
                                        <source src="{{ asset('storage/' . $media->file_path) }}" type="{{ $media->mime_type ?: 'video/mp4' }}">
                                    </video>
                                @else
                                    <img src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $project->title }}" class="project-gallery-media" style="max-height:520px;">
                                @endif
                            </div>
                        @endforeach
                    @elseif($project->featured_image)
                        <div class="project-gallery-item insignia-scroll-reveal">
                            <img src="{{ asset('storage/' . $project->featured_image) }}" alt="{{ $project->title }}" class="project-gallery-media" style="max-height:520px;">
                        </div>
                    @else
                        <div class="insignia-card p-5 text-center insignia-scroll-reveal" style="color: var(--insignia-muted);">
                            <i class="bi bi-image fs-1 d-block mb-3"></i>
                            No project media available yet.
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <aside class="project-story-card p-4 p-lg-4 insignia-scroll-reveal">
                        <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">{{ $project->category ?? 'Project Highlight' }}</div>
                        <h1 class="insignia-serif mb-3" style="color: var(--insignia-white); font-size: clamp(2.2rem, 3vw, 3.3rem); line-height: 1.05;">{{ $project->title }}</h1>

                        @if($project->client_name || $project->location || $project->project_year)
                            <ul class="project-meta-list">
                                @if($project->client_name)
                                    <li><strong>Client</strong><span>{{ $project->client_name }}</span></li>
                                @endif
                                @if($project->location)
                                    <li><strong>Location</strong><span>{{ $project->location }}</span></li>
                                @endif
                                @if($project->project_year)
                                    <li><strong>Year</strong><span>{{ $project->project_year }}</span></li>
                                @endif
                            </ul>
                        @endif

                        @if($project->short_description)
                            <p class="mt-4 mb-3" style="color: var(--insignia-white); font-size: 1.06rem; line-height: 1.8;">{{ $project->short_description }}</p>
                        @endif

                        @if($project->description)
                            <div class="project-story-copy mt-3">
                                {!! nl2br(e($project->description)) !!}
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </div>
    </div>
</section>

@if($relatedProjects->isNotEmpty())
<section class="insignia-section insignia-section-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">More Work</span>
            <h2 class="insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">Related projects</h2>
        </div>

        <div class="row g-4">
            @foreach($relatedProjects as $related)
                @php
                    $relatedMediaCollection = \Illuminate\Support\Facades\Schema::hasTable('recent_project_media') ? $related->media : collect();
                    $relatedMedia = $relatedMediaCollection->first();
                    $relatedImage = $relatedMedia && $relatedMedia->file_type === 'image' ? asset('storage/' . $relatedMedia->file_path) : ($related->featured_image ? asset('storage/' . $related->featured_image) : null);
                @endphp
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('recent-projects.show', $related->slug) }}" class="text-decoration-none">
                        <div class="insignia-card h-100 overflow-hidden">
                            <div style="height: 220px; background: rgba(255,255,255,0.02);">
                                @if($relatedImage)
                                    <img src="{{ $relatedImage }}" alt="{{ $related->title }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--insignia-muted);"><i class="bi bi-image fs-1"></i></div>
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1px;">{{ $related->category ?? 'Project' }}</div>
                                <h5 class="insignia-serif mt-2 mb-0" style="color: var(--insignia-white);">{{ $related->title }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
