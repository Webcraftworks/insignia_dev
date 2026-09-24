@extends('layouts.app')

@section('title', 'Your Cart — INSIGNIA')
<style>
    .cart-remove-btn {
        width: 38px;
        height: 38px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        padding: 0;

        background: transparent;
        border: 1px solid var(--insignia-border);
        border-radius: 3px;

        color: #b56b6b;

        font-size: 17px;

        cursor: pointer;

        transition:
            color 0.2s ease,
            border-color 0.2s ease,
            background 0.2s ease;
    }

    .cart-remove-btn:hover {
        color: #fff;
        border-color: #b56b6b;
        background: rgba(181, 107, 107, 0.12);
    }

    .cart-design-preview {
        width: 112px;
        height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #151a22;
        border: 1px solid var(--insignia-border);
        border-radius: 6px;
    }

    .cart-design-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

</style>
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
                Your Selection
            </span>

            <h1
                class="display-4 insignia-serif mt-2"
                style="color: var(--insignia-white);"
            >
                Shopping Cart
            </h1>

        </div>

        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif


        @if($items->count())

            <div class="row g-5">

                <div class="col-lg-8">

                    @foreach($items as $item)

                        <div class="insignia-card p-4 mb-3">

                            <div class="row align-items-center g-4">

                                <div class="col-md-2">

                                    @php
                                        $image = $item['product']->images->first();
                                    @endphp

                                   @if($item['design'])

                                        <div
                                            class="cart-design-preview"
                                            title="Customized Design"
                                        >
                                            <img
                                                src="{{ asset('storage/' . $item['design']->design_image_path) }}"
                                                alt="Customized {{ $item['product']->name }}"
                                                class="img-fluid rounded"
                                            >
                                        </div>

                                    @elseif($image)

                                        <img
                                            src="{{ asset('storage/' . $image->image_path) }}"
                                            alt="{{ $item['product']->name }}"
                                            class="img-fluid rounded"
                                        >

                                    @else

                                        <div
                                            class="d-flex align-items-center justify-content-center"
                                            style="
                                                height: 100px;
                                                background: #151a22;
                                                color: var(--insignia-muted);
                                            "
                                        >
                                            <i class="bi bi-image"></i>
                                        </div>

                                    @endif

                                </div>


                                <div class="col-md-4">

                                    <h5
                                        class="insignia-serif mb-2"
                                        style="
                                            color: var(--insignia-white);
                                        "
                                    >
                                        {{ $item['product']->name }}
                                    </h5>

                                    @if($item['variant'])

                                        <div
                                            class="small"
                                            style="
                                                color: var(--insignia-muted);
                                            "
                                        >
                                            @if($item['variant']->size)
                                                Size:
                                                {{ $item['variant']->size }}
                                            @endif

                                            @if($item['variant']->color)
                                                <br>
                                                Color:
                                                {{ $item['variant']->color }}
                                            @endif
                                        </div>

                                    @endif

                                    @if($item['design_id'])

                                        <div
                                            class="small mt-2"
                                            style="
                                                color: var(--insignia-gold);
                                            "
                                        >
                                            Design #{{ $item['design_id'] }}
                                        </div>

                                    @endif

                                </div>


                                <div class="col-md-3">

                                    <form
                                        method="POST"
                                        action="{{ route('cart.update', $item['key']) }}"
                                        class="cart-update-form"
                                        data-key="{{ $item['key'] }}"
                                    >

                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="{{ $item['variant']->stock_quantity }}"
                                            class="form-control cart-quantity-input"
                                            data-key="{{ $item['key'] }}"
                                            style="
                                                background: var(--insignia-bg-card);
                                                color: var(--insignia-white);
                                                border-color: var(--insignia-border);
                                            "
                                        >

                                    </form>

                                </div>


                                <div class="col-md-2 text-md-end">

                                    <div
                                        class="fw-semibold"
                                        style="
                                            color: var(--insignia-white);
                                        "
                                    >
                                        <span
                                            class="cart-item-subtotal"
                                            data-key="{{ $item['key'] }}"
                                        >
                                            ₹{{ number_format($item['subtotal'], 2) }}
                                        </span>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('cart.remove', $item['key']) }}"
                                        class="mt-2"
                                    >

                                        @csrf
                                        @method('DELETE')

                                       <button
                                            type="submit"
                                            class="cart-remove-btn"
                                            title="Remove from cart"
                                            aria-label="Remove from cart"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- Summary --}}
                <div class="col-lg-4">

                    <div class="insignia-card p-4">

                        <h4
                            class="insignia-serif mb-4"
                            style="color: var(--insignia-white);"
                        >
                            Order Summary
                        </h4>

                        <form id="couponForm" method="POST" action="{{ route('cart.coupon.apply') }}" class="mb-4">
                            @csrf
                            <label for="couponCode" class="form-label" style="color: var(--insignia-muted);">Coupon code</label>
                            <div class="input-group">
                                <input
                                    id="couponCode"
                                    name="code"
                                    type="text"
                                    class="form-control"
                                    value="{{ old('code', session('applied_coupon.code', '')) }}"
                                    placeholder="SAVE10"
                                    style="background: var(--insignia-bg-card); color: var(--insignia-white); border-color: var(--insignia-border);"
                                >
                                <button type="submit" class="btn btn-outline-light">Apply</button>
                            </div>
                        </form>

                        <div id="couponStatus" class="small mb-3" style="color: var(--insignia-gold);">
                            @if(session('applied_coupon.code'))
                                Coupon applied: {{ session('applied_coupon.code') }}
                            @endif
                        </div>

                        <div class="d-flex justify-content-between mb-3" style="color: var(--insignia-muted);">
                            <span>Subtotal</span>
                            <span id="cartTotal">₹{{ number_format($total, 2) }}</span>
                        </div>

                        <div id="couponDiscountRow" class="d-flex justify-content-between mb-3 {{ session('applied_coupon.code') ? '' : 'd-none' }}" style="color: var(--insignia-muted);">
                            <span>Coupon Discount</span>
                            <span id="couponDiscount">-₹{{ number_format($couponDiscount ?? (float) session('coupon_discount', 0), 2) }}</span>
                        </div>

                        <hr
                            style="
                                border-color: var(--insignia-border);
                                opacity: 1;
                            "
                        >

                        <div class="d-flex justify-content-between mb-4">
                            <strong style="color: var(--insignia-white);">Total</strong>
                            <strong id="cartGrandTotal" style="color: var(--insignia-gold);">
                                ₹{{ number_format($total, 2) }}
                            </strong>
                        </div>

                        @if(session('applied_coupon.code'))
                            <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mb-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-secondary w-100">Remove Coupon</button>
                            </form>
                        @endif

                        <a href="{{ url('/checkout') }}" class="btn-insignia w-100">Proceed to Checkout →</a>

                    </div>

                </div>

            </div>

        @else

            <div
                class="insignia-card text-center p-5"
            >

                <div
                    class="display-4 mb-3"
                    style="color: var(--insignia-gold);"
                >
                    <i class="bi bi-bag"></i>
                </div>

                <h2
                    class="insignia-serif"
                    style="color: var(--insignia-white);"
                >
                    Your cart is empty
                </h2>

                <p
                    style="color: var(--insignia-muted);"
                >
                    Start with a product and make it yours.
                </p>

                <a
                    href="{{ route('shop.index') }}"
                    class="btn-insignia mt-3"
                >
                    Browse Products →
                </a>

            </div>

        @endif

    </div>

