@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Edit Product</h1>

        <p class="text-secondary mb-0">
            Update product information and SEO settings.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.products.show', $product) }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-eye me-1"></i>
            View
        </a>

        <a
            href="{{ route('admin.products.index') }}"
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
    action="{{ route('admin.products.update', $product) }}"
>

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Product Information --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Product Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Update the basic product information.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Product Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                        >

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Slug <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="slug"
                            value="{{ old('slug', $product->slug) }}"
                            class="form-control @error('slug') is-invalid @enderror"
                        >

                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Category <span class="text-danger">*</span>
                        </label>

                        <select
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                        >

                            <option value="">
                                Select Category
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div>

                        <label class="form-label fw-semibold">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="7"
                            class="form-control @error('description') is-invalid @enderror"
                        >{{ old('description', $product->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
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
                                Search engine optimization settings.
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
                            value="{{ old('seo_title', $product->seo_title) }}"
                            maxlength="255"
                            class="form-control @error('seo_title') is-invalid @enderror"
                        >

                        @error('seo_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Meta Description
                        </label>

                        <textarea
                            name="meta_description"
                            rows="4"
                            maxlength="500"
                            class="form-control @error('meta_description') is-invalid @enderror"
                        >{{ old('meta_description', $product->meta_description) }}</textarea>

                        @error('meta_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Focus Keyword
                        </label>

                        <input
                            type="text"
                            name="focus_keyword"
                            value="{{ old('focus_keyword', $product->focus_keyword) }}"
                            class="form-control @error('focus_keyword') is-invalid @enderror"
                        >

                        @error('focus_keyword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Canonical URL
                        </label>

                        <input
                            type="url"
                            name="canonical_url"
                            value="{{ old('canonical_url', $product->canonical_url) }}"
                            class="form-control @error('canonical_url') is-invalid @enderror"
                        >

                        @error('canonical_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            OG Image
                        </label>

                        <input
                            type="text"
                            name="og_image"
                            value="{{ old('og_image', $product->og_image) }}"
                            class="form-control @error('og_image') is-invalid @enderror"
                        >

                        @error('og_image')
                            <div class="invalid-feedback">{{ $message }}</div>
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
                            name="noindex"
                            value="1"
                            id="noindex"
                            class="form-check-input"
                            @checked(old('noindex', $product->noindex))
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
                        Product availability settings.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Base Price <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                ₹
                            </span>

                            <input
                                type="number"
                                name="base_price"
                                value="{{ old('base_price', $product->base_price) }}"
                                step="0.01"
                                min="0"
                                class="form-control @error('base_price') is-invalid @enderror"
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
                                @checked(old('coupon_available', $product->coupon_available ?? false))
                            >

                            <label
                                for="coupon_available"
                                class="form-check-label fw-semibold"
                            >
                                COD available
                            </label>

                        </div>

                    </div>

                    <div class="mb-4 @unless(old('coupon_available', $product->coupon_available ?? false)) d-none @endunless" id="advanceAmountWrapper">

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
                                value="{{ old('advance_amount', $product->advance_amount ?? '') }}"
                                step="0.01"
                                min="0"
                                class="form-control @error('advance_amount') is-invalid @enderror"
                            >

                        </div>

                        @error('advance_amount')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div>

                        <label class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >

                            <option
                                value="active"
                                @selected(old('status', $product->status) === 'active')
                            >
                                Active
                            </option>

                            <option
                                value="inactive"
                                @selected(old('status', $product->status) === 'inactive')
                            >
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <div class="mb-3">

                        <div class="text-secondary small">
                            Created
                        </div>

                        <div class="fw-semibold">
                            {{ $product->created_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                    <div>

                        <div class="text-secondary small">
                            Last Updated
                        </div>

                        <div class="fw-semibold">
                            {{ $product->updated_at?->format('d M Y, h:i A') }}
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
                            Update Product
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
