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

        {{-- Page Heading --}}
        <div class="mb-5">

            <span
                class="small text-uppercase"
                style="
                    color: var(--insignia-gold);
                    letter-spacing: 3px;
                "
            >
                {{ isset($category) ? 'Collection' : 'Shop' }}
            </span>

            <h1
                class="display-4 insignia-serif mt-3 mb-3"
                style="color: var(--insignia-white);"
            >
                {{ $category->name ?? 'All Products' }}
            </h1>

            <p
                class="mb-0"
                style="
                    color: var(--insignia-muted);
                    max-width: 650px;
                "
            >
                Discover products ready to be customized
                with your own design.
            </p>

        </div>


        <div class="row g-5">

            {{-- Categories --}}
            <div class="col-lg-2">

                <div class="small text-uppercase mb-3"
                    style="
                        color: var(--insignia-gold);
                        letter-spacing: 2px;
                    "
                >
                    Categories
                </div>

                <div class="d-flex flex-column gap-2">

                    <a
                        href="{{ route('shop.index') }}"
                        class="text-decoration-none py-2"
                        style="
                            color: {{ !isset($category)
                                ? 'var(--insignia-white)'
                                : 'var(--insignia-muted)' }};
                        "
                    >
                        All Products
                    </a>

                    @foreach($categories as $item)

                        <a
                            href="{{ route('shop.category', $item->slug) }}"
                            class="text-decoration-none py-2"
                            style="
                                color: {{ isset($category) && $category->id === $item->id
                                    ? 'var(--insignia-gold)'
                                    : 'var(--insignia-muted)' }};
                            "
                        >
                            {{ $item->name }}
                        </a>

                    @endforeach

                </div>

            </div>


            {{-- Products --}}
            <div class="col-lg-10">

                @if($products->count())

                    <div class="row g-4">

                        @foreach($products as $product)

                            <div class="col-sm-6 col-xl-4">

                                <div class="insignia-card h-100 overflow-hidden">

                                    {{-- Product Image --}}
                                    <a
                                        href="{{ route('product.show', $product->slug) }}"
                                        class="text-decoration-none"
                                    >

                                        <div
                                            class="d-flex align-items-center justify-content-center"
                                            style="
                                                height: 340px;
                                                background: #151a22;
                                            "
                                        >

                                            @php
                                                $image = $product->images->first();
                                            @endphp

                                            @if($image)

                                                <img
                                                    src="{{ asset('storage/' . $image->image_path) }}"
                                                    alt="{{ $image->alt_text ?: $product->name }}"
                                                    class="img-fluid"
                                                    style="
                                                        max-height: 300px;
                                                        width: 100%;
                                                        object-fit: contain;
                                                    "
                                                >

                                            @else

                                                <div
                                                    class="text-center"
                                                    style="color: var(--insignia-muted);"
                                                >
                                                    <i class="bi bi-image fs-1"></i>

                                                    <div class="small mt-2">
                                                        Product Image
                                                    </div>
                                                </div>

                                            @endif

                                        </div>

                                    </a>


                                    {{-- Product Information --}}
                                    <div class="p-4">

                                        @if($product->category)

                                            <div
                                                class="small text-uppercase mb-2"
                                                style="
                                                    color: var(--insignia-gold);
                                                    letter-spacing: 1.5px;
                                                "
                                            >
                                                {{ $product->category->name }}
                                            </div>

                                        @endif

                                        <h3
                                            class="h5 insignia-serif mb-2"
                                            style="color: var(--insignia-white);"
                                        >
                                            {{ $product->name }}
                                        </h3>

                                        <div class="d-flex justify-content-between align-items-center">

                                            <span
                                                class="fw-semibold"
                                                style="color: var(--insignia-white);"
                                            >
                                                ₹{{ number_format($product->base_price, 2) }}
                                            </span>

                                            <a
                                                href="{{ route('product.show', $product->slug) }}"
                                                class="small text-decoration-none"
                                                style="
                                                    color: var(--insignia-gold);
                                                "
                                            >
                                                View Product →
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- Pagination --}}
                    @if($products->hasPages())

                        <div class="mt-5">

                            {{ $products->links() }}

                        </div>

                    @endif

                @else

                    <div
                        class="insignia-card text-center p-5"
                    >

                        <div
                            class="mb-3"
                            style="
                                color: var(--insignia-gold);
                                font-size: 45px;
                            "
                        >
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h3
                            class="insignia-serif"
                            style="color: var(--insignia-white);"
                        >
                            No products found
                        </h3>

                        <p
                            style="color: var(--insignia-muted);"
                        >
                            There are currently no products
                            available in this collection.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection
