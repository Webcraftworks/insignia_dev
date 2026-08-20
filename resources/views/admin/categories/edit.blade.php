@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Edit Category</h1>

        <p class="text-secondary mb-0">
            Update category information and SEO settings.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.categories.show', $category) }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-eye me-1"></i>
            View
        </a>

        <a
            href="{{ route('admin.categories.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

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

<form
    method="POST"
    action="{{ route('admin.categories.update', $category) }}"
>

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Category Information --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Category Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Update the category information.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Category Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $category->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Slug <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="slug"
                            value="{{ old('slug', $category->slug) }}"
                            class="form-control @error('slug') is-invalid @enderror"
                        >

                        @error('slug')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div>

                        <label class="form-label fw-semibold">
                            Parent Category
                        </label>

                        <select
                            name="parent_id"
                            class="form-select @error('parent_id') is-invalid @enderror"
                        >

                            <option value="">
                                No Parent — Main Category
                            </option>

                            @foreach($categories as $parent)

                                <option
                                    value="{{ $parent->id }}"
                                    @selected(old('parent_id', $category->parent_id) == $parent->id)
                                >
                                    {{ $parent->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('parent_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- SEO Settings --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex align-items-center gap-2">

                        <div class="bg-light rounded p-2">
                            <i class="bi bi-search"></i>
                        </div>

                        <div>

                            <h5 class="fw-semibold mb-1">
                                SEO Settings
                            </h5>

                            <p class="text-secondary small mb-0">
                                Configure search engine metadata.
                            </p>

                        </div>

                    </div>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            SEO Title
                        </label>

                        <input
                            type="text"
                            name="seo_title"
                            value="{{ old('seo_title', $category->seo_title) }}"
                            maxlength="255"
                            class="form-control @error('seo_title') is-invalid @enderror"
                        >

                        @error('seo_title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div>

                        <label class="form-label fw-semibold">
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            rows="5"
                            maxlength="500"
                            class="form-control @error('meta_description') is-invalid @enderror"
                        >{{ old('meta_description', $category->meta_description) }}</textarea>

                        @error('meta_description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <div class="mb-3">

                        <div class="text-secondary small">
                            Products
                        </div>

                        <div class="fw-semibold">
                            {{ $category->products()->count() }}
                        </div>

                    </div>

                    <div>

                        <div class="text-secondary small">
                            Created
                        </div>

                        <div class="fw-semibold">
                            {{ $category->created_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                </div>

            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-check-lg me-1"></i>
                            Update Category
                        </button>

                        <a
                            href="{{ route('admin.categories.index') }}"
                            class="btn btn-light"
                        >
                            Cancel
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</form>

@endsection
