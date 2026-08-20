@extends('admin.layouts.app')

@section('title', 'View Product Variant')
@section('page-title', 'View Product Variant')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">
            {{ $productVariant->sku }}
        </h1>

        <p class="text-secondary mb-0">
            Product variant details.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.product-variants.edit', $productVariant) }}"
            class="btn btn-dark"
        >
            <i class="bi bi-pencil me-1"></i>
            Edit Variant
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

<div class="row g-4">

    {{-- Variant Details --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Variant Information
                </h5>

                <p class="text-secondary small mb-0">
                    Size, color, SKU and inventory information.
                </p>

            </div>

            <div class="card-body p-4">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Product
                        </div>

                        <div class="fw-semibold">
                            {{ $productVariant->product?->name ?? '—' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            SKU
                        </div>

                        <div class="fw-semibold font-monospace">
                            {{ $productVariant->sku }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Size
                        </div>

                        <div class="fw-semibold">
                            {{ $productVariant->size ?: '—' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Color
                        </div>

                        <div class="fw-semibold">
                            {{ $productVariant->color ?: '—' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Stock Quantity
                        </div>

                        <div>

                            @if($productVariant->stock_quantity > 0)

                                <span class="badge text-bg-success">
                                    {{ $productVariant->stock_quantity }}
                                    In Stock
                                </span>

                            @else

                                <span class="badge text-bg-danger">
                                    Out of Stock
                                </span>

                            @endif

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Price Override
                        </div>

                        <div class="fw-semibold">

                            @if($productVariant->price_override !== null)

                                ₹{{ number_format($productVariant->price_override, 2) }}

                            @else

                                <span class="text-secondary">
                                    Product Base Price
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Summary --}}
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Variant Summary
                </h5>

            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-between py-3 border-bottom">

                    <span class="text-secondary">
                        SKU
                    </span>

                    <strong>
                        {{ $productVariant->sku }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between py-3 border-bottom">

                    <span class="text-secondary">
                        Stock
                    </span>

                    <strong>
                        {{ $productVariant->stock_quantity }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between py-3">

                    <span class="text-secondary">
                        Product
                    </span>

                    <strong>
                        {{ $productVariant->product?->name ?? '—' }}
                    </strong>

                </div>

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

                <div>

                    <div class="text-secondary small">
                        Last Updated
                    </div>

                    <div class="fw-semibold">
                        {{ $productVariant->updated_at?->format('d M Y, h:i A') }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
