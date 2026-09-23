@extends('layouts.app')

@section('title', 'INSIGNIA — Custom Merchandise')

@section('meta_description')
Create custom merchandise with your own designs. Upload your logo, customize products and preview before ordering.
@endsection

@section('content')

@php
    $testimonialSlides = $testimonials instanceof \Illuminate\Support\Collection && $testimonials->count()
        ? array_merge($testimonials->all(), $testimonials->all())
        : [];
@endphp

<style>
    .insignia-testimonials-slider {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
        border: 1px solid rgba(201, 161, 90, 0.18);
        padding: 1rem;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.04), 0 18px 40px rgba(0,0,0,0.18);
        transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .insignia-testimonials-slider:hover {
        border-color: rgba(201, 161, 90, 0.32);
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.06), 0 24px 48px rgba(201, 161, 90, 0.08);
    }

    .insignia-testimonial-track {
        display: flex;
        align-items: stretch;
        gap: 1.25rem;
        width: max-content;
        min-width: max-content;
        animation: insignia-marquee-slider 34s linear infinite;
    }

    .insignia-testimonials-slider:hover .insignia-testimonial-track {
        animation-play-state: paused;
    }

    .insignia-testimonial-item {
        display: flex;
        align-items: stretch;
        width: 320px;
        min-width: 320px;
    }

    .insignia-testimonial-card {
        background: radial-gradient(circle at top, rgba(201,161,90,0.18), rgba(255,255,255,0.02) 30%, rgba(12,15,19,0.9) 100%);
        border: 1px solid rgba(201, 161, 90, 0.2);
        border-radius: 22px;
        width: 100%;
        min-height: 260px;
        padding: 1.4rem 1.3rem;
        box-shadow: inset 0 1px 0 rgba(255,255,255,0.04);
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .insignia-testimonial-card:hover {
        transform: translateY(-6px);
        border-color: rgba(201, 161, 90, 0.42);
        box-shadow: 0 18px 34px rgba(201, 161, 90, 0.08);
    }

    .insignia-testimonial-quote {
        color: var(--insignia-muted);
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
        min-height: 110px;
    }

    .insignia-testimonial-name {
        color: var(--insignia-white);
        font-size: 1.08rem;
        font-weight: 700;
        margin-top: 1.2rem;
    }

    .insignia-testimonial-role {
        color: var(--insignia-muted);
        font-size: 13px;
    }

    .insignia-testimonial-stars {
        font-size: 1.05rem;
        letter-spacing: 0.12rem;
        margin-bottom: 1rem;
    }

    @keyframes insignia-marquee-slider {
        0% {
            transform: translateX(0);
        }
        100% {
            transform: translateX(-50%);
        }
    }
</style
</style>

{{-- =========================================================
    HERO
========================================================= --}}

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="row align-items-center g-5">

            {{-- Hero Content --}}
            <div class="col-lg-7">

                <div class="mb-4">

                    <span
                        class="small text-uppercase insignia-word"
                        style="
                            color: var(--insignia-gold);
                            letter-spacing: 3px;
                            --delay: 0.08s;
                        "
                    >
                        Custom-Printed, Verified Before Production
                    </span>

                </div>

                <h1
                    class="display-1 fw-bold insignia-serif mb-4"
                    style="
                        color: var(--insignia-white);
                        line-height: 1.05;
                    "
                >
                    <span class="insignia-word" style="--delay: 0.02s;">Every</span>
                    <span class="insignia-word" style="--delay: 0.10s;">product,</span>
                    <br>

                    <em class="insignia-highlight-word insignia-word" style="--delay: 0.18s;">
                        properly
                    </em>
                    <span class="insignia-word" style="--delay: 0.26s;">yours.</span>
                </h1>

                <p
                    class="lead mb-4 insignia-hero-subtitle"
                    style="
                        color: var(--insignia-muted);
                        max-width: 620px;
                        line-height: 1.8;
                    "
                >
                    Upload your own logo, or build one with our
                    design tool. Place it exactly where you want —
                    and see the real preview before a single rupee
                    is charged.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">

                    <a
                        href="{{ url('/shop') }}"
                        class="btn-insignia"
                    >
                        Start Designing
                        <span>→</span>
                    </a>

                    <a
                        href="{{ url('/for-business') }}"
                        class="btn-insignia-outline"
                    >
                        Get a Business Quote
                    </a>

                </div>

                {{-- Trust Points --}}
                <div class="d-flex flex-wrap gap-4">

                    <div>

                        <strong
                            style="color: var(--insignia-white);"
                        >
                            Secure
                        </strong>

                        <span
                            class="small ms-1"
                            style="color: var(--insignia-muted);"
                        >
                            checkout
                        </span>

                    </div>

                    <div>

                        <strong
                            style="color: var(--insignia-white);"
                        >
                            GST
                        </strong>

                        <span
                            class="small ms-1"
                            style="color: var(--insignia-muted);"
                        >
                            registered
                        </span>

                    </div>

                    <div>

                        <strong
                            style="color: var(--insignia-white);"
                        >
                            7-day
                        </strong>

                        <span
                            class="small ms-1"
                            style="color: var(--insignia-muted);"
                        >
                            replacement
                        </span>

                    </div>

                </div>

            </div>


            {{-- Hero Visual --}}
            <div class="col-lg-5">

                <div
                    class="position-relative d-flex justify-content-center align-items-center"
                    style="min-height: 500px;"
                >

                    {{-- Outer Ring --}}
                    <div
                        class="position-absolute rounded-circle"
                        style="
                            width: 340px;
                            height: 340px;
                            border: 1px solid var(--insignia-gold);
                            opacity: .8;
                        "
                    ></div>

                    {{-- Middle Ring --}}
                    <div
                        class="position-absolute rounded-circle"
                        style="
                            width: 290px;
                            height: 290px;
                            border: 1px solid #594a30;
                        "
                    ></div>

                    {{-- Inner Circle --}}
                    <div
                        class="position-absolute rounded-circle d-flex align-items-center justify-content-center"
                        style="
                            width: 170px;
                            height: 170px;
                            background: #1b212b;
                            border: 1px solid #594a30;
                        "
                    >

                        <div class="text-center">

                            <div
                                class="insignia-serif"
                                style="
                                    color: var(--insignia-gold);
                                    font-size: 58px;
                                    line-height: 1;
                                "
                            >
                                I
                            </div>

                            <div
                                class="small text-uppercase"
                                style="
                                    color: var(--insignia-muted);
                                    letter-spacing: 3px;
                                    font-size: 9px;
                                "
                            >
                                Est. Mark
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    INTRO
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8 text-center">

                <span
                    class="small text-uppercase"
                    style="
                        color: var(--insignia-gold);
                        letter-spacing: 3px;
                    "
                >
                    Designed Around You
                </span>

                <h2
                    class="display-5 insignia-serif mt-3 mb-4"
                    style="color: var(--insignia-white);"
                >
                    From idea to finished product.
                </h2>

                <p
                    class="mb-0"
                    style="
                        color: var(--insignia-muted);
                        font-size: 17px;
                    "
                >
                    Choose a product, add your design and preview
                    exactly how it will look before placing your order.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    HOW IT WORKS
========================================================= --}}

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="insignia-card h-100 p-4">

                    <div
                        class="mb-4 insignia-serif"
                        style="
                            color: var(--insignia-gold);
                            font-size: 42px;
                        "
                    >
                        01
                    </div>

                    <h4
                        class="insignia-serif"
                        style="color: var(--insignia-white);"
                    >
                        Choose your product
                    </h4>

                    <p
                        class="mb-0"
                        style="color: var(--insignia-muted);"
                    >
                        Browse our collection and select the
                        product you want to customize.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="insignia-card h-100 p-4">

                    <div
                        class="mb-4 insignia-serif"
                        style="
                            color: var(--insignia-gold);
                            font-size: 42px;
                        "
                    >
                        02
                    </div>

                    <h4
                        class="insignia-serif"
                        style="color: var(--insignia-white);"
                    >
                        Make it yours
                    </h4>

                    <p
                        class="mb-0"
                        style="color: var(--insignia-muted);"
                    >
                        Upload your artwork and position it exactly
                        where you want it on the product.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="insignia-card h-100 p-4">

                    <div
                        class="mb-4 insignia-serif"
                        style="
                            color: var(--insignia-gold);
                            font-size: 42px;
                        "
                    >
                        03
                    </div>

                    <h4
                        class="insignia-serif"
                        style="color: var(--insignia-white);"
                    >
                        Preview & order
                    </h4>

                    <p
                        class="mb-0"
                        style="color: var(--insignia-muted);"
                    >
                        Review your final design before completing
                        your purchase.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    FEATURED COLLECTIONS
