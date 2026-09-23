@extends('layouts.app')

@section('title', 'My Profile — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Account</span>
                        <h1 class="display-5 insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">My Profile</h1>
                    </div>
                    <a href="{{ route('account.orders') }}" class="btn-insignia-outline">View Orders</a>
                </div>

                <div class="insignia-card p-4 p-lg-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Full Name</label>
                            <div class="insignia-form-box">{{ auth('web')->user()->name ?? 'Customer Name' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Email</label>
                            <div class="insignia-form-box">{{ auth('web')->user()->email ?? 'customer@example.com' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Phone</label>
                            <div class="insignia-form-box">+91 98765 43210</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Membership</label>
                            <div class="insignia-form-box">Premium Customer</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
