@extends('admin.layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add Category')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Add Category</h1>

        <p class="text-secondary mb-0">
            Create a new product category.
        </p>
    </div>

    <a
        href="{{ route('admin.categories.index') }}"
        class="btn btn-outline-secondary"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Back to Categories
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

<form
    method="POST"
    action="{{ route('admin.categories.store') }}"
>

    @csrf

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Category Information --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Category Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Basic information about the category.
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
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter category name"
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
                            value="{{ old('slug') }}"
                            class="form-control @error('slug') is-invalid @enderror"
                            placeholder="category-slug"
                        >

                        <div class="form-text">
                            Use a clean URL-friendly slug.
                        </div>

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

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('parent_id') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        <div class="form-text">
                            Select a parent if this is a sub-category.
                        </div>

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
                            value="{{ old('seo_title') }}"
                            maxlength="255"
                            class="form-control @error('seo_title') is-invalid @enderror"
                            placeholder="SEO title"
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
                            placeholder="Enter meta description"
                        >{{ old('meta_description') }}</textarea>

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

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-check-lg me-1"></i>
                            Create Category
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
