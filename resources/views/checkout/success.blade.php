@extends('layouts.app')

@section('title', 'Order Confirmed — INSIGNIA')

@section('content')

<section class="insignia-section insignia-section-dark">

    <div class="container">

        <div
            class="insignia-card p-5 text-center"
            style="max-width: 700px; margin: 80px auto;"
        >

            <div
                class="mb-4"
                style="
                    width: 70px;
                    height: 70px;
                    margin-left: auto;
                    margin-right: auto;
                    border: 1px solid var(--insignia-gold);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: var(--insignia-gold);
                    font-size: 30px;
                "
            >
                <i class="bi bi-check-lg"></i>
            </div>


            <span
                class="small text-uppercase"
                style="
                    color: var(--insignia-gold);
                    letter-spacing: 3px;
                "
            >
                Order Confirmed
            </span>


            <h1
                class="insignia-serif mt-3"
                style="color: var(--insignia-white);"
            >
                Thank You
            </h1>


            <p
                class="mt-3"
                style="color: var(--insignia-muted);"
            >
                Your order has been successfully placed.
            </p>


            <div
                class="mt-4 p-3"
                style="
                    background: #151a22;
                    border: 1px solid var(--insignia-border);
                "
            >

                <div
                    class="small"
                    style="color: var(--insignia-muted);"
                >
                    ORDER NUMBER
                </div>

                <strong
                    style="
                        color: var(--insignia-gold);
                    "
                >
                    {{ $order->order_number }}
                </strong>

            </div>


            <div class="mt-4">

                @if($order->payment_method === 'cod')
                    <div style="color: var(--insignia-muted);">
                        Advance Paid
                    </div>

                    <div
                        class="h3"
                        style="color: var(--insignia-white);"
                    >
                        ₹{{ number_format((float) ($order->advance_amount ?? 0), 2) }}
                    </div>

                    <div class="mt-3" style="color: var(--insignia-muted);">
                        Remaining Due on Delivery: ₹{{ number_format((float) ($order->remaining_amount ?? max(0, (float) $order->total_amount - (float) ($order->advance_amount ?? 0))), 2) }}
                    </div>
                @else
                    <div style="color: var(--insignia-muted);">
                        Amount Paid
                    </div>

                    <div
                        class="h3"
                        style="color: var(--insignia-white);"
                    >
                        ₹{{ number_format(
                            $order->total_amount,
                            2
                        ) }}
                    </div>
                @endif

            </div>


            <a
                href="{{ route('shop.index') }}"
                class="btn-insignia mt-4 d-inline-block"
            >
                Continue Shopping →
            </a>

        </div>

    </div>

</section>

@endsection
