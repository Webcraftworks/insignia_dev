@extends('admin.layouts.app')

@section('title', 'Add Product Image')
@section('page-title', 'Add Product Image')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Add Product Image</h1>
        <p class="text-secondary mb-0">
            Upload a product image or mockup base image.
        </p>
    </div>

    <a
        href="{{ route('admin.product-images.index') }}"
        class="btn btn-outline-secondary"
    >
        <i class="bi bi-arrow-left me-1"></i>
        Back to Images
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
    action="{{ route('admin.product-images.store') }}"
    enctype="multipart/form-data"
>
    @csrf

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-semibold mb-1">
                        Image Information
                    </h5>

                    <p class="text-secondary small mb-0">
                        Select the product and upload its image.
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
                            <option value="">Select Product</option>

                            @foreach($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    @selected(old('product_id') == $product->id)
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

                    <div class="mb-4">

                        <label class="form-label fw-semibold">
                            Image <span class="text-danger">*</span>
                        </label>

                        <input
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        <div class="form-text">
                            JPG, JPEG, PNG or WEBP. Maximum size: 5MB.
                        </div>

                        @error('image')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="mb-0">

                        <label class="form-label fw-semibold">
                            Alt Text
                        </label>

                        <input
                            type="text"
                            name="alt_text"
                            value="{{ old('alt_text') }}"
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
                        Optional printable area for the mockup.
                    </p>

                </div>

                <div class="card-body p-4">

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
                                value="{{ old('print_area_coordinates.x') }}"
                                class="form-control @error('print_area_coordinates.x') is-invalid @enderror"
                                placeholder="0"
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
                                value="{{ old('print_area_coordinates.y') }}"
                                class="form-control @error('print_area_coordinates.y') is-invalid @enderror"
                                placeholder="0"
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
                                value="{{ old('print_area_coordinates.width') }}"
                                class="form-control @error('print_area_coordinates.width') is-invalid @enderror"
                                placeholder="0"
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
                                value="{{ old('print_area_coordinates.height') }}"
                                class="form-control @error('print_area_coordinates.height') is-invalid @enderror"
                                placeholder="0"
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
                        Configure how this image will be used.
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="form-check form-switch mb-3">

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
                            @checked(old('is_mockup_base'))
                        >

                        <label
                            class="form-check-label fw-semibold"
                            for="is_mockup_base"
                        >
                            Mockup Base Image
                        </label>

                    </div>

                    <p class="text-secondary small mb-0">
                        Enable this when the uploaded image will be used
                        as the base image for product customization.
                    </p>

                </div>

            </div>

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="d-grid gap-2">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <i class="bi bi-upload me-1"></i>
                            Upload Image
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