========================================================= --}}

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                Popular Categories
            </span>
            <h2 class="insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">
                Made for everyday use and branded impact.
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-xl-3">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 36px; color: var(--insignia-gold);">👕</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Apparel</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Premium branded tees, hoodies, and uniforms built for everyday wear.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 36px; color: var(--insignia-gold);">🧳</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Corporate Kits</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Presentation-ready gifting and team kits for offices and events.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 36px; color: var(--insignia-gold);">📝</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Office Essentials</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Notebooks, planners, and branded accessories that feel premium.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 36px; color: var(--insignia-gold);">🎁</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Gift Sets</h4>
                    <p class="mb-0" style="color: var(--insignia-muted);">
                        Personalized gift boxes designed for clients, teams, and celebrations.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    IMPACT STATS
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="row g-4 align-items-stretch">

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="insignia-serif" style="font-size: 2.4rem; color: var(--insignia-gold);">1200+</div>
                    <div class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-muted);">Orders Delivered</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="insignia-serif" style="font-size: 2.4rem; color: var(--insignia-gold);">48h</div>
                    <div class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-muted);">Avg. Turnaround</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="insignia-serif" style="font-size: 2.4rem; color: var(--insignia-gold);">94%</div>
                    <div class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-muted);">Repeat Clients</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="insignia-serif" style="font-size: 2.4rem; color: var(--insignia-gold);">24/7</div>
                    <div class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-muted);">Support Access</div>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    FEATURED WORK
