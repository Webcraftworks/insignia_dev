@extends('layouts.app')

@section('title', 'About Us — INSIGNIA')

@section('meta_description')
Learn about INSIGNIA — custom merchandise, branding, and premium product printing for businesses and creators.
@endsection

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="insignia-card p-4 p-lg-5 h-100">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                        About INSIGNIA
                    </span>
                    <h1 class="display-4 insignia-serif mt-3 mb-4" style="color: var(--insignia-white);">
                        Crafted for brands that want to stand out.
                    </h1>
                    <p style="color: var(--insignia-muted); font-size: 17px; line-height: 1.9; margin-bottom: 0;">
                        INSIGNIA helps businesses, teams, and creators turn ideas into premium custom merchandise.
                        From apparel to accessories, we combine thoughtful design, quality materials, and production
                        precision to deliver pieces that feel as good as they look.
                    </p>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="insignia-card p-4 p-lg-5">
                    <div class="row g-4 text-center">
                        <div class="col-6">
                            <div class="insignia-serif" style="font-size: 42px; color: var(--insignia-gold);">2500+</div>
                            <div style="color: var(--insignia-muted);">Orders delivered</div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-serif" style="font-size: 42px; color: var(--insignia-gold);">4.9/5</div>
                            <div style="color: var(--insignia-muted);">Customer rating</div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-serif" style="font-size: 42px; color: var(--insignia-gold);">7 days</div>
                            <div style="color: var(--insignia-muted);">Replacement support</div>
                        </div>
                        <div class="col-6">
                            <div class="insignia-serif" style="font-size: 42px; color: var(--insignia-gold);">100%</div>
                            <div style="color: var(--insignia-muted);">Customizable</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="insignia-section insignia-section-soft">
    <div class="container">
        <div class="mb-4 text-center">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">What we do</span>
        </div>
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">01</div>
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Our Process</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">
                        Upload your artwork, choose the product, preview the design, and review the final mock before production.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">02</div>
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Quality First</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">
                        We work with durable printing methods and dependable production partners to ensure every order feels premium.
                    </p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">03</div>
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Built for Business</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">
                        Whether you're branding merchandise for your team or creating custom gift items, we scale with your needs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