</section>
<script>
document.addEventListener('DOMContentLoaded', function () {

    document
        .querySelectorAll('.cart-quantity-input')
        .forEach(function (input) {

            let previousValue = input.value;

            input.addEventListener(
                'change',
                function () {

                    const quantity =
                        parseInt(input.value);

                    const key =
                        input.dataset.key;

                    if (!quantity || quantity < 1) {

                        input.value =
                            previousValue;

                        return;
                    }

                    const form =
                        input.closest(
                            '.cart-update-form'
                        );

                    const url =
                        form.action;

                    input.disabled = true;

                    fetch(url, {

                        method: 'POST',

                        headers: {
                            'Content-Type':
                                'application/x-www-form-urlencoded',

                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        body:
                            new URLSearchParams({
                                _token:
                                    form.querySelector(
                                        '[name="_token"]'
                                    ).value,

                                _method: 'PATCH',

                                quantity: quantity
                            })

                    })
                    .then(function (response) {

                        return response.json();

                    })
                    .then(function (data) {

                        if (!data.success) {

                            alert(
                                data.message
                                || 'Unable to update cart.'
                            );

                            input.value =
                                previousValue;

                            return;
                        }


                        previousValue =
                            data.quantity;


                        input.value =
                            data.quantity;


                        // Item subtotal
                        const subtotalElement =
                            document.querySelector(
                                '.cart-item-subtotal[data-key="' +
                                key +
                                '"]'
                            );

                        if (subtotalElement) {

                            subtotalElement.textContent =
                                '₹' + data.subtotal;

                        }


                        // Cart total
                        const cartTotal =
                            document.getElementById(
                                'cartTotal'
                            );

                        if (cartTotal) {

                            cartTotal.textContent =
                                '₹' + data.subtotal;

                        }

                        // Coupon discount
                        const couponDiscountRow = document.getElementById('couponDiscountRow');
                        const couponDiscount = document.getElementById('couponDiscount');

                        if (couponDiscountRow && couponDiscount) {
                            const discountValue = Number(data.discount || 0);
                            if (discountValue > 0) {
                                couponDiscountRow.classList.remove('d-none');
                                couponDiscount.textContent = '-₹' + Number(discountValue).toFixed(2);
                            } else {
                                couponDiscountRow.classList.add('d-none');
                                couponDiscount.textContent = '-₹0.00';
                            }
                        }

                        // Grand total
                        const grandTotal =
                            document.getElementById(
                                'cartGrandTotal'
                            );

                        if (grandTotal) {

                            grandTotal.textContent =
                                '₹' + data.total;

                        }


                        // Cart badge
                        const cartBadge =
                            document.getElementById(
                                'cartBadge'
                            );

                        if (cartBadge) {

                            cartBadge.textContent =
                                data.cart_count;

                        }

                    })
                    .catch(function () {

                        input.value =
                            previousValue;

                        alert(
                            'Something went wrong. Please try again.'
                        );

                    })
                    .finally(function () {

                        input.disabled = false;

                    });

                }
            );

        });

    document.getElementById('couponForm')?.addEventListener('submit', function (event) {
        event.preventDefault();

        const form = event.currentTarget;
        const formData = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');

        if (submitButton) {
            submitButton.disabled = true;
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': formData.get('_token')
            },
            body: formData
        })
        .then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok) {
                    throw new Error(data.message || 'Coupon could not be applied.');
                }
                return data;
            });
        })
        .then(function (data) {
            const status = document.getElementById('couponStatus');
            if (status) {
                status.textContent = 'Coupon applied: ' + data.code;
                status.style.color = 'var(--insignia-gold)';
            }

            const couponDiscountRow = document.getElementById('couponDiscountRow');
            const couponDiscount = document.getElementById('couponDiscount');

            if (couponDiscountRow && couponDiscount) {
                couponDiscountRow.classList.remove('d-none');
                couponDiscount.textContent = '-₹' + Number(data.discount).toFixed(2);
            }

            const cartTotal = document.getElementById('cartTotal');
            if (cartTotal) {
                cartTotal.textContent = '₹' + data.subtotal;
            }

            const grandTotal = document.getElementById('cartGrandTotal');
            if (grandTotal) {
                grandTotal.textContent = '₹' + data.total;
            }

            const couponInput = document.getElementById('couponCode');
            if (couponInput) {
                couponInput.value = data.code;
            }

            const existingRemoveForm = document.querySelector('form[action="{{ route('cart.coupon.remove') }}"]');
            if (!existingRemoveForm) {
                const removeForm = document.createElement('form');
                removeForm.method = 'POST';
                removeForm.action = '{{ route('cart.coupon.remove') }}';
                removeForm.className = 'mb-3';
                removeForm.innerHTML = '@csrf @method("DELETE") <button type="submit" class="btn btn-outline-secondary w-100">Remove Coupon</button>';
                form.parentNode.insertBefore(removeForm, form.nextSibling);
            }
        })
        .catch(function (error) {
            const status = document.getElementById('couponStatus');
            if (status) {
                status.textContent = error.message;
                status.style.color = '#ff8b8b';
            }
        })
        .finally(function () {
            if (submitButton) {
                submitButton.disabled = false;
            }
        });
    });

});
</script>
@endsection