========================================================= --}}

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-5">
            <div>
                <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Our Work</span>
                <h2 class="insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">Projects designed to leave a lasting impression.</h2>
            </div>

            <a href="{{ url('/shop') }}" class="btn-insignia-outline">View Collection</a>
        </div>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 42px; color: var(--insignia-gold);">🏢</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Corporate Branding</h4>
                    <p class="mb-3" style="color: var(--insignia-muted);">
                        Premium stationery, gift boxes, and team kits for ambitious businesses preparing for launch.
                    </p>
                    <span class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-gold);">Brand Systems</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 42px; color: var(--insignia-gold);">🎉</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Event Merch</h4>
                    <p class="mb-3" style="color: var(--insignia-muted);">
                        Event-ready apparel, badges, and merchandise built for conferences, launches, and memorable experiences.
                    </p>
                    <span class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-gold);">Event Production</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <div class="mb-3" style="font-size: 42px; color: var(--insignia-gold);">🎁</div>
                    <h4 class="insignia-serif" style="color: var(--insignia-white);">Luxury Gifting</h4>
                    <p class="mb-3" style="color: var(--insignia-muted);">
                        Personalized gifting experiences for teams, clients, and leaders who expect premium finishing touches.
                    </p>
                    <span class="small text-uppercase" style="letter-spacing: 2px; color: var(--insignia-gold);">Client Experience</span>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    WHY CHOOSE US
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="text-center mb-5">
            <span class="small text-uppercase insignia-word" style="color: var(--insignia-gold); letter-spacing: 3px; --delay: 0.1s;">
                Why INSIGNIA
            </span>
            <h2 class="insignia-serif mt-3 mb-3 insignia-word" style="color: var(--insignia-white); --delay: 0.15s;">
                Built for quality, clarity, and brand confidence.
            </h2>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="mb-3" style="font-size: 32px; color: var(--insignia-gold);">✓</div>
                    <h5 class="insignia-serif" style="color: var(--insignia-white);">Design Preview</h5>
                    <p class="mb-0" style="color: var(--insignia-muted);">See your print placement before production begins.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="mb-3" style="font-size: 32px; color: var(--insignia-gold);">⚡</div>
                    <h5 class="insignia-serif" style="color: var(--insignia-white);">Fast Turnaround</h5>
                    <p class="mb-0" style="color: var(--insignia-muted);">Quick support and production planning for your timeline.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="mb-3" style="font-size: 32px; color: var(--insignia-gold);">🔒</div>
                    <h5 class="insignia-serif" style="color: var(--insignia-white);">Secure Checkout</h5>
                    <p class="mb-0" style="color: var(--insignia-muted);">Trusted payments and straightforward order handling.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="insignia-card h-100 p-4 text-center">
                    <div class="mb-3" style="font-size: 32px; color: var(--insignia-gold);">💬</div>
                    <h5 class="insignia-serif" style="color: var(--insignia-white);">Expert Support</h5>
                    <p class="mb-0" style="color: var(--insignia-muted);">Real help before, during, and after your order.</p>
                </div>
            </div>

        </div>

    </div>

