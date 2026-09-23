@extends('layouts.app')

@section('title', 'Privacy Policy — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="insignia-card p-4 p-lg-5 mb-4">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Privacy Policy</span>
                    <h1 class="display-5 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">How we handle your information</h1>
                    <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                        At INSIGNIA, we respect your privacy and are committed to protecting your personal information.
                    </p>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">01</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">What we collect</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">We collect the information needed to process orders, respond to support requests, and improve your experience.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">02</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">How we use it</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Your details are used for order fulfillment, customer support, communication, and service improvement only.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">03</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Your rights</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">You may request access, correction, or deletion of your data, subject to applicable laws and business requirements.</p>
                        </div>
                    </div>
                </div>

                <div class="insignia-card p-4 p-lg-5" style="color: var(--insignia-muted); line-height: 1.9;">
                    <p>We collect information needed to process your orders, improve customer experience, communicate with you, and provide support. This may include your name, contact details, delivery address, order history, and product preferences.</p>
                    <p>We use your information only for legitimate business purposes such as order fulfillment, payment processing, customer support, and service improvement. We do not sell your personal details to third parties.</p>
                    <p>We may share your information with trusted service providers who support our operations, such as payment gateways, delivery partners, and technical service providers, only to the extent required to provide our services.</p>
                    <p>We use secure systems and reasonable safeguards to protect your information from unauthorized access, misuse, or disclosure.</p>
                    <p>You may contact us at any time to request access, correction, or deletion of your personal information, subject to applicable laws and business requirements.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
