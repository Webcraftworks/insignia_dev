@extends('layouts.app')

@section('title', 'Checkout — INSIGNIA')

@section('content')

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div class="mb-5">

            <span
                class="small text-uppercase"
                style="
                    color: var(--insignia-gold);
                    letter-spacing: 3px;
                "
            >
                Almost Yours
            </span>

            <h1
                class="display-4 insignia-serif mt-2"
                style="color: var(--insignia-white);"
            >
                Checkout
            </h1>

        </div>


        @if(session('error'))

            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>

        @endif


        <form
            method="POST"
            action="{{ route('checkout.place-order') }}"
        >

            @csrf

            <div class="row g-5">

                {{-- Customer Details --}}
                <div class="col-lg-7">

                    <div class="insignia-card p-4 mb-4">

                        <h3
                            class="insignia-serif mb-4"
                            style="color: var(--insignia-white);"
                        >
                            Customer Details
                        </h3>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', auth()->user()->name ?? '') }}"
                                    class="form-control"

                                >

                                @error('name')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            <div class="col-md-6">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    value="{{ old('email', auth()->user()->email ?? '') }}"
                                    class="form-control"

                                >

                                @error('email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            <div class="col-12">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    Phone
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    class="form-control"

                                >

                                @error('phone')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                        </div>

                    </div>


                    @if($savedAddresses->isNotEmpty())
                        <div class="insignia-card p-4 mb-4">
                            <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Saved Addresses</h3>
                            <div class="row g-3">
                                @foreach($savedAddresses as $savedAddress)
                                    <div class="col-md-6">
                                        <label class="d-block border rounded p-3 h-100" style="border-color: var(--insignia-border) !important; background: rgba(255,255,255,0.02); cursor: pointer; color: var(--insignia-white);">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <strong>{{ $savedAddress->is_default ? 'Primary' : 'Secondary' }}</strong>
                                                <input type="radio" name="saved_address_id" value="{{ $savedAddress->id }}" {{ old('saved_address_id', $savedAddress->is_default ? $savedAddress->id : null) == $savedAddress->id ? 'checked' : '' }}>
                                            </div>
                                            <div style="color: var(--insignia-muted); line-height: 1.7;">
                                                {{ $savedAddress->address_line }}<br>
                                                {{ $savedAddress->city }}, {{ $savedAddress->state }}<br>
                                                {{ $savedAddress->pincode }}
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Delivery Address --}}
                    <div class="insignia-card p-4">

                        <h3
                            class="insignia-serif mb-4"
                            style="color: var(--insignia-white);"
                        >
                            Delivery Address
                        </h3>

                        {{-- Address Line 1 --}}
                        <div class="mb-3">

                            <label
                                class="form-label"
                                style="color: var(--insignia-white);"
                            >
                                Address Line 1
                            </label>

                            <input
                                type="text"
                                name="address_line_1"
                                value="{{ old('address_line_1') }}"
                                class="form-control"
                                placeholder="House / Flat / Building / Street"

                            >

                            @error('address_line_1')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- Address Line 2 --}}
                        <div class="mb-3">

                            <label
                                class="form-label"
                                style="color: var(--insignia-white);"
                            >
                                Address Line 2
                                <span
                                    style="color: var(--insignia-muted);"
                                >
                                    (Optional)
                                </span>
                            </label>

                            <input
                                type="text"
                                name="address_line_2"
                                value="{{ old('address_line_2') }}"
                                class="form-control"
                                placeholder="Area / Locality / Landmark"
                            >

                            @error('address_line_2')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- Landmark --}}
                        <div class="mb-3">

                            <label
                                class="form-label"
                                style="color: var(--insignia-white);"
                            >
                                Landmark
                                <span
                                    style="color: var(--insignia-muted);"
                                >
                                    (Optional)
                                </span>
                            </label>

                            <input
                                type="text"
                                name="landmark"
                                value="{{ old('landmark') }}"
                                class="form-control"
                                placeholder="Nearby landmark"
                            >

                            @error('landmark')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>


                        {{-- City / State --}}
                        <div class="row g-3">

                            <div class="col-md-4">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    City
                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    value="{{ old('city') }}"
                                    class="form-control"

                                >

                                @error('city')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            <div class="col-md-4">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    State
                                </label>

                                <input
                                    type="text"
                                    name="state"
                                    value="{{ old('state') }}"
                                    class="form-control"

                                >

                                @error('state')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            <div class="col-md-4">

                                <label
                                    class="form-label"
                                    style="color: var(--insignia-white);"
                                >
                                    Pincode
                                </label>

                                <input
                                    type="text"
                                    name="pincode"
                                    value="{{ old('pincode') }}"
                                    class="form-control"
                                    inputmode="numeric"
                                    maxlength="6"

                                >

                                @error('pincode')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                        </div>

                    </div>
                </div>


                {{-- Order Summary --}}
                <div class="col-lg-5">

                    <div class="insignia-card p-4">

                        <h3
                            class="insignia-serif mb-4"
                            style="color: var(--insignia-white);"
                        >
                            Order Summary
                        </h3>


                        @foreach($items as $item)

                            <div
                                class="d-flex justify-content-between mb-3"
                            >

                                <div>

                                    <div
                                        style="
                                            color: var(--insignia-white);
                                        "
                                    >
                                        {{ $item['product']->name }}
                                    </div>

                                    <small
                                        style="
                                            color: var(--insignia-muted);
                                        "
                                    >
                                        Qty:
                                        {{ $item['quantity'] }}

                                        @if($item['design_id'])
                                            · Design #{{ $item['design_id'] }}
                                        @endif
                                    </small>

                                </div>

                                <span
                                    style="
                                        color: var(--insignia-white);
                                    "
                                >
                                    ₹{{ number_format($item['subtotal'], 2) }}
                                </span>

                            </div>

                        @endforeach


                        <hr
                            style="
                                border-color: var(--insignia-border);
                                opacity: 1;
                            "
                        >


                        @if($discount > 0)
                            <div class="d-flex justify-content-between mb-3" style="color: var(--insignia-muted);">
                                <span>Coupon Discount</span>
                                <span>-₹{{ number_format($discount, 2) }}</span>
                            </div>
                        @endif

                        <div
                            class="d-flex justify-content-between mb-4"
                        >

                            <strong
                                style="color: var(--insignia-white);"
                            >
                                Total
                            </strong>

                            <strong
                                style="
                                    color: var(--insignia-gold);
                                    font-size: 20px;
                                "
                            >
                                ₹{{ number_format($grandTotal ?? $total, 2) }}
                            </strong>

                        </div>


                        <button
                            type="submit"
                            class="btn-insignia w-100"
                        >
                            Continue to Payment →
                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>

@endsection
