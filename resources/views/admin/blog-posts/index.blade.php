@extends('admin.layouts.app')

@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Blog Posts</h1>
        <p class="text-secondary mb-0">Create and manage journal posts, articles, and SEO content.</p>
    </div>

    <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Blog Post
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">#</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogPosts as $blogPost)
                        <tr>
                            <td class="px-4">{{ $blogPosts->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $blogPost->title }}</div>
                            </td>
                            <td>
                                <span class="font-monospace text-secondary">{{ $blogPost->slug }}</span>
                            </td>
                            <td>
                                @if($blogPost->published_at && $blogPost->published_at->isPast())
                                    <span class="badge text-bg-success">Published</span>
                                @else
                                    <span class="badge text-bg-warning text-dark">Draft</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-secondary small">
                                    {{ $blogPost->published_at?->format('d M Y') ?? 'Not set' }}
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.blog-posts.show', $blogPost) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.blog-posts.edit', $blogPost) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.blog-posts.destroy', $blogPost) }}" onsubmit="return confirm('Delete this blog post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-journal-text fs-2 d-block mb-2"></i>
                                No blog posts found.
                                <div class="mt-3">
                                    <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-dark btn-sm">Add your first blog post</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($blogPosts->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $blogPosts->links() }}
        </div>
    @endif
</div>

@endsection
