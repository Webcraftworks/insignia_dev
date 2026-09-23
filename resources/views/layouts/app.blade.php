<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        @yield('title', 'INSIGNIA')
    </title>

    <meta
        name="description"
        content="@yield('meta_description', 'Create custom merchandise with INSIGNIA.')"
    >

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')

</head>

<body class="bg-white text-dark">

    <div class="insignia-topbar" aria-label="Special offers">
        <div class="insignia-marquee">
            <div class="insignia-marquee-track">
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">New</span>
                    <span class="insignia-offer-text">Free Delivery on orders above ₹1499</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">Hot</span>
                    <span class="insignia-offer-text">Free Shipping across India</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">Deal</span>
                    <span class="insignia-offer-text">First order coupon: INSIGNIA10</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">VIP</span>
                    <span class="insignia-offer-text">Bulk gifting for teams & events</span>
                </div>

                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">New</span>
                    <span class="insignia-offer-text">Free Delivery on orders above ₹1499</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">Hot</span>
                    <span class="insignia-offer-text">Free Shipping across India</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">Deal</span>
                    <span class="insignia-offer-text">First order coupon: INSIGNIA10</span>
                </div>
                <div class="insignia-offer-item">
                    <span class="insignia-offer-badge">VIP</span>
                    <span class="insignia-offer-text">Bulk gifting for teams & events</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Header --}}
   <header class="insignia-navbar">

    <nav class="navbar navbar-expand-lg">

        <div class="container py-3">

            <a
                href="{{ route('home') }}"
                class="insignia-logo"
            >

                <span class="insignia-logo-mark">
                    I
                </span>

                INSIGNIA

            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div
                class="collapse navbar-collapse"
                id="mainNavbar"
            >

                <ul class="navbar-nav mx-auto gap-lg-3">

                    <li class="nav-item">
                        <a
                            href="{{ route('home') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ url('/about') }}"
                            class="nav-link insignia-nav-link"
                        >
                            About Us
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ route('shop.index') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Products
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ url('/shop') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Shop
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ url('/for-business') }}"
                            class="nav-link insignia-nav-link"
                        >
                            For Business
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ url('/contact') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Contact Us
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            href="{{ route('journal') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Journal
                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-3 insignia-nav-actions">

                     @if(auth('web')->check())

                        <a
                            href="{{ route('orders.index') }}"
                            class="nav-link insignia-nav-action"
                        >
                            Account
                        </a>

                        <a
                            href="{{ route('cart.index') }}"
                            class="nav-link insignia-nav-action"
                        >
                            Cart
                            @php
                                $cartCount = collect(
                                    session('cart', [])
                                )->sum('quantity');
                            @endphp

                            @if($cartCount > 0)
                                <span class="badge insignia-cart-badge">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <a
                            href="{{ route('orders.index') }}"
                            class="nav-link insignia-nav-action"
                        >
                            Orders
                        </a>

                        <span
                            class="nav-link insignia-user-pill"
                        >
                            {{ auth('web')->user()->name }}
                        </span>

                        <form
                            method="POST"
                            action="{{ route('logout') }}"
                            class="d-inline"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="nav-link border-0 bg-transparent insignia-nav-action"
                                style="cursor: pointer;"
                            >
                                Logout
                            </button>

                        </form>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="insignia-auth-link"
                        >
                            Login
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="insignia-auth-link insignia-auth-link-primary"
                        >
                            Register
                        </a>

                    @endif

                </div>

            </div>

        </div>

    </nav>

</header>


    {{-- Main Content --}}
    <main>

        @yield('content')

    </main>


    {{-- Footer --}}
    <footer class="insignia-footer mt-0">

        <div class="container py-5">

            <div class="row g-4 align-items-start">

                <div class="col-lg-4">
                    <div class="insignia-footer-brand">
                        <a href="{{ route('home') }}" class="insignia-logo insignia-footer-logo">
                            <span class="insignia-logo-mark">I</span>
                            INSIGNIA
                        </a>
                        <p class="insignia-footer-copy">
                            Create custom merchandise designed your way with premium quality, thoughtful branding, and faster production.
                        </p>
                        <div class="insignia-socials">
                            <a href="https://instagram.com" target="_blank" rel="noopener" class="insignia-social-link" aria-label="Instagram">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://facebook.com" target="_blank" rel="noopener" class="insignia-social-link" aria-label="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://linkedin.com" target="_blank" rel="noopener" class="insignia-social-link" aria-label="LinkedIn">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://youtube.com" target="_blank" rel="noopener" class="insignia-social-link" aria-label="YouTube">
                                <i class="bi bi-youtube"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2">
                    <h6 class="insignia-footer-title">Shop</h6>
                    <ul class="list-unstyled mb-0 insignia-footer-list">
                        <li><a href="{{ route('shop.index') }}">All Products</a></li>
                        <li><a href="{{ url('/cart') }}">Cart</a></li>
                        <li><a href="{{ route('shop.index') }}">Best Sellers</a></li>
                    </ul>
                </div>

                <div class="col-lg-2">
                    <h6 class="insignia-footer-title">Company</h6>
                    <ul class="list-unstyled mb-0 insignia-footer-list">
                        <li><a href="{{ url('/about') }}">About Us</a></li>
                        <li><a href="{{ url('/for-business') }}">For Business</a></li>
                        <li><a href="{{ route('journal') }}">Journal</a></li>
                        <li><a href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h6 class="insignia-footer-title">Support</h6>
                    <ul class="list-unstyled mb-0 insignia-footer-list">
                        <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
                        <li><a href="{{ route('terms-and-conditions') }}">Terms & Conditions</a></li>
                    </ul>
                    <div class="insignia-footer-contact">
                        <p class="mb-1">hello@insignia.store</p>
                        <p class="mb-0">+91 98765 43210</p>
                    </div>
                </div>

            </div>

            <hr class="insignia-footer-divider">

            <div class="insignia-footer-bottom">
                <span>© {{ date('Y') }} INSIGNIA. All rights reserved.</span>
                <span>Custom Merchandise</span>
            </div>

        </div>

    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const revealItems = document.querySelectorAll('.insignia-card, .insignia-testimonials-slider, .insignia-stat-box, .insignia-footer-brand, .insignia-footer-list li');

            const revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -10% 0px'
            });

            revealItems.forEach(function (item) {
                item.classList.add('insignia-scroll-reveal');
                revealObserver.observe(item);
            });
        });
    </script>

    @stack('scripts')

</body>

</html>
