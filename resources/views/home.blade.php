@extends('layouts.app')

@section('title', 'INSIGNIA — Custom Merchandise')

@section('meta_description')
Create custom merchandise with your own designs. Upload your logo, customize products and preview before ordering.
@endsection

@section('content')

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
                        class="small text-uppercase"
                        style="
                            color: var(--insignia-gold);
                            letter-spacing: 3px;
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
                    Every product,
                    <br>

                    <em style="color: var(--insignia-gold);">
                        properly
                    </em>
                    yours.
                </h1>

                <p
                    class="lead mb-4"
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
