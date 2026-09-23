@extends('layouts.app')

@section('title', 'Refund Policy — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="insignia-card p-4 p-lg-5 mb-4">
                    <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Refund Policy</span>
                    <h1 class="display-5 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">Returns, replacements, and refunds</h1>
                    <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                        INSIGNIA aims to provide a smooth and satisfactory shopping experience. If there is a problem with an order, we will review it promptly and work toward a fair solution.
                    </p>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">01</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Damaged item</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Report incorrect, damaged, or defective goods with support details and clear product images.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">02</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Custom orders</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Customized items are reviewed case by case, especially if the issue is caused by an INSIGNIA error.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="insignia-card h-100 p-4">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">03</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Processing</h3>
                            <p style="color: var(--insignia-muted); margin-bottom: 0;">Approved refunds are processed after review and may take a few business days to appear.</p>
                        </div>
                    </div>
                </div>

                <div class="insignia-card p-4 p-lg-5" style="color: var(--insignia-muted); line-height: 1.9;">
                    <p>For damaged, defective, or incorrect products, customers may request a replacement or refund after confirming the issue with our support team. We may ask for product photos or supporting details to review the claim.</p>
                    <p>Refunds are generally processed after approval and may take a few business days to reflect in the customer’s payment method, depending on the payment provider.</p>
                    <p>Customized products may not be eligible for return if the item has been manufactured according to the approved design and specifications, unless the issue is due to a manufacturing defect or error by INSIGNIA.</p>
                    <p>We reserve the right to reject refund requests that are not supported by valid evidence or that fall outside the policy terms.</p>
                    <p>For any concerns, please contact us at hello@insignia.store and our team will assist you.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
