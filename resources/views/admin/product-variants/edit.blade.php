@extends('admin.layouts.app')

@section('title', 'Edit Product Variant')
@section('page-title', 'Edit Product Variant')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Edit Product Variant</h1>

        <p class="text-secondary mb-0">
            Update variant details, pricing and stock.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.product-variants.show', $productVariant) }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-eye me-1"></i>
            View
        </a>

        <a
            href="{{ route('admin.product-variants.index') }}"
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
    action="{{ route('admin.product-variants.update', $productVariant) }}"
>

    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Variant Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Update the product variant.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Product <span class="text-danger">*</span>
                        </label>

                        <select
                            name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror"
                        >

                            <option value="">
                                Select Product
                            </option>

                            @foreach($products as $product)

                                <option
                                    value="{{ $product->id }}"
                                    @selected(old('product_id', $productVariant->product_id) == $product->id)
                                >
                                    {{ $product->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('product_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Size
                            </label>

                            <input
                                type="text"
                                name="size"
                                value="{{ old('size', $productVariant->size) }}"
                                class="form-control @error('size') is-invalid @enderror"
                                placeholder="e.g. S, M, L, XL"
                            >

                            @error('size')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Color
                            </label>

                            <input
                                type="text"
                                name="color"
                                value="{{ old('color', $productVariant->color) }}"
                                class="form-control @error('color') is-invalid @enderror"
                                placeholder="e.g. Black"
                            >

                            @error('color')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                SKU <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="sku"
                                value="{{ old('sku', $productVariant->sku) }}"
                                class="form-control @error('sku') is-invalid @enderror"
                                placeholder="Enter unique SKU"
                            >

                            @error('sku')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Stock Quantity <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="stock_quantity"
                                value="{{ old('stock_quantity', $productVariant->stock_quantity) }}"
                                min="0"
                                class="form-control @error('stock_quantity') is-invalid @enderror"
                            >

                            @error('stock_quantity')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Pricing
                    </h5>

                    <p class="text-secondary small mb-0">
                        Variant-specific price override.
                    </p>

                </div>

                <div class="card-body p-4">

                    <label class="form-label fw-semibold">
                        Price Override
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            ₹
                        </span>

                        <input
                            type="number"
                            name="price_override"
                            value="{{ old('price_override', $productVariant->price_override) }}"
                            step="0.01"
                            min="0"
                            class="form-control @error('price_override') is-invalid @enderror"
                            placeholder="Leave empty for base price"
                        >

                    </div>

                    <div class="form-text">
                        Leave empty to use the product's base price.
                    </div>

                    @error('price_override')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="mb-3">

                        <div class="text-secondary small">
                            Created
                        </div>

                        <div class="fw-semibold">
                            {{ $productVariant->created_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                    <div class="mb-4">

                        <div class="text-secondary small">
                            Last Updated
                        </div>

                        <div class="fw-semibold">
                            {{ $productVariant->updated_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-check-lg me-1"></i>
                            Update Variant
                        </button>

                        <a
                            href="{{ route('admin.product-variants.index') }}"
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
