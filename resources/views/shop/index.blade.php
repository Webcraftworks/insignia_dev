@extends('layouts.app')

@section('title')
    {{ isset($category) ? $category->name . ' — ' : '' }}Shop — INSIGNIA
@endsection

@section('meta_description')
    {{ isset($category)
        ? ($category->meta_description ?: 'Browse ' . $category->name . ' custom merchandise.')
        : 'Browse custom merchandise and create products designed your way.'
    }}
@endsection

@section('content')

<section class="insignia-section insignia-section-dark">
    <div class="container">
        <div class="insignia-shop-hero insignia-card mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="small text-uppercase insignia-section-kicker">
                        {{ isset($category) ? 'Collection' : 'Shop' }}
                    </span>
                    <h1 class="display-4 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">
                        {{ $category->name ?? 'All Products' }}
                    </h1>
                    <p class="mb-0 insignia-shop-hero-copy">
                        Discover premium essentials designed for teams, founders, creators, and brands who want every product to feel elevated.
                    </p>
                </div>

                <div class="col-lg-5">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="insignia-shop-metric">
                                <span class="value">2500+</span>
                                <span class="label">Orders</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-shop-metric">
                                <span class="value">4.9/5</span>
                                <span class="label">Rating</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-shop-metric">
                                <span class="value">7 Days</span>
                                <span class="label">Support</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-shop-metric">
                                <span class="value">100%</span>
                                <span class="label">Custom</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <aside class="col-lg-3">
                <div class="insignia-mobile-category-filter d-lg-none mb-4">
                    <div class="small text-uppercase mb-2 insignia-section-kicker">
                        Categories
                    </div>

                    <select
                        class="form-select insignia-shop-category-select"
                        aria-label="Select category"
                        onchange="if(this.value) window.location.href = this.value;"
                    >
                        <option value="{{ route('shop.index') }}" {{ !isset($category) ? 'selected' : '' }}>All Products</option>

                        @foreach($categories as $item)
                            <option
                                value="{{ route('shop.category', $item->slug) }}"
                                {{ isset($category) && $category->id === $item->id ? 'selected' : '' }}
                            >
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="insignia-category-card insignia-card h-100 p-4 d-none d-lg-block">
                    <div class="small text-uppercase mb-3 insignia-section-kicker">
                        Categories
                    </div>

                    <div class="d-flex flex-column gap-2">
                        <a
                            href="{{ route('shop.index') }}"
                            class="insignia-category-link {{ !isset($category) ? 'active' : '' }}"
                        >
                            All Products
                        </a>

                        @foreach($categories as $item)
                            <a
                                href="{{ route('shop.category', $item->slug) }}"
                                class="insignia-category-link {{ isset($category) && $category->id === $item->id ? 'active' : '' }}"
                            >
                                {{ $item->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                @if($products->count())
                    <div class="row g-4">
                        @foreach($products as $product)
                            <div class="col-sm-6 col-xl-4">
                                <div class="insignia-product-card insignia-card h-100 overflow-hidden">
                                    <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                                        <div class="insignia-product-image-wrap">
                                            @php
                                                $image = $product->images->first();
                                                $hasValidImage = $image && $image->image_path && Storage::disk('public')->exists($image->image_path);
                                            @endphp

                                            @if($hasValidImage)
                                                <img
                                                    src="{{ asset('storage/' . $image->image_path) }}"
                                                    alt="{{ $image->alt_text ?: $product->name }}"
                                                    class="img-fluid insignia-product-image"
                                                >
                                            @else
                                                <div class="text-center" style="color: var(--insignia-muted); padding: 1rem;">
                                                    <i class="bi bi-image fs-1"></i>
                                                    <div class="small mt-2">No Image</div>
                                                </div>
                                            @endif
                                        </div>
                                    </a>

                                    <div class="p-4">
                                        @if($product->category)
                                            <div class="small text-uppercase mb-2 insignia-section-kicker">
                                                {{ $product->category->name }}
                                            </div>
                                        @endif

                                        <h3 class="h5 insignia-serif mb-2" style="color: var(--insignia-white);">
                                            {{ $product->name }}
                                        </h3>

                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                            <span class="insignia-price">₹{{ number_format($product->base_price, 2) }}</span>
                                            @php
                                                $averageRating = $product->averageRating();
                                                $ratingLabel = $averageRating > 0 ? number_format($averageRating, 1) : 'New';
                                            @endphp
                                            <span class="insignia-rating"><i class="bi bi-star-fill"></i> {{ $ratingLabel }}</span>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="{{ route('product.show', $product->slug) }}" class="btn-insignia flex-grow-1">
                                                View Product
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-5 insignia-pagination-wrap">
                            {{ $products->links() }}
                        </div>
                    @endif
                @else
                    <div class="insignia-card text-center p-5">
                        <div class="mb-3" style="color: var(--insignia-gold); font-size: 45px;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h3 class="insignia-serif" style="color: var(--insignia-white);">No products found</h3>
                        <p style="color: var(--insignia-muted); margin-bottom: 0;">
                            There are currently no products in this collection.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
