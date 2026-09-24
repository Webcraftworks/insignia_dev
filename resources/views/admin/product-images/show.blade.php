@extends('admin.layouts.app')

@section('title', 'View Product Image')
@section('page-title', 'View Product Image')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">
            Product Image
        </h1>

        <p class="text-secondary mb-0">
            Image details, mockup settings and print area.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.product-images.edit', $productImage) }}"
            class="btn btn-dark"
        >
            <i class="bi bi-pencil me-1"></i>
            Edit Image
        </a>

        <a
            href="{{ route('admin.product-images.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

</div>

<div class="row g-4">

    {{-- Image Preview --}}
    <div class="col-lg-7">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Image Preview
                </h5>

                <p class="text-secondary small mb-0">
                    Uploaded product image.
                </p>

            </div>

            <div class="card-body p-4">

                @php
                    $hasImage = !empty($productImage->image_path) && Storage::disk('public')->exists($productImage->image_path);
                @endphp

                @if($hasImage)

                    <div class="text-center bg-light rounded-3 p-4">

                        <img
                            src="{{ asset('storage/' . $productImage->image_path) }}"
                            alt="{{ $productImage->alt_text }}"
                            class="img-fluid rounded"
                            style="max-height: 550px;"
                        >

                    </div>

                @else

                    <div class="text-center py-5 text-secondary">

                        <i class="bi bi-image fs-1 d-block mb-3"></i>

                        No image available.

                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- Details --}}
    <div class="col-lg-5">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Image Information
                </h5>

            </div>

            <div class="card-body p-4">

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Product
                    </div>

                    <div class="fw-semibold">
                        {{ $productImage->product?->name ?? '—' }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Alt Text
                    </div>

                    <div>
                        {{ $productImage->alt_text ?: '—' }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Image Type
                    </div>

                    @if($productImage->is_mockup_base)

                        <span class="badge text-bg-dark">
                            Mockup Base
                        </span>

                    @else

                        <span class="badge text-bg-light">
                            Product Image
                        </span>

                    @endif

                </div>

                <div>

                    <div class="text-secondary small mb-1">
                        Image Path
                    </div>

                    <div class="text-break font-monospace small">
                        {{ $productImage->image_path ?: '—' }}
                    </div>

                </div>

            </div>

        </div>

        {{-- Print Area --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Print Area
                </h5>

                <p class="text-secondary small mb-0">
                    Configured printable area.
                </p>

            </div>

            <div class="card-body p-4">

                @php
                    $coordinates = $productImage->print_area_coordinates ?? [];
                @endphp

                @if(!empty($coordinates))

                    <div class="row g-3">

                        <div class="col-6">

                            <div class="text-secondary small">
                                X Position
                            </div>

                            <div class="fw-semibold">
                                {{ $coordinates['x'] ?? '—' }}
                            </div>

                        </div>

                        <div class="col-6">

                            <div class="text-secondary small">
                                Y Position
                            </div>

                            <div class="fw-semibold">
                                {{ $coordinates['y'] ?? '—' }}
                            </div>

                        </div>

                        <div class="col-6">

                            <div class="text-secondary small">
                                Width
                            </div>

                            <div class="fw-semibold">
                                {{ $coordinates['width'] ?? '—' }}
                            </div>

                        </div>

                        <div class="col-6">

                            <div class="text-secondary small">
                                Height
                            </div>

                            <div class="fw-semibold">
                                {{ $coordinates['height'] ?? '—' }}
                            </div>

                        </div>

                    </div>

                @else

                    <div class="text-secondary">
                        Print area is not configured.
                    </div>

                @endif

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
                        {{ $productImage->created_at?->format('d M Y, h:i A') }}
                    </div>

                </div>

                <div>

                    <div class="text-secondary small">
                        Last Updated
                    </div>

                    <div class="fw-semibold">
                        {{ $productImage->updated_at?->format('d M Y, h:i A') }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
