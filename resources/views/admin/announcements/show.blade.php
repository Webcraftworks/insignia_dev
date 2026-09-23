@extends('admin.layouts.app')

@section('title', 'Announcement Details')
@section('page-title', 'Announcement Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Announcement Details</h1>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="btn btn-dark">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Badge</div>
                <div class="fs-5 fw-semibold">{{ $announcement->badge ?: 'New' }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Status</div>
                <span class="badge {{ $announcement->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }} px-3 py-2">
                    {{ ucfirst($announcement->status) }}
                </span>
            </div>

            <div class="col-12">
                <div class="text-secondary small text-uppercase mb-2">Message</div>
                <div class="fs-5">{{ $announcement->message }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Sort Order</div>
                <div class="fs-6">{{ $announcement->sort_order }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Created</div>
                <div class="fs-6">{{ $announcement->created_at?->format('d M Y, h:i A') }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
