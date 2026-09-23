@extends('admin.layouts.app')

@section('title', 'Redirects')
@section('page-title', 'Redirects')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Redirects</h1>
        <p class="text-secondary mb-0">Manage URL redirects for old links and SEO cleanup.</p>
    </div>

    <a href="{{ route('admin.redirects.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Redirect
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
                        <th>Old URL</th>
                        <th>New URL</th>
                        <th>Type</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redirects as $redirect)
                        <tr>
                            <td class="px-4">{{ $redirects->firstItem() + $loop->index }}</td>
                            <td><span class="font-monospace text-secondary">{{ $redirect->old_url }}</span></td>
                            <td><span class="font-monospace text-secondary">{{ $redirect->new_url }}</span></td>
                            <td><span class="badge text-bg-light">{{ $redirect->redirect_type }}</span></td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.redirects.show', $redirect) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.redirects.edit', $redirect) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.redirects.destroy', $redirect) }}" onsubmit="return confirm('Delete this redirect?');">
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
                            <td colspan="5" class="text-center py-5 text-secondary">
                                <i class="bi bi-arrow-left-right fs-2 d-block mb-2"></i>
                                No redirects found.
                                <div class="mt-3">
                                    <a href="{{ route('admin.redirects.create') }}" class="btn btn-dark btn-sm">Add your first redirect</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($redirects->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $redirects->links() }}
        </div>
    @endif
</div>

@endsection
