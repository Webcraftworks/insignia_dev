@extends('layouts.app')

@section('title', 'My Orders — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Account</span>
                        <h1 class="display-5 insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">My Orders</h1>
                    </div>
                    <a href="{{ route('account.profile') }}" class="btn-insignia-outline">Profile</a>
                </div>

                <div class="insignia-card p-4 p-lg-5">
                    @forelse($orders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
                            <div class="row g-3 align-items-center border-bottom pb-3 mb-3" style="border-color: var(--insignia-border) !important;">
                                <div class="col-md-3"><strong style="color: var(--insignia-white);">{{ $order->order_number }}</strong></div>
                                <div class="col-md-3 text-md-center" style="color: var(--insignia-muted);">
                                    {{ $order->items->pluck('product.name')->filter()->implode(', ') ?: 'Custom order' }}
                                </div>
                                <div class="col-md-2 text-md-center" style="color: var(--insignia-muted);">
                                    <div>₹{{ number_format((float) $order->total_amount, 2) }}</div>
                                    @if((float) ($order->coupon_discount ?? 0) > 0)
                                        <small style="color: var(--insignia-gold);">Saved ₹{{ number_format((float) $order->coupon_discount, 2) }}</small>
                                    @endif
                                </div>
                                <div class="col-md-2 text-md-center" style="color: var(--insignia-muted);">
                                    @if($order->coupon_code)
                                        <div>{{ $order->coupon_code }}</div>
                                    @else
                                        <span>—</span>
                                    @endif
                                </div>
                                <div class="col-md-2 text-md-end">
                                    <span class="badge" style="background: rgba(201, 161, 90, 0.12); color: var(--insignia-gold); border: 1px solid var(--insignia-border); padding: 8px 12px; border-radius: 999px;">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center" style="color: var(--insignia-muted);">
                            You have not placed any orders yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
