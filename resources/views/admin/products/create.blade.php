@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page-title', 'Add Product')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Add Product</h1>
        <p class="text-secondary mb-0">
            Create a new merchandise product.
        </p>
    </div>

    <a
        href="{{ route('admin.products.index') }}"
        class="btn btn-outline-secondary"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Back to Products
    </a>

</div>

@if($errors->any())

    <div class="alert alert-danger">

        <div class="fw-semibold mb-2">
            Please fix the following errors:
        </div>

        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<form
    method="POST"
    action="{{ route('admin.products.store') }}"
>

    @csrf

    <div class="row g-4">

        {{-- Main Information --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-semibold mb-1">
                        Product Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Enter the basic information for this product.
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label
                            for="name"
                            class="form-label fw-semibold"
                        >
                            Product Name
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="Enter product name"
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label
                            for="slug"
                            class="form-label fw-semibold"
                        >
                            Slug
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug') }}"
                            placeholder="product-slug"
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

                    <div class="mb-4">

                        <label
                            for="category_id"
                            class="form-label fw-semibold"
                        >
                            Category
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                        >

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-0">

                        <label
                            for="description"
                            class="form-label fw-semibold"
                        >
                            Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="7"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Enter product description"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- SEO --}}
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

                        <label
                            for="seo_title"
                            class="form-label fw-semibold"
                        >
                            SEO Title
                        </label>

                        <input
                            type="text"
                            id="seo_title"
                            name="seo_title"
                            class="form-control @error('seo_title') is-invalid @enderror"
                            value="{{ old('seo_title') }}"
                            maxlength="255"
                            placeholder="SEO title"
                        >

                        @error('seo_title')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label
                            for="meta_description"
                            class="form-label fw-semibold"
                        >
                            Meta Description
                        </label>

                        <textarea
                            id="meta_description"
                            name="meta_description"
                            rows="4"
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

                    <div class="mb-4">

                        <label
                            for="focus_keyword"
                            class="form-label fw-semibold"
                        >
                            Focus Keyword
                        </label>

                        <input
                            type="text"
                            id="focus_keyword"
                            name="focus_keyword"
                            class="form-control @error('focus_keyword') is-invalid @enderror"
                            value="{{ old('focus_keyword') }}"
                            placeholder="Primary keyword"
                        >

                        @error('focus_keyword')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label
                            for="canonical_url"
                            class="form-label fw-semibold"
                        >
                            Canonical URL
                        </label>

                        <input
                            type="url"
                            id="canonical_url"
                            name="canonical_url"
                            class="form-control @error('canonical_url') is-invalid @enderror"
                            value="{{ old('canonical_url') }}"
                            placeholder="https://example.com/product/..."
                        >

                        @error('canonical_url')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label
                            for="og_image"
                            class="form-label fw-semibold"
                        >
                            Open Graph Image
                        </label>

                        <input
                            type="text"
                            id="og_image"
                            name="og_image"
                            class="form-control @error('og_image') is-invalid @enderror"
                            value="{{ old('og_image') }}"
                            placeholder="Image path"
                        >

                        @error('og_image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="form-check">

                        <input
                            type="hidden"
                            name="noindex"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            id="noindex"
                            name="noindex"
                            value="1"
                            class="form-check-input"
                            @checked(old('noindex'))
                        >

                        <label
                            for="noindex"
                            class="form-check-label fw-semibold"
                        >
                            No Index
                        </label>

                        <div class="form-text">
                            Prevent search engines from indexing this product.
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-semibold mb-1">
                        Pricing & Status
                    </h5>

                    <p class="text-secondary small mb-0">
                        Configure product availability.
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label
                            for="base_price"
                            class="form-label fw-semibold"
                        >
                            Base Price
                            <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                ₹
                            </span>

                            <input
                                type="number"
                                id="base_price"
                                name="base_price"
                                step="0.01"
                                min="0"
                                class="form-control @error('base_price') is-invalid @enderror"
                                value="{{ old('base_price') }}"
                                placeholder="0.00"
                            >

                        </div>

                        @error('base_price')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <div class="form-check form-switch">

                            <input
                                type="hidden"
                                name="coupon_available"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                id="coupon_available"
                                name="coupon_available"
                                value="1"
                                class="form-check-input"
                                @checked(old('coupon_available'))
                            >

                            <label
                                for="coupon_available"
                                class="form-check-label fw-semibold"
                            >
                                COD available
                            </label>

                        </div>

                    </div>

                    <div class="mb-4 d-none" id="advanceAmountWrapper">

                        <label
                            for="advance_amount"
                            class="form-label fw-semibold"
                        >
                            Advance Amount
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                ₹
                            </span>

                            <input
                                type="number"
                                id="advance_amount"
                                name="advance_amount"
                                step="0.01"
                                min="0"
                                class="form-control @error('advance_amount') is-invalid @enderror"
                                value="{{ old('advance_amount') }}"
                                placeholder="100.00"
                            >

                        </div>

                        @error('advance_amount')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-0">

                        <label
                            for="status"
                            class="form-label fw-semibold"
                        >
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >

                            <option
                                value="active"
                                @selected(old('status', 'active') === 'active')
                            >
                                Active
                            </option>

                            <option
                                value="inactive"
                                @selected(old('status') === 'inactive')
                            >
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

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
                            Create Product
                        </button>

                        <a
                            href="{{ route('admin.products.index') }}"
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const codToggle = document.getElementById('coupon_available');
        const advanceWrapper = document.getElementById('advanceAmountWrapper');

        if (!codToggle || !advanceWrapper) {
            return;
        }

        const syncCodVisibility = () => {
            advanceWrapper.classList.toggle('d-none', !codToggle.checked);
        };

        codToggle.addEventListener('change', syncCodVisibility);
        syncCodVisibility();
    });
</script>

@endsection
