@extends('admin.layouts.app')

@section('title', 'Edit Redirect')
@section('page-title', 'Edit Redirect')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Edit Redirect</h1>
        <p class="text-secondary mb-0">Update the old and new URL mapping.</p>
    </div>

    <a href="{{ route('admin.redirects.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.redirects.update', $redirect) }}">
    @csrf
    @method('PUT')

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label fw-semibold">Old URL <span class="text-danger">*</span></label>
                <input type="text" name="old_url" value="{{ old('old_url', $redirect->old_url) }}" class="form-control @error('old_url') is-invalid @enderror">
                @error('old_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">New URL <span class="text-danger">*</span></label>
                <input type="text" name="new_url" value="{{ old('new_url', $redirect->new_url) }}" class="form-control @error('new_url') is-invalid @enderror">
                @error('new_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="form-label fw-semibold">Redirect Type</label>
                <select name="redirect_type" class="form-select @error('redirect_type') is-invalid @enderror">
                    <option value="301" @selected(old('redirect_type', $redirect->redirect_type) == 301)>301 Permanent</option>
                    <option value="302" @selected(old('redirect_type', $redirect->redirect_type) == 302)>302 Found</option>
                    <option value="307" @selected(old('redirect_type', $redirect->redirect_type) == 307)>307 Temporary</option>
                    <option value="308" @selected(old('redirect_type', $redirect->redirect_type) == 308)>308 Permanent Redirect</option>
                </select>
                @error('redirect_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
        <a href="{{ route('admin.redirects.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-dark">Update Redirect</button>
    </div>
</form>

@endsection
