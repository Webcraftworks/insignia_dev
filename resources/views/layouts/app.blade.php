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
                            href="{{ url('/blog') }}"
                            class="nav-link insignia-nav-link"
                        >
                            Journal
                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-3">

                     @if(auth('web')->check())

                        <a
                            href="{{ route('cart.index') }}"
                            class="nav-link"
                        >
                            Cart
                            @php
                                $cartCount = collect(
                                    session('cart', [])
                                )->sum('quantity');
                            @endphp

                            @if($cartCount > 0)
                                <span class="badge">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>


                        <a
                            href="{{ route('orders.index') }}"
                            class="nav-link"
                        >
                            Orders
                        </a>


                        <span
                            class="nav-link"
                            style="color: var(--insignia-muted);"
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
                                class="nav-link border-0 bg-transparent"
                                style="cursor: pointer;"
                            >
                                Logout
                            </button>

                        </form>

                    @else

                        <a
                            href="{{ route('login') }}"
                            class="nav-link"
                        >
                            Login
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="nav-link"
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

            <div class="row g-4">

                <div class="col-lg-4">

                    <h5 class="fw-bold">
                        INSIGNIA
                    </h5>

                   <p style="color: var(--insignia-muted);">
                        Create custom merchandise
                        designed your way.
                    </p>

                </div>

                <div class="col-lg-2">

                    <h6 class="fw-semibold">
                        Shop
                    </h6>

                    <ul class="list-unstyled mb-0">

                        <li class="mb-2">
                            <a
                                href="{{ url('/shop') }}"
                                class="text-secondary text-decoration-none"
                            >
                                All Products
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ url('/cart') }}"
                                class="text-secondary text-decoration-none"
                            >
                                Cart
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-lg-2">

                    <h6 class="fw-semibold">
                        Company
                    </h6>

                    <ul class="list-unstyled mb-0">

                        <li class="mb-2">
                            <a
                                href="{{ url('/for-business') }}"
                                class="text-secondary text-decoration-none"
                            >
                                For Business
                            </a>
                        </li>

                        <li>
                            <a
                                href="{{ url('/blog') }}"
                                class="text-secondary text-decoration-none"
                            >
                                Blog
                            </a>
                        </li>

                    </ul>

                </div>

                <div class="col-lg-4">

                    <h6 class="fw-semibold">
                        INSIGNIA
                    </h6>

                    <p class="text-secondary small mb-0">
                        Custom merchandise and
                        personalization platform.
                    </p>

                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between">

                <span class="text-secondary small">
                    © {{ date('Y') }} INSIGNIA. All rights reserved.
                </span>

                <span class="text-secondary small">
                    Custom Merchandise
                </span>

            </div>

        </div>

    </footer>


    @stack('scripts')

</body>

</html>
