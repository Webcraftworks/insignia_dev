@extends('admin.layouts.app')

@section('title', 'View Category')
@section('page-title', 'View Category')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">
            {{ $category->name }}
        </h1>

        <p class="text-secondary mb-0">
            Category details and associated products.
        </p>
    </div>

    <div class="d-flex gap-2">

        <a
            href="{{ route('admin.categories.edit', $category) }}"
            class="btn btn-dark"
        >
            <i class="bi bi-pencil me-1"></i>
            Edit Category
        </a>

        <a
            href="{{ route('admin.categories.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>

    </div>

</div>

<div class="row g-4">

    {{-- Category Details --}}
    <div class="col-lg-5">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    Category Information
                </h5>

                <p class="text-secondary small mb-0">
                    Basic category details.
                </p>

            </div>

            <div class="card-body p-4">

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Category Name
                    </div>

                    <div class="fw-semibold fs-5">
                        {{ $category->name }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Slug
                    </div>

                    <div class="font-monospace">
                        {{ $category->slug }}
                    </div>

                </div>

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        Parent Category
                    </div>

                    @if($category->parent)

                        <a
                            href="{{ route('admin.categories.show', $category->parent) }}"
                            class="text-decoration-none fw-semibold"
                        >
                            {{ $category->parent->name }}
                        </a>

                    @else

                        <span class="text-secondary">
                            Main Category
                        </span>

                    @endif

                </div>

                <div class="row g-3">

                    <div class="col-6">

                        <div class="text-secondary small">
                            Products
                        </div>

                        <div class="fw-semibold fs-5">
                            {{ $category->products->count() }}
                        </div>

                    </div>

                    <div class="col-6">

                        <div class="text-secondary small">
                            Sub Categories
                        </div>

                        <div class="fw-semibold fs-5">
                            {{ $category->children->count() }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- SEO --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-semibold mb-1">
                    SEO Information
                </h5>

                <p class="text-secondary small mb-0">
                    Search engine metadata.
                </p>

            </div>

            <div class="card-body p-4">

                <div class="mb-4">

                    <div class="text-secondary small mb-1">
                        SEO Title
                    </div>

                    <div>
                        {{ $category->seo_title ?: 'Not configured' }}
                    </div>

                </div>

                <div>

                    <div class="text-secondary small mb-1">
                        Meta Description
                    </div>

                    <div class="text-secondary">
                        {{ $category->meta_description ?: 'Not configured' }}
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Products --}}
    <div class="col-lg-7">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-semibold mb-1">
                            Products
                        </h5>

                        <p class="text-secondary small mb-0">
                            Products assigned to this category.
                        </p>

                    </div>

                    <span class="badge text-bg-light">
                        {{ $category->products->count() }}
                    </span>

                </div>

            </div>

            <div class="card-body p-0">

                @if($category->products->count())

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">

                                <tr>
                                    <th class="px-4">Product</th>
                                    <th>SKU</th>
                                    <th>Price</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($category->products as $product)

                                    <tr>

                                        <td class="px-4">

                                            <div class="fw-semibold">
                                                {{ $product->name }}
                                            </div>

                                        </td>

                                        <td>

                                            @if(isset($product->sku))

                                                <span class="font-monospace">
                                                    {{ $product->sku }}
                                                </span>

                                            @else

                                                <span class="text-secondary">
                                                    —
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            @if(isset($product->price))

                                                ₹{{ number_format($product->price, 2) }}

                                            @else

                                                <span class="text-secondary">
                                                    —
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="text-center py-5">

                        <i class="bi bi-box-seam fs-2 text-secondary d-block mb-2"></i>

                        <div class="fw-semibold">
                            No products assigned
                        </div>

                        <div class="text-secondary small mt-1">
                            Products assigned to this category will appear here.
                        </div>

                    </div>

                @endif

            </div>

        </div>

        {{-- Sub Categories --}}
        @if($category->children->count())

            <div class="card border-0 shadow-sm mt-4">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="fw-semibold mb-1">
                        Sub Categories
                    </h5>

                    <p class="text-secondary small mb-0">
                        Categories under {{ $category->name }}.
                    </p>

                </div>

                <div class="card-body p-0">

                    <div class="list-group list-group-flush">

                        @foreach($category->children as $child)

                            <a
                                href="{{ route('admin.categories.show', $child) }}"
                                class="list-group-item list-group-item-action px-4 py-3"
                            >

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <div class="fw-semibold">
                                            {{ $child->name }}
                                        </div>

                                        <div class="text-secondary small">
                                            {{ $child->slug }}
                                        </div>

                                    </div>

                                    <i class="bi bi-chevron-right text-secondary"></i>

                                </div>

                            </a>

                        @endforeach

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>

@endsection
