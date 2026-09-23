@extends('layouts.app')

@section('title', 'For Business — INSIGNIA')

@section('meta_description')
Custom merchandise and branded products for businesses, teams, events, and corporate gifting.
@endsection

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                    INSIGNIA for Business
                </span>
                <h1 class="display-4 insignia-serif mt-3 mb-4" style="color: var(--insignia-white);">
                    Branded merch that feels premium, useful, and memorable.
                </h1>
                <p style="color: var(--insignia-muted); font-size: 17px; line-height: 1.8;">
                    We help companies, teams, creators, and events create custom merchandise that reflects their brand.
                    From employee kits and gifting to event giveaways and retail-ready products, we make the entire process simple.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('contact') }}" class="btn-insignia">Request a Quote</a>
                    <a href="{{ route('shop.index') }}" class="btn-insignia-outline">Explore Products</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="insignia-card p-4 p-lg-5">
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Business Benefits</h3>
                    <ul class="list-unstyled mb-0" style="color: var(--insignia-muted); line-height: 2;">
                        <li>✓ Custom branding and logo placement</li>
                        <li>✓ Bulk order support</li>
                        <li>✓ Premium product selection</li>
                        <li>✓ Team and event-ready fulfillment</li>
                        <li>✓ Fast quote assistance</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="insignia-section insignia-section-soft">
    <div class="container">
        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                Perfect for
            </span>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Corporate Teams</h3>
                    <p style="color: var(--insignia-muted);">
                        Branded uniforms, kits, stationery, office gifting, and merchandise for internal teams and events.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Events & Campaigns</h3>
                    <p style="color: var(--insignia-muted);">
                        Giveaways, event merchandise, launch kits, and promotional items designed to make a strong impression.
                    </p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4">
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Retail & Brand Growth</h3>
                    <p style="color: var(--insignia-muted);">
                        Premium merchandise for stores, partner campaigns, product drops, and long-term brand visibility.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="insignia-section insignia-section-dark">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="insignia-serif" style="color: var(--insignia-white);">Let’s discuss your custom order.</h2>
            </div>
            <div class="col-lg-6 text-lg-end">
                <div style="color: var(--insignia-muted);">
                    <div>Email: hello@insignia.store</div>
                    <div>Phone: +91 98765 43210</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