</section>

{{-- =========================================================
    TESTIMONIALS
========================================================= --}}

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="text-center mb-5">
            <span class="small text-uppercase insignia-word" style="color: var(--insignia-gold); letter-spacing: 3px; --delay: 0.1s;">
                Client Feedback
            </span>
            <h2 class="insignia-serif mt-3 mb-3 insignia-word" style="color: var(--insignia-white); --delay: 0.15s;">
                Trusted by growing brands and creative teams.
            </h2>
        </div>

        @if($testimonials->isNotEmpty())
            <div class="insignia-testimonials-slider">
                <div class="insignia-testimonial-track">
                    @foreach($testimonialSlides as $testimonial)
                        <div class="insignia-testimonial-item">
                            <div class="insignia-testimonial-card">
                                <div class="insignia-testimonial-stars" style="color: var(--insignia-gold);">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>

                                <p class="insignia-testimonial-quote">
                                    “{{ $testimonial->comment }}”
                                </p>

                                <div class="insignia-testimonial-name">
                                    {{ $testimonial->company_name ?? ($testimonial->user?->name ?? 'Verified Customer') }}
                                </div>

                                <div class="insignia-testimonial-role">
                                    {{ $testimonial->product?->name ?? 'Bulk Order Client' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center" style="color: var(--insignia-muted);">
                Reviews will appear here once customers start submitting feedback.
            </div>
        @endif

    </div>

</section>

{{-- =========================================================
    RECENT PROJECTS
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-5">
            <div>
                <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Recent Projects</span>
                <h2 class="insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">Brand stories and merchandise moments worth remembering.</h2>
            </div>

            <a href="{{ route('recent-projects.index') }}" class="btn-insignia-outline">View All Projects</a>
        </div>

        @if($recentProjects->isNotEmpty())
            <div class="row g-4">
                @foreach($recentProjects->take(6) as $project)
                    @php
                        $projectMediaCollection = \Illuminate\Support\Facades\Schema::hasTable('recent_project_media') ? $project->media : collect();
                        $featuredMedia = $projectMediaCollection->first();
                        $featuredImage = $featuredMedia && $featuredMedia->file_type === 'image'
                            ? asset('storage/' . $featuredMedia->file_path)
                            : ($project->featured_image ? asset('storage/' . $project->featured_image) : null);
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <a href="{{ route('recent-projects.show', $project->slug) }}" class="text-decoration-none">
                            <div class="insignia-card h-100 overflow-hidden" style="border-color: rgba(201, 161, 90, 0.18);">
                                <div style="height: 240px; background: rgba(255,255,255,0.02);">
                                    @if($featuredImage)
                                        <img src="{{ $featuredImage }}" alt="{{ $project->title }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100" style="color: var(--insignia-muted);">
                                            <i class="bi bi-image fs-1"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="small text-uppercase mb-2" style="color: var(--insignia-gold); letter-spacing: 2px;">{{ $project->category ?? 'Featured Project' }}</div>
                                    <h4 class="insignia-serif mb-2" style="color: var(--insignia-white);">{{ $project->title }}</h4>
                                    <p class="mb-0" style="color: var(--insignia-muted); line-height: 1.7;">{{ $project->short_description ?: Str::limit(strip_tags($project->description ?? ''), 120) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center" style="color: var(--insignia-muted);">
                Recent project showcases will appear here once campaigns are published.
            </div>
        @endif

    </div>

</section>

{{-- =========================================================
    CTA
========================================================= --}}

<section class="insignia-section insignia-section-soft">

    <div class="container">

        <div
            class="insignia-card p-5"
            style="border-color: #594a30;"
        >

            <div class="row align-items-center g-4">

                <div class="col-lg-8">

                    <span
                        class="small text-uppercase"
                        style="
                            color: var(--insignia-gold);
                            letter-spacing: 3px;
                        "
                    >
                        For Businesses
                    </span>

                    <h2
                        class="insignia-serif mt-2 mb-3"
                        style="color: var(--insignia-white);"
                    >
                        Need custom merchandise at scale?
                    </h2>

                    <p
                        class="mb-0"
                        style="color: var(--insignia-muted);"
                    >
                        Get a custom quote for bulk orders,
                        corporate merchandise and branded products.
                    </p>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <a
                        href="{{ url('/for-business') }}"
                        class="btn-insignia"
                    >
                        Get a Business Quote
                        <span>→</span>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
