@extends('layouts.app')

@section('title', 'My Addresses — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Account</span>
                        <h1 class="display-5 insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">Saved Addresses</h1>
                    </div>
                    <a href="{{ route('account.profile') }}" class="btn-insignia-outline">Profile</a>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="insignia-card p-4 h-100">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Home</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Nikita Sharma</h3>
                            <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                                24 Lotus Avenue, 3rd Floor<br>
                                Banjara Hills, Hyderabad<br>
                                Telangana, 500034
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="insignia-card p-4 h-100">
                            <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Office</div>
                            <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">INSIGNIA Studio</h3>
                            <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                                15 Corporate Plaza, MG Road<br>
                                Bengaluru, Karnataka<br>
                                560001
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
