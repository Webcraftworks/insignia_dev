@extends('layouts.app')

@section('title', 'Recent Projects — INSIGNIA')

@section('meta_description')
Recent projects and custom merchandise work delivered for brands, teams, and premium gifting experiences.
@endsection

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container">
        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Recent Work</span>
            <h1 class="insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">Featured projects that shaped memorable brand experiences.</h1>
            <p class="mb-0 mx-auto" style="max-width: 720px; color: var(--insignia-muted); line-height: 1.8;">
                A closer look at the custom merchandise, gifting, and event branding work we have delivered for ambitious businesses.
            </p>
        </div>

        @if($projects->isEmpty())
            <div class="insignia-card p-5 text-center" style="color: var(--insignia-muted);">
                No recent projects are published yet.
            </div>
        @else
            <div class="row g-4">
                @foreach($projects as $project)
                    @php
                        $mediaCollection = \Illuminate\Support\Facades\Schema::hasTable('recent_project_media') ? $project->media : collect();
                        $featuredMedia = $mediaCollection->first();
                        $featuredImage = $featuredMedia && $featuredMedia->file_type === 'image' ? asset('storage/' . $featuredMedia->file_path) : ($project->featured_image ? asset('storage/' . $project->featured_image) : null);
                    @endphp

                    <div class="col-md-6 col-xl-4">
                        <a href="{{ route('recent-projects.show', $project->slug) }}" class="text-decoration-none">
                            <div class="insignia-card h-100 overflow-hidden" style="border-color: rgba(201, 161, 90, 0.2);">
                                <div style="height: 240px; background: rgba(255,255,255,0.02);">
                                    @if($featuredImage)
                                        <img src="{{ $featuredImage }}" alt="{{ $project->title }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--insignia-muted);">
                                            <i class="bi bi-image fs-1"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="small text-uppercase mb-2" style="color: var(--insignia-gold); letter-spacing: 2px;">{{ $project->category ?? 'Featured Project' }}</div>
                                    <h3 class="insignia-serif mb-2" style="color: var(--insignia-white);">{{ $project->title }}</h3>
                                    <p class="mb-3" style="color: var(--insignia-muted); line-height: 1.7;">{{ $project->short_description ?: Str::limit(strip_tags($project->description ?? ''), 120) }}</p>
                                    <div class="small" style="color: var(--insignia-gold);">View case study →</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
