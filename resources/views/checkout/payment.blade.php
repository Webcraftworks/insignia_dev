@extends('layouts.app')

@section('title', 'Payment — INSIGNIA')
<style>

    .payment-heading {
        color: var(--insignia-white);
        margin-bottom: 18px;
        font-size: 18px;
        font-weight: 500;
    }


    .payment-option {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;

        width: 100%;
        padding: 18px 16px;

        margin-bottom: 12px;

        background: #151a22;

        border: 1px solid var(--insignia-border);

        cursor: pointer;

        transition:
            border-color 0.2s ease,
            background 0.2s ease,
            box-shadow 0.2s ease;
    }


    .payment-option:hover {
        border-color: rgba(203, 163, 91, 0.55);
    }


    .payment-option:has(input:checked) {
        border-color: var(--insignia-gold);

        background: #181e27;

        box-shadow:
            0 0 0 1px rgba(203, 163, 91, 0.12);
    }


    .payment-option input {
        position: absolute;

        opacity: 0;

        pointer-events: none;
    }


    /* Custom Radio */

    .custom-radio {
        position: relative;

        width: 19px;
        height: 19px;

        flex: 0 0 19px;

        border: 1px solid #68717e;

        border-radius: 50%;

        transition:
            border-color 0.2s ease,
            background 0.2s ease;
    }


    .payment-option:has(input:checked)
    .custom-radio {
        border-color: var(--insignia-gold);
    }


    .payment-option:has(input:checked)
    .custom-radio::after {
        content: "";

        position: absolute;

        width: 9px;
        height: 9px;

        top: 50%;
        left: 50%;

        transform: translate(-50%, -50%);

        border-radius: 50%;

        background: var(--insignia-gold);
    }


    .payment-option-content {
        flex: 1;
        min-width: 0;
    }


    .payment-option-title {
        color: var(--insignia-white);

        font-size: 15px;

        font-weight: 600;

        line-height: 1.4;
    }


    .payment-option-description {
        color: var(--insignia-muted);

        font-size: 13px;

        margin-top: 4px;

        line-height: 1.4;
    }


    .payment-option-amount {
        color: var(--insignia-gold);

        font-size: 15px;

        font-weight: 600;

        white-space: nowrap;
    }


    .delivery-card {
        background: #1b212b;
        border: 1px solid var(--insignia-border);
    }


    .delivery-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
    }


    .delivery-eyebrow {
        display: block;

        margin-bottom: 8px;

        color: var(--insignia-gold);

        font-size: 11px;

        font-weight: 600;

        letter-spacing: 3px;

        text-transform: uppercase;
    }


    .delivery-card-header h3 {
        color: var(--insignia-white);

        font-size: 28px;
    }


    .delivery-icon {
        width: 42px;
        height: 42px;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 1px solid var(--insignia-border);

        color: var(--insignia-gold);

        font-size: 18px;
    }


    .delivery-divider {
        height: 1px;

        margin: 24px 0;

        background: var(--insignia-border);
    }


    .delivery-name {
        color: var(--insignia-white);

        font-size: 16px;

        font-weight: 600;

        margin-bottom: 10px;
    }


    .delivery-contact {
        display: flex;
        flex-wrap: wrap;

        gap: 24px;

        color: var(--insignia-muted);

        font-size: 13px;
    }


    .delivery-contact i {
        color: var(--insignia-gold);
    }


    .delivery-address {
        margin-top: 26px;

        padding: 18px;

        background: #151a22;

        border: 1px solid var(--insignia-border);
    }


    .address-label {
        margin-bottom: 9px;

        color: var(--insignia-gold);

        font-size: 10px;

        font-weight: 600;

        letter-spacing: 2px;
    }


    .address-text {
        color: var(--insignia-muted);

        font-size: 14px;

        line-height: 1.8;
    }


    .address-landmark {
        color: var(--insignia-muted);
    }


    @media (max-width: 576px) {

        .delivery-contact {
            flex-direction: column;
            gap: 8px;
        }

        .delivery-card-header h3 {
            font-size: 24px;
        }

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
                Secure Checkout
            </span>

            <h1
                class="display-4 insignia-serif mt-2"
                style="color: var(--insignia-white);"
            >
                Payment
            </h1>

        </div>


        <div class="row g-5">

            <div class="col-lg-7">

                <div class="insignia-card delivery-card p-4">

                    <div class="delivery-card-header">

                        <div>
                            <span class="delivery-eyebrow">
                                SHIPPING TO
                            </span>

                            <h3 class="insignia-serif mb-0">
                                Delivery Details
                            </h3>
                        </div>

                        <div class="delivery-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                    </div>


                    <div class="delivery-divider"></div>


                    <div class="delivery-customer">

                        <div class="delivery-name">
                            {{ $checkout['name'] }}
                        </div>

                        <div class="delivery-contact">

                            <span>
                                <i class="bi bi-envelope me-2"></i>
                                {{ $checkout['email'] }}
                            </span>

                            <span>
                                <i class="bi bi-telephone me-2"></i>
                                {{ $checkout['phone'] }}
                            </span>

                        </div>

                    </div>


                    <div class="delivery-address">

                        <div class="address-label">
                            DELIVERY ADDRESS
                        </div>

                        <div class="address-text">

                            {{ $checkout['address_line_1'] }}

                            @if(!empty($checkout['address_line_2']))
                                <br>
                                {{ $checkout['address_line_2'] }}
                            @endif

                            @if(!empty($checkout['landmark']))
                                <br>
                                <span class="address-landmark">
                                    Landmark: {{ $checkout['landmark'] }}
                                </span>
                            @endif

                            <br>

                            {{ $checkout['city'] }},
                            {{ $checkout['state'] }}
                            -
                            {{ $checkout['pincode'] }}

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-5">

                <div class="insignia-card p-4">
                    <h3
                        class="insignia-serif mb-4"
                        style="color: var(--insignia-white);"
                    >
                        Amount Payable
                    </h3>

                    <div
                        class="small mb-2"
                        style="color: var(--insignia-muted);"
                    >
                        Order #{{ $order->order_number }}
                    </div>


                    <div
                        class="display-5 mb-4"
                        style="
                            color: var(--insignia-gold);
                        "
                    >
                        ₹{{ number_format($total, 2) }}
                    </div>


                    <div class="mt-4">

                        <h5 class="payment-heading">
                            Select Payment Method
                        </h5>

                        {{-- Razorpay --}}
                        <label
                            class="payment-option"
                            for="payment_razorpay"
                        >

                            <input
                                type="radio"
                                name="payment_method"
                                id="payment_razorpay"
                                value="razorpay"
                                checked
                            >

                            <span class="custom-radio"></span>

                            <div class="payment-option-content">

                                <div class="payment-option-title">
                                    Razorpay
                                </div>

                                <div class="payment-option-description">
                                    Pay the full amount online
                                </div>

                            </div>

                            <div class="payment-option-amount">
                                ₹{{ number_format($total, 2) }}
                            </div>

                        </label>


                        @if($has_cod_available)
                            {{-- COD --}}
                            <label
                                class="payment-option"
                                for="payment_cod"
                            >

                                <input
                                    type="radio"
                                    name="payment_method"
                                    id="payment_cod"
                                    value="cod"
                                >

                                <span class="custom-radio"></span>

                                <div class="payment-option-content">

                                    <div class="payment-option-title">
                                        Cash on Delivery
                                    </div>

                                    <div class="payment-option-description">
                                        ₹{{ number_format($advance_amount, 2) }} advance payment required
                                    </div>

                                </div>

                                <div class="payment-option-amount">
                                    ₹{{ number_format($advance_amount, 2) }}
                                </div>

                            </label>
                        @endif

                    </div>


                    @if($has_cod_available)
                        {{-- COD Breakdown --}}
                        <div
                            id="codBreakdown"
                            class="mt-4 p-3 d-none"
                            style="
                                background: #151a22;
                                border: 1px solid var(--insignia-border);
                            "
                        >

                        <div class="d-flex justify-content-between mb-2">

                            <span style="color: var(--insignia-muted);">
                                Order Total
                            </span>

                            <span style="color: var(--insignia-white);">
                                ₹{{ number_format($total, 2) }}
                            </span>

                        </div>

                        <div class="d-flex justify-content-between mb-2">

                            <span style="color: var(--insignia-muted);">
                                Advance Payment
                            </span>

                            <span style="color: var(--insignia-white);">
                                ₹{{ number_format($advance_amount, 2) }}
                            </span>

                        </div>

                        <div class="d-flex justify-content-between">

                            <span style="color: var(--insignia-muted);">
                                Payable on Delivery
                            </span>

                            <strong style="color: var(--insignia-gold);">
                                ₹{{ number_format(max(0, $total - $advance_amount), 2) }}
                            </strong>

                        </div>

                        </div>
                    @endif


                    <button
                        type="button"
                        id="proceedPaymentBtn"
                        class="btn-insignia w-100 mt-4"
                    >
                        Pay ₹{{ number_format($total, 2) }} →
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const razorpay =
        document.getElementById('payment_razorpay');

    const cod =
        document.getElementById('payment_cod');

    const breakdown =
        document.getElementById('codBreakdown');

    const button =
        document.getElementById('proceedPaymentBtn');

    const total = {{ (float) $total }};
    const advanceAmount = {{ (float) $advance_amount }};

    if (!razorpay) {
        return;
    }

    function updatePaymentMethod() {

        if (cod && cod.checked) {

            breakdown.classList.remove('d-none');

            button.textContent =
                'Pay ₹' + advanceAmount.toFixed(2) + ' Advance →';

        } else {

            breakdown.classList.add('d-none');

            button.textContent =
                'Pay ₹' +
                total.toFixed(2) +
                ' →';
        }
    }


    razorpay.addEventListener(
        'change',
        updatePaymentMethod
    );

    if (cod) {
        cod.addEventListener(
            'change',
            updatePaymentMethod
        );
    }

    updatePaymentMethod();

});

