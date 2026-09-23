@extends('admin.layouts.app')

@section('title', 'Announcements')
@section('page-title', 'Announcements')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Announcements</h1>
        <p class="text-secondary mb-0">Manage the top marquee CTA messages shown on the storefront.</p>
    </div>

    <a href="{{ route('admin.announcements.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Announcement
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
                        <th>Badge</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($announcements as $announcement)
                        <tr>
                            <td class="px-4">{{ $announcements->firstItem() + $loop->index }}</td>
                            <td><span class="badge text-bg-light">{{ $announcement->badge ?: 'New' }}</span></td>
                            <td>{{ $announcement->message }}</td>
                            <td>
                                <span class="badge {{ $announcement->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ ucfirst($announcement->status) }}
                                </span>
                            </td>
                            <td>{{ $announcement->sort_order }}</td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.announcements.show', $announcement) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?');">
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
                                <i class="bi bi-megaphone fs-2 d-block mb-2"></i>
                                No announcements found.
                                <div class="mt-3">
                                    <a href="{{ route('admin.announcements.create') }}" class="btn btn-dark btn-sm">Add your first announcement</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($announcements->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $announcements->links() }}
        </div>
    @endif
</div>

@endsection
