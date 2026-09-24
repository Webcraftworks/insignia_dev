@extends('layouts.app')

@section('title')
    {{ $product->seo_title ?: $product->name }} — INSIGNIA
@endsection

@section('meta_description')
    {{ $product->meta_description ?: Str::limit(strip_tags($product->description), 160) }}
@endsection
<style>
    .variant-option {
        min-width: 52px;
        height: 44px;
        padding: 8px 18px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        background: transparent;
        color: var(--insignia-muted);

        border: 1px solid var(--insignia-border);
        border-radius: 2px;

        font-size: 14px;
        font-weight: 500;

        cursor: pointer;

        transition:
            color 0.2s ease,
            border-color 0.2s ease,
            background 0.2s ease;
    }

    .variant-option:hover {
        color: var(--insignia-white);
        border-color: var(--insignia-gold);
    }

    .variant-option.active {
        color: #111;
        background: var(--insignia-gold);
        border-color: var(--insignia-gold);
    }

    .variant-option.disabled {
        opacity: 0.35;
        cursor: not-allowed;
        text-decoration: line-through;
    }

    .insignia-product-gallery-stage {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 580px;
        height: clamp(360px, 56vw, 620px);
        overflow: hidden;
        background: linear-gradient(180deg, #151a22 0%, #10161c 100%);
        border: 1px solid rgba(201, 161, 90, 0.12);
        border-radius: 18px;
        padding: 1rem;
    }

    .insignia-product-gallery-image {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        max-width: 100%;
        max-height: 100%;
    }

    @media (max-width: 767.98px) {
        .insignia-product-gallery-stage {
            min-height: 320px;
            height: 52vw;
            min-height: 340px;
            padding: 0.75rem;
            border-radius: 12px;
        }
    }
</style>
@section('content')

<section class="insignia-section insignia-section-dark">

    <div class="container">

        {{-- Breadcrumb --}}
        <div class="mb-5">

            <a
                href="{{ route('shop.index') }}"
                class="text-decoration-none small"
                style="color: var(--insignia-muted);"
            >
                Shop
            </a>

            <span
                class="mx-2"
                style="color: var(--insignia-border);"
            >
                /
            </span>

            @if($product->category)

                <a
                    href="{{ route('shop.category', $product->category->slug) }}"
                    class="text-decoration-none small"
                    style="color: var(--insignia-muted);"
                >
                    {{ $product->category->name }}
                </a>

                <span
                    class="mx-2"
                    style="color: var(--insignia-border);"
                >
                    /
                </span>

            @endif

            <span
                class="small"
                style="color: var(--insignia-gold);"
            >
                {{ $product->name }}
            </span>

        </div>


        <div class="row g-5">

            {{-- =================================================
                Product Gallery
            ================================================= --}}
            <div class="col-lg-7">

                <div class="row g-3">

                    @if($product->images->count())

                        @php
                            $mainImage = $product->images->first();
                            $hasValidMainImage = $mainImage && $mainImage->image_path && Storage::disk('public')->exists($mainImage->image_path);
                        @endphp

                        @if($hasValidMainImage)
                            <div class="col-12">

                                <div class="insignia-product-gallery-stage">
                                    <img
                                        src="{{ asset('storage/' . $mainImage->image_path) }}"
                                        alt="{{ $mainImage->alt_text ?: $product->name }}"
                                        class="insignia-product-gallery-image"
                                    >
                                </div>

                            </div>
                        @else
                            <div class="col-12">
                                <div class="insignia-product-gallery-stage">
                                    <div class="text-center" style="color: var(--insignia-muted);">
                                        <i class="bi bi-image fs-1"></i>
                                        <div class="mt-2">No Image</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                    @else

                        <div class="col-12">

                            <div class="insignia-product-gallery-stage">
                                <div class="text-center" style="color: var(--insignia-muted);">
                                    <i class="bi bi-image fs-1"></i>
                                    <div class="mt-2">No Image</div>
                                </div>
                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- =================================================
                Product Information
            ================================================= --}}
            <div class="col-lg-5">

                @if($product->category)

                    <div
                        class="small text-uppercase mb-3"
                        style="
                            color: var(--insignia-gold);
                            letter-spacing: 2px;
                        "
                    >
                        {{ $product->category->name }}
                    </div>

                @endif

                <h1
                    class="display-4 insignia-serif mb-3"
                    style="
                        color: var(--insignia-white);
                        line-height: 1.1;
                    "
                >
                    {{ $product->name }}
                </h1>


                {{-- Price --}}
                <div
                    class="fs-4 fw-semibold mb-4"
                    style="color: var(--insignia-white);"
                >
                    ₹{{ number_format($product->base_price, 2) }}
                </div>


                {{-- Description --}}
                @if($product->description)

                    <div
                        class="mb-4"
                        style="
                            color: var(--insignia-muted);
                            line-height: 1.8;
                        "
                    >
                        {!! nl2br(e($product->description)) !!}
                    </div>

                @endif

                @php
                    $reviewCount = $product->reviews->count();
                    $averageRating = $reviewCount ? round($product->reviews->avg('rating'), 1) : 0;
                    $stars = round($averageRating);
                @endphp

                <div class="mb-4 d-flex align-items-center gap-3 flex-wrap">
                    <div class="d-flex align-items-center gap-2" style="color: var(--insignia-gold); font-size: 18px;">
                        @for($i = 1; $i <= 5; $i++)
                            <span>{{ $i <= $stars ? '★' : '☆' }}</span>
                        @endfor
                    </div>

                    <div style="color: var(--insignia-white); font-weight: 600;">
                        {{ $averageRating }} / 5
                    </div>

                    <div style="color: var(--insignia-muted);">
                        {{ $reviewCount }} reviews
                    </div>
                </div>


                <hr
                    style="
                        border-color: var(--insignia-border);
                        opacity: 1;
                    "
                >


                {{-- Variants --}}
                @if($product->variants->count())

                    @php
                        $sizes = $product->variants
                            ->pluck('size')
                            ->filter()
                            ->unique()
                            ->values();

                        $colors = $product->variants
                            ->pluck('color')
                            ->filter()
                            ->unique()
                            ->values();
                    @endphp


                    {{-- SIZE --}}
                    @if($sizes->count())

                        <div class="mb-4">

                            <div class="d-flex align-items-center justify-content-between mb-3">

                                <label
                                    class="mb-0 fw-semibold"
                                    style="color: var(--insignia-white);"
                                >
                                    Size
                                </label>

                                <span
                                    id="selectedSizeLabel"
                                    class="small  fw-semibold"
                                    style="color: var(--insignia-muted);"
                                >
                                    Select size
                                </span>

                            </div>

                            <div class="d-flex flex-wrap gap-2">

                                @foreach($sizes as $size)

                                    <button
                                        type="button"
                                        class="variant-option size-option"
                                        data-size="{{ $size }}"
                                    >
                                        {{ $size }}
                                    </button>

                                @endforeach

                            </div>

                            <div
                                id="sizeError"
                                class="text-danger small mt-2 d-none"
                            >
                                Please select a size.
                            </div>

                        </div>

                    @endif


                    {{-- COLOR --}}
                    @if($colors->count())

                        <div class="mb-4">

                            <div class="d-flex align-items-center justify-content-between mb-3">

                                <label
                                    class="mb-0 fw-semibold"
                                    style="color: var(--insignia-white);"
                                >
                                    Color
                                </label>

                                <span
                                    id="selectedColorLabel"
                                    class="small"
                                    style="color: var(--insignia-muted);"
                                >
                                    Select color
                                </span>

                            </div>

                            <div class="d-flex flex-wrap gap-2">

                                @foreach($colors as $color)

                                    <button
                                        type="button"
                                        class="variant-option color-option"
                                        data-color="{{ $color }}"
                                    >
                                        {{ $color }}
                                    </button>

                                @endforeach

                            </div>

                            <div
                                id="colorError"
                                class="text-danger small mt-2 d-none"
                            >
                                Please select a color.
                            </div>

                        </div>

                    @endif

                @endif


                {{-- Quantity --}}
                <div class="mb-4">

                    <label
                        class="form-label fw-semibold"
                        style="color: var(--insignia-white);"
                    >
                        Quantity
                    </label>

                    <div style="max-width: 140px;">

                        <input
                            type="number"
                            id="quantity"
                            value="1"
                            min="1"
                            class="form-control"
                            style="
                                background-color: var(--insignia-bg-card);
                                color: var(--insignia-white);
                                border-color: var(--insignia-border);
                            "
                        >

                    </div>

                </div>


                {{-- Customize --}}
                <div class="d-grid mb-3">

                    <a
                        href="javascript:void(0)"
                        id="customizeButton"
                        class="btn-insignia"
                    >
                        Customize This
                        <span>→</span>
                    </a>

                </div>


                {{-- Product Trust --}}
                <div class="mt-5">

                    <div
                        class="d-flex gap-3 py-3 border-bottom"
                        style="border-color: var(--insignia-border) !important;"
                    >

                        <i
                            class="bi bi-shield-check"
                            style="color: var(--insignia-gold);"
                        ></i>

                        <div>

                            <div
                                class="fw-semibold"
                                style="color: var(--insignia-white);"
                            >
                                Quality Checked
                            </div>

                            <div
                                class="small"
                                style="color: var(--insignia-muted);"
                            >
                                Every order is verified before production.
                            </div>

                        </div>

                    </div>


                    <div
                        class="d-flex gap-3 py-3"
                    >

                        <i
                            class="bi bi-arrow-repeat"
                            style="color: var(--insignia-gold);"
                        ></i>

                        <div>

                            <div
                                class="fw-semibold"
                                style="color: var(--insignia-white);"
                            >
                                7-day Replacement
                            </div>

                            <div
                                class="small"
                                style="color: var(--insignia-muted);"
                            >
                                Replacement available for eligible issues.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    Premium Product Details
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="row g-4 align-items-stretch">

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 34px; color: var(--insignia-gold);">🧵</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Premium Fabric</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Soft-touch cotton blend designed for comfort, durability, and a polished everyday finish.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 34px; color: var(--insignia-gold);">🎨</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Print Precision</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        High-definition print quality keeps your logo and artwork clean, vibrant, and brand-ready.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 34px; color: var(--insignia-gold);">📦</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Ready to Ship</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Built to look premium in-store, on the street, or at your next event and corporate campaign.
                    </p>
                </div>
            </div>

        </div>

        <div class="insignia-card mt-4 p-4 p-lg-5" style="border-color: rgba(201, 161, 90, 0.35);">
            <div class="row g-4 align-items-center">

                <div class="col-lg-7">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                        Product Details
                    </span>
                    <h3 class="insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">
                        Designed for everyday wear and premium brand presence.
                    </h3>
                    <p class="mb-3" style="color: var(--insignia-muted);">
                        {{ $product->name }} is crafted to offer a clean fit, confident silhouette, and premium finish that works beautifully for personal branding, team uniforms, gifting, and retail merchandise.
                    </p>
                    <ul class="list-unstyled mb-0" style="color: var(--insignia-muted); line-height: 2;">
                        <li>✓ Premium-quality fabric with a soft feel</li>
                        <li>✓ Clean fit that works across casual and branded looks</li>
                        <li>✓ Suitable for gifting, campaigns, teams, and personal use</li>
                    </ul>
                </div>

                <div class="col-lg-5">
                    <div class="insignia-card p-4" style="background: rgba(255,255,255,0.02); border-color: var(--insignia-border);">
                        <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Included</div>
                        <div class="mt-3" style="color: var(--insignia-white); font-weight: 600;">• Product selection</div>
                        <div style="color: var(--insignia-white); font-weight: 600;">• Custom design placement</div>
                        <div style="color: var(--insignia-white); font-weight: 600;">• Quality check before dispatch</div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</section>

