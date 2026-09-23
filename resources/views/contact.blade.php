@extends('layouts.app')

@section('title', 'Contact Us — INSIGNIA')

@section('meta_description')
Contact INSIGNIA for product questions, custom quotes, and business merch support.
@endsection

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="mb-4 text-center">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Contact Us</span>
            <h1 class="display-4 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">
                Let’s build your next custom product.
            </h1>
        </div>

        <div class="row g-4 align-items-stretch mb-4">
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Email</div>
                    <h3 class="insignia-serif mb-2" style="color: var(--insignia-white);">hello@insignia.store</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">For product questions, custom quotes, and order support.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Call</div>
                    <h3 class="insignia-serif mb-2" style="color: var(--insignia-white);">+91 98765 43210</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">Speak with our team for bulk orders and brand consultations.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4 p-lg-5">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Hours</div>
                    <h3 class="insignia-serif mb-2" style="color: var(--insignia-white);">Mon - Sat</h3>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">9:00 AM to 7:00 PM, ready for support and design guidance.</p>
                </div>
            </div>
        </div>

        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <div class="insignia-card p-4 p-lg-5 h-100">
                    <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Need help with something?</h3>
                    <p style="color: var(--insignia-muted); font-size: 17px; line-height: 1.9; margin-bottom: 0;">
                        Need help choosing a product, getting a business quote, or checking the status of an order?
                        Our team is here to help.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="insignia-card p-4 p-lg-5">
                    <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Send a message</h3>

                    <form>
                        <div class="mb-3">
                            <label class="form-label" style="color: var(--insignia-white);">Your Name</label>
                            <input type="text" class="form-control" placeholder="Enter your name" style="background: rgba(255,255,255,0.02); border-color: var(--insignia-border); color: var(--insignia-white);">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: var(--insignia-white);">Email Address</label>
                            <input type="email" class="form-control" placeholder="Enter your email" style="background: rgba(255,255,255,0.02); border-color: var(--insignia-border); color: var(--insignia-white);">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" style="color: var(--insignia-white);">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Tell us what you need" style="background: rgba(255,255,255,0.02); border-color: var(--insignia-border); color: var(--insignia-white);"></textarea>
                        </div>

                        <button type="button" class="btn-insignia">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
