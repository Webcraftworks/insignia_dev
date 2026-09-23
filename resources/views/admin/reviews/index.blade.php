@extends('admin.layouts.app')

@section('title', 'Reviews')
@section('page-title', 'Reviews')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Testimonials</h1>
        <p class="text-secondary mb-0">Approve or reject product-based customer feedback before it appears publicly.</p>
    </div>

    <a href="{{ route('admin.reviews.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Review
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
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Source</th>
                        <th>Product / Company</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $review->type ?? 'product_review')) }}</div>
                                <small class="text-secondary">{{ $review->user?->name ?? 'Unknown' }}</small>
                            </td>
                            <td>
                                @if(($review->type ?? 'product_review') === 'testimonial')
                                    {{ $review->company_name ?? 'Company' }}
                                @else
                                    {{ $review->product?->name ?? '—' }}
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-light">{{ $review->rating }}/5</span>
                            </td>
                            <td style="max-width: 320px;">
                                <div class="text-wrap">{{ $review->comment }}</div>
                            </td>
                            <td>
                                @if($review->status === 'approved')
                                    <span class="badge text-bg-success">Approved</span>
                                @elseif($review->status === 'pending')
                                    <span class="badge text-bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge text-bg-secondary">Rejected</span>
                                @endif
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    @if($review->status !== 'approved')
                                        <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    @endif

                                    @if($review->status !== 'rejected')
                                        <form method="POST" action="{{ route('admin.reviews.reject', $review) }}" class="ms-2">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">Reject</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="ms-2" onsubmit="return confirm('Delete this review?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                No reviews found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($reviews->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $reviews->links() }}
        </div>
    @endif
</div>

@endsection