{{-- =========================================================
    Reviews
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="row g-5 align-items-start">

            <div class="col-lg-6">
                <div class="mb-4">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                        Leave a Review
                    </span>
                    <h2 class="insignia-serif mt-2 mb-3" style="color: var(--insignia-white);">
                        Share your experience
                    </h2>
                </div>

                @auth('web')
                    <form method="POST" action="{{ route('products.reviews.store', $product) }}" class="insignia-card p-4">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="color: var(--insignia-white);">Your rating</label>
                            <div class="d-flex gap-2 flex-wrap" style="color: var(--insignia-gold); font-size: 1.8rem;">
                                @for($i = 5; $i >= 1; $i--)
                                    <label class="d-inline-flex align-items-center gap-2" style="cursor:pointer;">
                                        <input type="radio" name="rating" value="{{ $i }}" class="form-check-input me-1" required>
                                        <span>{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            @error('rating')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="reviewComment" class="form-label fw-semibold" style="color: var(--insignia-white);">Review</label>
                            <textarea id="reviewComment" name="comment" rows="5" class="form-control" placeholder="Tell us about your purchase and quality experience..." required>{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-insignia">
                            Submit Review
                            <span>→</span>
                        </button>
                    </form>
                @else
                    <div class="insignia-card p-4" style="color: var(--insignia-muted);">
                        Please <a href="{{ route('login') }}" style="color: var(--insignia-gold);">log in</a> to share your review.
                    </div>
                @endauth
            </div>

            <div class="col-lg-6">
                @if($product->reviews->count())
                    <div class="mb-4">
                        <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                            Customer Reviews
                        </span>
                        <h2 class="insignia-serif mt-2" style="color: var(--insignia-white);">
                            What customers say
                        </h2>
                    </div>

                    <div class="row g-4">
                        @foreach($product->reviews as $review)
                            <div class="col-12">
                                <div class="insignia-card p-4 h-100">
                                    <div class="mb-3" style="color: var(--insignia-gold);">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </div>

                                    <p style="color: var(--insignia-muted);">
                                        {{ $review->comment }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="insignia-card p-4" style="color: var(--insignia-muted);">
                        No approved reviews yet. Be the first to share your feedback.
                    </div>
                @endif
            </div>

        </div>

    </div>

</section>

@if($recentProjects->isNotEmpty())
<section class="insignia-section insignia-section-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Recent Projects</span>
            <h2 class="insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">Recent work from our merchandise studio.</h2>
        </div>

        <div class="row g-4">
            @foreach($recentProjects as $project)
                @php
                    $projectMediaCollection = \Illuminate\Support\Facades\Schema::hasTable('recent_project_media') ? $project->media : collect();
                    $projectMedia = $projectMediaCollection->first();
                    $projectImage = $projectMedia && $projectMedia->file_type === 'image'
                        ? asset('storage/' . $projectMedia->file_path)
                        : ($project->featured_image ? asset('storage/' . $project->featured_image) : null);
                @endphp

                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('recent-projects.show', $project->slug) }}" class="text-decoration-none">
                        <div class="insignia-card h-100 overflow-hidden">
                            <div style="height: 200px; background: rgba(255,255,255,0.02);">
                                @if($projectImage)
                                    <img src="{{ $projectImage }}" alt="{{ $project->title }}" style="width:100%; height:100%; object-fit:cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--insignia-muted);">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-3">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1px;">{{ $project->category ?? 'Project' }}</div>
                                <h5 class="insignia-serif mt-2 mb-0" style="color: var(--insignia-white);">{{ $project->title }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@php
    $variantData = $product->variants->map(function ($variant) {
        return [
            'id' => $variant->id,
            'size' => $variant->size,
            'color' => $variant->color,
            'stock_quantity' => $variant->stock_quantity,
            'price_override' => $variant->price_override,
        ];
    })->values();
@endphp
<script>
    const productVariants = @json($variantData);

    let selectedSize = null;
    let selectedColor = null;


    // =========================
    // SIZE
    // =========================

    document.querySelectorAll('.size-option').forEach(function (button) {

        button.addEventListener('click', function () {

            if (button.classList.contains('disabled')) {
                return;
            }

            selectedSize = button.dataset.size;

            document
                .querySelectorAll('.size-option')
                .forEach(function (item) {
                    item.classList.remove('active');
                });

            button.classList.add('active');

            const sizeLabel =
                document.getElementById('selectedSizeLabel');

            if (sizeLabel) {
                sizeLabel.textContent = selectedSize;
            }

            const sizeError =
                document.getElementById('sizeError');

            if (sizeError) {
                sizeError.classList.add('d-none');
            }

            updateVariantAvailability();
        });

    });


    // =========================
    // COLOR
    // =========================

    document.querySelectorAll('.color-option').forEach(function (button) {

        button.addEventListener('click', function () {

            if (button.classList.contains('disabled')) {
                return;
            }

            selectedColor = button.dataset.color;

            document
                .querySelectorAll('.color-option')
                .forEach(function (item) {
                    item.classList.remove('active');
                });

            button.classList.add('active');

            const colorLabel =
                document.getElementById('selectedColorLabel');

            if (colorLabel) {
                colorLabel.textContent = selectedColor;
            }

            const colorError =
                document.getElementById('colorError');

            if (colorError) {
                colorError.classList.add('d-none');
            }

            updateVariantAvailability();
        });

    });


    // =========================
    // GET SELECTED VARIANT
    // =========================

    function getSelectedVariant() {

        return productVariants.find(function (variant) {

            return (
                variant.size === selectedSize &&
                variant.color === selectedColor
            );

        }) || null;

    }


    // =========================
    // VARIANT AVAILABILITY
    // =========================

    function updateVariantAvailability() {

        // Colors

        document
            .querySelectorAll('.color-option')
            .forEach(function (button) {

                const color = button.dataset.color;

                if (!selectedSize) {

                    button.classList.remove('disabled');

                    return;
                }

                const exists = productVariants.some(
                    function (variant) {

                        return (
                            variant.size === selectedSize &&
                            variant.color === color &&
                            variant.stock_quantity > 0
                        );

                    }
                );

                button.classList.toggle(
                    'disabled',
                    !exists
                );

            });


        // Sizes

        document
            .querySelectorAll('.size-option')
            .forEach(function (button) {

                const size = button.dataset.size;

                if (!selectedColor) {

                    button.classList.remove('disabled');

                    return;
                }

                const exists = productVariants.some(
                    function (variant) {

                        return (
                            variant.color === selectedColor &&
                            variant.size === size &&
                            variant.stock_quantity > 0
                        );

                    }
                );

                button.classList.toggle(
                    'disabled',
                    !exists
                );

            });

    }


    // =========================
    // CUSTOMIZE
    // =========================

    const customizeButton =
        document.getElementById('customizeButton');


    if (customizeButton) {

        customizeButton.addEventListener(
            'click',
            function (e) {

                e.preventDefault();


                let valid = true;


                // Size

                if (!selectedSize) {

                    const sizeError =
                        document.getElementById('sizeError');

                    if (sizeError) {
                        sizeError.classList.remove('d-none');
                    }

                    valid = false;

                }


                // Color

                if (!selectedColor) {

                    const colorError =
                        document.getElementById('colorError');

                    if (colorError) {
                        colorError.classList.remove('d-none');
                    }

                    valid = false;

                }


                if (!valid) {
                    return;
                }


                const variant =
                    getSelectedVariant();


                if (!variant) {

                    alert(
                        'This size and color combination is not available.'
                    );

                    return;
                }


                if (variant.stock_quantity <= 0) {

                    alert(
                        'This variant is currently out of stock.'
                    );

                    return;
                }


                const url =
                    "{{ route('design.create', $product->id) }}" +
                    "?variant=" +
                    encodeURIComponent(variant.id);


                window.location.href = url;

            }
        );

    }
</script>
@endsection
