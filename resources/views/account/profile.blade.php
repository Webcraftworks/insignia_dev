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
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('account.orders') }}" class="btn-insignia-outline">View Orders</a>
                        <a href="{{ route('account.addresses') }}" class="btn-insignia-outline">Addresses</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mb-4">{{ session('success') }}</div>
                @endif

                <div class="insignia-card p-4 p-lg-5">
                    <form method="POST" action="{{ route('account.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="insignia-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="insignia-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="insignia-form-control" placeholder="+91 98765 43210">
                            </div>
                            <div class="col-md-6">
                                <label class="small text-uppercase mb-2 d-block" style="color: var(--insignia-gold); letter-spacing: 2px;">Primary Address</label>
                                <div class="insignia-form-box">
                                    @php($primaryAddress = $addresses->firstWhere('is_default', true))
                                    @if($primaryAddress)
                                        {{ $primaryAddress->address_line }}, {{ $primaryAddress->city }}, {{ $primaryAddress->state }} - {{ $primaryAddress->pincode }}
                                    @else
                                        No saved address yet.
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn-insignia">Update Profile</button>
                            <a href="{{ route('account.addresses') }}" class="btn-insignia-outline">Manage Addresses</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
