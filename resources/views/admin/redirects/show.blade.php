@extends('admin.layouts.app')

@section('title', 'Redirect Details')
@section('page-title', 'Redirect Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Redirect Details</h1>
        <p class="text-secondary mb-0">Review the configured URL redirect.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.redirects.edit', $redirect) }}" class="btn btn-dark">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('admin.redirects.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-secondary d-block">Old URL</small>
                <div class="fw-semibold font-monospace">{{ $redirect->old_url }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">New URL</small>
                <div class="fw-semibold font-monospace">{{ $redirect->new_url }}</div>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">Redirect Type</small>
                <span class="badge text-bg-light">{{ $redirect->redirect_type }}</span>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">Created</small>
                <div class="fw-semibold">{{ $redirect->created_at?->format('d M Y, h:i A') }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
