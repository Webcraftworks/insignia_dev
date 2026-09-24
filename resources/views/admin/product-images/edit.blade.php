@extends('admin.layouts.app')

@section('title', 'Edit Product Image')
@section('page-title', 'Edit Product Image')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Edit Product Image</h1>

        <p class="text-secondary mb-0">
            Update image information and mockup settings.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.product-images.show', $productImage) }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-eye me-1"></i>
            View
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
    action="{{ route('admin.product-images.update', $productImage) }}"
    enctype="multipart/form-data"
>
    @csrf
    @method('PUT')

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Image Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Update the product image.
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
                                    @selected(old('product_id', $productImage->product_id) == $product->id)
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

                    {{-- Current Image --}}
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Current Image
                        </label>

                        <div class="border rounded-3 p-3">

                            @php
                                $hasImage = !empty($productImage->image_path) && Storage::disk('public')->exists($productImage->image_path);
                            @endphp

                            @if($hasImage)

                                <img
                                    src="{{ asset('storage/' . $productImage->image_path) }}"
                                    alt="{{ $productImage->alt_text }}"
                                    class="img-fluid rounded"
                                    style="max-height: 250px;"
                                >

                            @else

                                <div class="text-secondary py-5 text-center">
                                    No image available.
                                </div>

                            @endif

                        </div>

                    </div>

                    {{-- Replace Image --}}
                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Replace Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        <div class="form-text">
                            Leave empty to keep the current image.
                            JPG, JPEG, PNG or WEBP. Maximum 5MB.
                        </div>

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div>

                        <label class="form-label fw-semibold">
                            Alt Text
                        </label>

                        <input
                            type="text"
                            name="alt_text"
                            value="{{ old('alt_text', $productImage->alt_text) }}"
                            maxlength="255"
                            class="form-control @error('alt_text') is-invalid @enderror"
                            placeholder="Describe the image"
                        >

                        @error('alt_text')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- Print Area --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Print Area Coordinates
                    </h5>

                    <p class="text-secondary small mb-0">
                        Optional printable area configuration.
                    </p>

                </div>

                <div class="card-body p-4">

                    @php
                        $coordinates = $productImage->print_area_coordinates ?? [];
                    @endphp

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                X Position
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="print_area_coordinates[x]"
                                value="{{ old('print_area_coordinates.x', $coordinates['x'] ?? '') }}"
                                class="form-control @error('print_area_coordinates.x') is-invalid @enderror"
                            >

                            @error('print_area_coordinates.x')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Y Position
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="print_area_coordinates[y]"
                                value="{{ old('print_area_coordinates.y', $coordinates['y'] ?? '') }}"
                                class="form-control @error('print_area_coordinates.y') is-invalid @enderror"
                            >

                            @error('print_area_coordinates.y')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Width
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="print_area_coordinates[width]"
                                value="{{ old('print_area_coordinates.width', $coordinates['width'] ?? '') }}"
                                class="form-control @error('print_area_coordinates.width') is-invalid @enderror"
                            >

                            @error('print_area_coordinates.width')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Height
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="print_area_coordinates[height]"
                                value="{{ old('print_area_coordinates.height', $coordinates['height'] ?? '') }}"
                                class="form-control @error('print_area_coordinates.height') is-invalid @enderror"
                            >

                            @error('print_area_coordinates.height')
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
                        Image Type
                    </h5>

                    <p class="text-secondary small mb-0">
                        Configure image usage.
                    </p>

                </div>

                <div class="card-body p-4">

                    <div class="form-check form-switch">

                        <input
                            type="hidden"
                            name="is_mockup_base"
                            value="0"
                        >

                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="is_mockup_base"
                            name="is_mockup_base"
                            value="1"
                            @checked(old('is_mockup_base', $productImage->is_mockup_base))
                        >

                        <label
                            class="form-check-label fw-semibold"
                            for="is_mockup_base"
                        >
                            Mockup Base Image
                        </label>

                    </div>

                    <p class="text-secondary small mt-2 mb-0">
                        Use this image as the base image for product
                        customization.
                    </p>

                </div>

            </div>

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

                    <div class="mb-4">

                        <div class="text-secondary small">
                            Last Updated
                        </div>

                        <div class="fw-semibold">
                            {{ $productImage->updated_at?->format('d M Y, h:i A') }}
                        </div>

                    </div>

                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-check-lg me-1"></i>
                            Update Image
                        </button>

                        <a
                            href="{{ route('admin.product-images.index') }}"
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
