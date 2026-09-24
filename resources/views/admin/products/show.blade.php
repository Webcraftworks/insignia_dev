@extends('admin.layouts.app')

@section('title', 'View Product')
@section('page-title', 'View Product')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">
            {{ $product->name }}
        </h1>

        <p class="text-secondary mb-0">
            Product details, variants, images and SEO information.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.products.edit', $product) }}"
            class="btn btn-dark"
        >
            <i class="bi bi-pencil me-1"></i>
            Edit Product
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

<div class="row g-4">

    {{-- Main Product Details --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <h5 class="fw-semibold mb-1">
                            Product Information
                        </h5>

                        <p class="text-secondary small mb-0">
                            Basic product information.
                        </p>
                    </div>

                    @if($product->status === 'active')

                        <span class="badge text-bg-success">
                            Active
                        </span>

                    @else

                        <span class="badge text-bg-secondary">
                            Inactive
                        </span>

                    @endif

                </div>

            </div>

            <div class="card-body p-4">

                <div class="row g-4">

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Product Name
                        </div>

                        <div class="fw-semibold">
                            {{ $product->name }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Slug
                        </div>

                        <div class="fw-semibold">
                            {{ $product->slug }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Category
                        </div>

                        <div class="fw-semibold">
                            {{ $product->category?->name ?? '—' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-secondary small mb-1">
                            Base Price
                        </div>

                        <div class="fw-semibold">
                            ₹{{ number_format($product->base_price, 2) }}
                        </div>

                    </div>

                    <div class="col-12">

                        <div class="text-secondary small mb-1">
                            Description
                        </div>

                        <div class="text-secondary">

                            @if($product->description)

                                {!! nl2br(e($product->description)) !!}

                            @else

                                —

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- Variants --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-semibold mb-1">
                            Product Variants
                        </h5>

                        <p class="text-secondary small mb-0">
                            Available sizes, colors and stock.
                        </p>

                    </div>

                    <span class="badge text-bg-light">
                        {{ $product->variants->count() }}
                        Variants
                    </span>

                </div>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>
                                <th class="px-4">Size</th>
                                <th>Color</th>
                                <th>Stock</th>
                                <th>Price Override</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($product->variants as $variant)

                                <tr>

                                    <td class="px-4">
                                        {{ $variant->size ?: '—' }}
                                    </td>

                                    <td>
                                        {{ $variant->color ?: '—' }}
                                    </td>

                                    <td>
                                        {{ $variant->stock_quantity }}
                                    </td>

                                    <td>

                                        @if($variant->price_override !== null)

                                            ₹{{ number_format($variant->price_override, 2) }}

                                        @else

                                            <span class="text-secondary">
                                                Base Price

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="4"
                                        class="text-center py-5 text-secondary"
                                    >

                                        <i class="bi bi-layers fs-2 d-block mb-2"></i>

                                        No variants added yet.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- Product Images --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-semibold mb-1">
                            Product Images
                        </h5>

                        <p class="text-secondary small mb-0">
                            Product images and mockup base images.
                        </p>

                    </div>

                    <span class="badge text-bg-light">
                        {{ $product->images->count() }}
                        Images
                    </span>

                </div>

            </div>

            <div class="card-body p-4">

                @forelse($product->images as $image)

                    <div class="border rounded-3 p-3 mb-3">

                        <div class="row align-items-center g-3">

                            <div class="col-md-2">

                                @php
                                    $hasImage = !empty($image->image_path) && Storage::disk('public')->exists($image->image_path);
                                @endphp

                                @if($hasImage)

                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $image->alt_text }}"
                                        class="img-fluid rounded"
                                        style="height: 90px; width: 90px; object-fit: cover;"
                                    >

                                @else

                                    <div
                                        class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="height: 90px; width: 90px;"
                                    >
                                        <i class="bi bi-image fs-3 text-secondary"></i>
                                    </div>

                                @endif

                            </div>

                            <div class="col-md-7">

                                <div class="fw-semibold mb-1">
                                    {{ $image->alt_text ?: 'Product Image' }}
                                </div>

                                @if($image->is_mockup_base)

                                    <span class="badge text-bg-dark">
                                        Mockup Base
                                    </span>

                                @else

                                    <span class="badge text-bg-light">
                                        Product Image
                                    </span>

                                @endif

                            </div>

                            <div class="col-md-3 text-md-end">

                                @if($image->print_area_coordinates)

                                    <small class="text-secondary">
                                        Print area configured
                                    </small>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5 text-secondary">

                        <i class="bi bi-images fs-2 d-block mb-2"></i>

                        No product images added yet.

                    </div>

                @endforelse

            </div>

        </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">

        {{-- Product Summary --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Product Summary
                </h5>

                <p class="text-secondary small mb-0">
                    Product statistics.
                </p>

            </div>

            <div class="card-body p-4">

                <div class="d-flex justify-content-between py-3 border-bottom">
                    <span class="text-secondary">Variants</span>
                    <strong>{{ $product->variants->count() }}</strong>
                </div>

                <div class="d-flex justify-content-between py-3 border-bottom">
                    <span class="text-secondary">Images</span>
                    <strong>{{ $product->images->count() }}</strong>
                </div>

                <div class="d-flex justify-content-between py-3 border-bottom">
                    <span class="text-secondary">Reviews</span>
                    <strong>{{ $product->reviews->count() }}</strong>
                </div>

                <div class="d-flex justify-content-between py-3">
                    <span class="text-secondary">Status</span>

                    @if($product->status === 'active')

                        <span class="badge text-bg-success">
                            Active
                        </span>

                    @else

                        <span class="badge text-bg-secondary">
                            Inactive
                        </span>

                    @endif

                </div>

            </div>

        </div>

        {{-- SEO --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex align-items-center gap-2">

                    <div class="bg-light rounded p-2">
                        <i class="bi bi-search"></i>
                    </div>

                    <div>

                        <h5 class="fw-semibold mb-1">
                            SEO Information
                        </h5>

                        <p class="text-secondary small mb-0">
                            Search engine metadata.
                        </p>

                    </div>

                </div>

            </div>

            <div class="card-body p-4">

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        SEO Title
                    </div>

                    <div>
                        {{ $product->seo_title ?: '—' }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Meta Description
                    </div>

                    <div>
                        {{ $product->meta_description ?: '—' }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Focus Keyword
                    </div>

                    <div>
                        {{ $product->focus_keyword ?: '—' }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Canonical URL
                    </div>

                    <div class="text-break">
                        {{ $product->canonical_url ?: '—' }}
                    </div>

                </div>

                <div>

                    <div class="text-secondary small mb-1">
                        Indexing
                    </div>

                    @if($product->noindex)

                        <span class="badge text-bg-warning">
                            No Index
                        </span>

                    @else

                        <span class="badge text-bg-success">
                            Index
                        </span>

                    @endif

                </div>

            </div>

        </div>

        {{-- Dates --}}
        <div class="card border-0 shadow-sm">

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

    </div>

</div>

@endsection
