@extends('admin.layouts.app')

@section('title', 'Product Images')
@section('page-title', 'Product Images')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Product Images</h1>
        <p class="text-secondary mb-0">
            Manage product images, mockups and print areas.
        </p>
    </div>

    <a
        href="{{ route('admin.product-images.create') }}"
        class="btn btn-dark"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Add Image
    </a>

</div>

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif

<div class="card border-0 shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th class="px-4">Image</th>
                        <th>Product</th>
                        <th>Alt Text</th>
                        <th>Type</th>
                        <th>Print Area</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($images as $image)

                    <tr>

                        <td class="px-4">

                            @php
                                $hasImage = !empty($image->image_path) && Storage::disk('public')->exists($image->image_path);
                            @endphp

                            @if($hasImage)

                                <img
                                    src="{{ asset('storage/' . $image->image_path) }}"
                                    alt="{{ $image->alt_text }}"
                                    class="rounded border"
                                    style="height: 65px; width: 65px; object-fit: cover;"
                                >

                            @else

                                <div
                                    class="bg-light rounded border d-flex align-items-center justify-content-center"
                                    style="height: 65px; width: 65px;"
                                >
                                    <i class="bi bi-image text-secondary fs-4"></i>
                                </div>

                            @endif

                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $image->product?->name ?? '—' }}
                            </div>

                        </td>

                        <td>

                            <span class="text-secondary">
                                {{ $image->alt_text ?: '—' }}
                            </span>

                        </td>

                        <td>

                            @if($image->is_mockup_base)

                                <span class="badge text-bg-dark">
                                    Mockup Base
                                </span>

                            @else

                                <span class="badge text-bg-light">
                                    Product Image
                                </span>

                            @endif

                        </td>

                        <td>

                            @if(!empty($image->print_area_coordinates))

                                <span class="badge text-bg-success">
                                    Configured
                                </span>

                            @else

                                <span class="text-secondary">
                                    Not Configured
                                </span>

                            @endif

                        </td>

                        <td class="text-end px-4">

                            <div class="btn-group">

                                <a
                                    href="{{ route('admin.product-images.show', $image) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="View"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a
                                    href="{{ route('admin.product-images.edit', $image) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.product-images.destroy', $image) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this image?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center py-5 text-secondary"
                        >

                            <i class="bi bi-images fs-2 d-block mb-2"></i>

                            No product images found.

                            <div class="mt-3">

                                <a
                                    href="{{ route('admin.product-images.create') }}"
                                    class="btn btn-dark btn-sm"
                                >
                                    Add your first image
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($images->hasPages())

        <div class="card-footer bg-white border-0 p-4">
            {{ $images->links() }}
        </div>

    @endif

</div>

@endsection
