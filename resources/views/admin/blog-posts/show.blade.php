@extends('admin.layouts.app')

@section('title', $blogPost->title)
@section('page-title', 'Blog Post Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $blogPost->title }}</h1>
        <p class="text-secondary mb-0">Preview and manage the selected blog post.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.blog-posts.edit', $blogPost) }}" class="btn btn-dark">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('admin.blog-posts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @if($blogPost->featured_image)
                    <img src="{{ $blogPost->featured_image }}" alt="{{ $blogPost->title }}" class="img-fluid rounded mb-4" style="max-height: 420px; width: 100%; object-fit: cover;">
                @endif

                <div class="content-richtext">
                    {!! nl2br(e($blogPost->content)) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-semibold mb-1">Details</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <small class="text-secondary d-block">Slug</small>
                    <strong>{{ $blogPost->slug }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Published</small>
                    <strong>{{ $blogPost->published_at?->format('d M Y, h:i A') ?? 'Not published yet' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">Status</small>
                    @if($blogPost->published_at && $blogPost->published_at->isPast())
                        <span class="badge text-bg-success">Published</span>
                    @else
                        <span class="badge text-bg-warning text-dark">Draft</span>
                    @endif
                </div>
                <div class="mb-3">
                    <small class="text-secondary d-block">SEO Title</small>
                    <strong>{{ $blogPost->seo_title ?? '—' }}</strong>
                </div>
                <div>
                    <small class="text-secondary d-block">Meta Description</small>
                    <strong>{{ $blogPost->meta_description ?? '—' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
