<aside class="admin-sidebar" id="adminSidebar">

    <div class="admin-brand">

        <a href="{{ route('admin.dashboard') }}">

            INSIGNIA

            <small>
                ADMIN PANEL
            </small>

        </a>

    </div>


    <nav class="admin-nav">


        {{-- =========================================================
             OVERVIEW
        ========================================================== --}}

        <div class="admin-nav-section">
            Overview
        </div>


        {{-- Dashboard --}}
        <a
            href="{{ route('admin.dashboard') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
        >

            <i class="bi bi-grid-1x2"></i>

            <span>
                Dashboard
            </span>

        </a>



        {{-- =========================================================
             CATALOG
        ========================================================== --}}

        <div class="admin-nav-section">
            Catalog
        </div>


        {{-- Products --}}
        <a
            href="{{ route('admin.products.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
        >

            <i class="bi bi-box-seam"></i>

            <span>
                Products
            </span>

        </a>


        {{-- Categories --}}
        <a
            href="{{ route('admin.categories.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
        >

            <i class="bi bi-tags"></i>

            <span>
                Categories
            </span>

        </a>


        {{-- Product Variants --}}
        <a
            href="{{ route('admin.product-variants.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.product-variants.*') ? 'active' : '' }}"
        >

            <i class="bi bi-sliders"></i>

            <span>
                Product Variants
            </span>

        </a>


        {{-- Product Images --}}
        <a
            href="{{ route('admin.product-images.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.product-images.*') ? 'active' : '' }}"
        >

            <i class="bi bi-images"></i>

            <span>
                Product Images
            </span>

        </a>



        {{-- =========================================================
             SALES
        ========================================================== --}}

        <div class="admin-nav-section">
            Sales
        </div>


        {{-- Orders --}}
        <a
            href="{{ route('admin.orders.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
        >

            <i class="bi bi-cart3"></i>

            <span>
                Orders
            </span>

        </a>


        {{-- Bulk Quotes --}}
        {{-- Route abhi nahi diya hai --}}
        <a
            href="#"
            class="admin-nav-link"
        >

            <i class="bi bi-building"></i>

            <span>
                Bulk Quotes
            </span>

        </a>



        {{-- =========================================================
             CUSTOMERS
        ========================================================== --}}

        <div class="admin-nav-section">
            Customers
        </div>


        {{-- Customers --}}
        <a
            href="{{ route('admin.customers.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
        >

            <i class="bi bi-people"></i>

            <span>
                Customers
            </span>

        </a>


        {{-- Reviews / Testimonials --}}
        <a
            href="{{ route('admin.reviews.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"
        >

            <i class="bi bi-star"></i>

            <span>
                Testimonials
            </span>

        </a>



        {{-- =========================================================
             CONTENT & SEO
        ========================================================== --}}

        <div class="admin-nav-section">
            Content & SEO
        </div>


        {{-- Blog Posts --}}
        <a
            href="{{ route('admin.blog-posts.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.blog-posts.*') ? 'active' : '' }}"
        >

            <i class="bi bi-file-earmark-text"></i>

            <span>
                Blog Posts
            </span>

        </a>

        {{-- Recent Projects --}}
        <a
            href="{{ route('admin.recent-projects.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.recent-projects.*') ? 'active' : '' }}"
        >

            <i class="bi bi-images"></i>

            <span>
                Recent Projects
            </span>

        </a>


        {{-- Redirects --}}
        <a
            href="{{ route('admin.redirects.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.redirects.*') ? 'active' : '' }}"
        >

            <i class="bi bi-arrow-left-right"></i>

            <span>
                Redirects
            </span>

        </a>

        {{-- Announcements --}}
        <a
            href="{{ route('admin.announcements.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}"
        >

            <i class="bi bi-megaphone"></i>

            <span>
                Announcements
            </span>

        </a>

        {{-- Coupons --}}
        <a
            href="{{ route('admin.coupons.index') }}"
            class="admin-nav-link
                {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
        >

            <i class="bi bi-ticket-perforated"></i>

            <span>
                Coupons
            </span>

        </a>


        {{-- =========================================================
             ADMIN ACCOUNT
        ========================================================== --}}

        <div class="admin-nav-section">
            Account
        </div>


        {{-- Admin Logout --}}
        <form
            method="POST"
            action="{{ route('admin.logout') }}"
        >

            @csrf

            <button
                type="submit"
                class="admin-nav-link border-0 bg-transparent w-100 text-start"
            >

                <i class="bi bi-box-arrow-right"></i>

                <span>
                    Logout
                </span>

            </button>

        </form>


    </nav>

</aside>
