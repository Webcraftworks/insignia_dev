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

                @if(session('success'))
                    <div class="alert alert-success mb-4">{{ session('success') }}</div>
                @endif

                <div class="insignia-card p-4 mb-4">
                    <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Add New Address</h3>
                    <form method="POST" action="{{ route('account.addresses.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" style="color: var(--insignia-white);">Address Line</label>
                                <input type="text" name="address_line" class="form-control" value="{{ old('address_line') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: var(--insignia-white);">City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: var(--insignia-white);">State</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" style="color: var(--insignia-white);">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="{{ old('pincode') }}" maxlength="6" required>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default">
                                    <label class="form-check-label" for="is_default" style="color: var(--insignia-white);">
                                        Set as primary address
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn-insignia">Save Address</button>
                        </div>
                    </form>
                </div>

                <div class="row g-4">
                    @forelse($addresses as $address)
                        <div class="col-md-6">
                            <div class="insignia-card p-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">
                                        {{ $address->is_default ? 'Primary' : 'Secondary' }}
                                    </div>
                                    @if(!$address->is_default)
                                        <form method="POST" action="{{ route('account.addresses.default', $address) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-light">Set as Primary</button>
                                        </form>
                                    @endif
                                </div>
                                <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                                    {{ $address->address_line }}<br>
                                    {{ $address->city }}, {{ $address->state }}<br>
                                    {{ $address->pincode }}
                                </p>
                                <div class="mt-4">
                                    <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('Remove this address?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="insignia-card p-4 text-center" style="color: var(--insignia-muted);">
                                No saved address yet. Add your first delivery address above.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
