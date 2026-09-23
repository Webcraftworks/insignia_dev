@extends('layouts.app')

@section('title', 'Terms and Conditions — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="insignia-card p-4 p-lg-5 mb-4">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Terms & Conditions</span>
                    <h1 class="display-5 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">Website and order terms</h1>
                    <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                        By using the INSIGNIA website, you agree to be bound by these terms and conditions. Please read them carefully before placing an order.
                    </p>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">01</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Platform use</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">All product information, pricing, and availability are subject to updates and occasional corrections.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">02</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Orders</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Orders are accepted conditionally and may be declined or limited at our discretion.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">03</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Content</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Submitted artwork must be owned by the customer and comply with third-party rights and design standards.</p>
                        </div>
                    </div>
                </div>

                <div class="insignia-card p-4 p-lg-5" style="color: var(--insignia-muted); line-height: 1.9;">
                    <p>All product information, prices, and availability are subject to change without prior notice. We do our best to keep the information accurate and up to date, but errors may occasionally occur.</p>
                    <p>Orders are subject to acceptance and verification. We may decline, cancel, or limit orders at our discretion, particularly if there are concerns about payment authorization, product availability, or suspected misuse.</p>
                    <p>Customized orders require the customer to provide approved artwork or design instructions. We do not guarantee exact print results if artwork is low quality, unclear, or missing required information.</p>
                    <p>Any content or design submitted to us remains the responsibility of the customer. By submitting such content, you confirm that you own the rights to use it and that it does not violate any third-party rights.</p>
                    <p>We are not liable for delays caused by factors beyond our control, including courier issues, technical problems, or external supply disruption.</p>
                    <p>These terms are governed by applicable laws and may be updated from time to time. Continued use of the website after such changes constitutes acceptance of the revised terms.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