</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const razorpayRadio =
        document.getElementById('payment_razorpay');

    const codRadio =
        document.getElementById('payment_cod');

    const paymentButton =
        document.getElementById('proceedPaymentBtn');


    paymentButton.addEventListener('click', function () {

        const paymentMethod =
            codRadio && codRadio.checked
                ? 'cod'
                : 'razorpay';


        paymentButton.disabled = true;

        paymentButton.textContent =
            'Preparing Payment...';


        fetch(
            '{{ route('checkout.payment.create') }}',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',

                    'Accept': 'application/json',

                    'X-CSRF-TOKEN':
                        '{{ csrf_token() }}',

                    'X-Requested-With':
                        'XMLHttpRequest'
                },

                body: JSON.stringify({
                    payment_method:
                        paymentMethod
                })
            }
        )
        .then(function (response) {

            return response.json();

        })
        .then(function (data) {

            if (!data.success) {

                throw new Error(
                    data.message ||
                    'Unable to start payment.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Open Razorpay
            |--------------------------------------------------------------------------
            */

            const options = {

                key: data.key,

                amount: data.amount,

                currency: data.currency,

                name: 'INSIGNIA',

                description:
                    'Order #' +
                    data.order_number,

                order_id:
                    data.razorpay_order_id,


                handler: function (response) {

                    verifyPayment(response);
                },


                modal: {

                    ondismiss: function () {

                        paymentButton.disabled =
                            false;

                        updatePaymentButton();
                    }

                }

            };


            const razorpay =
                new Razorpay(options);


            razorpay.open();

        })
        .catch(function (error) {

            alert(error.message);

            paymentButton.disabled =
                false;

            updatePaymentButton();

        });

    });


    function updatePaymentButton() {

        if (codRadio.checked) {

            paymentButton.textContent =
                'Pay ₹' + advanceAmount.toFixed(2) + ' Advance →';

        } else {

            paymentButton.textContent =
                'Pay ₹{{ number_format($total, 2) }} →';

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Payment verification
    |--------------------------------------------------------------------------
    */

    function verifyPayment(response) {

        paymentButton.disabled = true;

        paymentButton.textContent =
            'Verifying Payment...';


        fetch(
            '{{ route('checkout.payment.verify') }}',
            {
                method: 'POST',

                headers: {
                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json',

                    'X-CSRF-TOKEN':
                        '{{ csrf_token() }}',

                    'X-Requested-With':
                        'XMLHttpRequest'
                },

                body: JSON.stringify({

                    razorpay_payment_id:
                        response.razorpay_payment_id,

                    razorpay_order_id:
                        response.razorpay_order_id,

                    razorpay_signature:
                        response.razorpay_signature

                })
            }
        )
        .then(function (response) {

            return response.json();

        })
        .then(function (data) {

            if (!data.success) {

                throw new Error(
                    data.message ||
                    'Payment verification failed.'
                );
            }


            window.location.href =
                data.redirect;

        })
        .catch(function (error) {

            alert(error.message);

            paymentButton.disabled =
                false;

            updatePaymentButton();

        });

    }

});
</script>
@endsection
