@extends('layouts.app')

@section('title', 'Order Details — INSIGNIA')

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">Order</span>
                        <h1 class="display-5 insignia-serif mt-3 mb-0" style="color: var(--insignia-white);">{{ $order->order_number }}</h1>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('account.orders') }}" class="btn-insignia-outline">Back to Orders</a>
                    </div>
                </div>

                @php
                    $paymentStatusText = $order->payment_status === 'partially_paid' ? 'Partially Paid' : ($order->payment_status === 'paid' ? 'Full Paid' : ucfirst(str_replace('_', ' ', $order->payment_status)));
                    $advancePaid = (float) ($order->advance_amount ?? 0);
                    $remainingDue = (float) ($order->remaining_amount ?? max(0, (float) $order->total_amount - $advancePaid));
                @endphp

                <div class="insignia-card p-4 p-lg-5 mb-4">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Status</div>
                            <div class="mt-2" style="color: var(--insignia-white);">{{ ucfirst($order->status) }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Payment</div>
                            <div class="mt-2" style="color: var(--insignia-white);">{{ $paymentStatusText }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Payment Method</div>
                            <div class="mt-2" style="color: var(--insignia-white);">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}</div>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Discount</div>
                            <div class="mt-2" style="color: var(--insignia-white);">₹{{ number_format((float) ($order->coupon_discount ?? 0), 2) }}</div>
                        </div>
                    </div>

                    @if($order->payment_method === 'cod')
                        <div class="row g-4 mt-1 pt-3 border-top" style="border-color: var(--insignia-border) !important;">
                            <div class="col-md-4">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Advance Paid</div>
                                <div class="mt-2" style="color: var(--insignia-white);">₹{{ number_format($advancePaid, 2) }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Remaining Due</div>
                                <div class="mt-2" style="color: var(--insignia-white);">₹{{ number_format($remainingDue, 2) }}</div>
                            </div>
                            <div class="col-md-4">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Coupon</div>
                                <div class="mt-2" style="color: var(--insignia-white);">{{ $order->coupon_code ?: '—' }}</div>
                            </div>
                        </div>
                    @else
                        <div class="row g-4 mt-1 pt-3 border-top" style="border-color: var(--insignia-border) !important;">
                            <div class="col-md-6">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Paid Amount</div>
                                <div class="mt-2" style="color: var(--insignia-white);">₹{{ number_format((float) $order->total_amount, 2) }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px;">Coupon</div>
                                <div class="mt-2" style="color: var(--insignia-white);">{{ $order->coupon_code ?: '—' }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="insignia-card p-4 h-100">
                            <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Products</h3>

                            @foreach($order->items as $item)
                                @php
                                    $fullDesignPath = $item->design?->design_image_path ?: ($item->final_design_image_path ?? null);
                                    $logoPath = $item->design?->logo_image_path ?: ($item->final_design_image_path ?? null);
                                    $fullDesignUrl = $fullDesignPath ? asset('storage/' . $fullDesignPath) : null;
                                    $logoUrl = $logoPath && $logoPath !== $fullDesignPath ? asset('storage/' . $logoPath) : null;
                                @endphp
                                <div class="d-flex justify-content-between align-items-start gap-3 mb-3 pb-3 border-bottom" style="border-color: var(--insignia-border) !important;">
                                    <div>
                                        <div style="color: var(--insignia-white); font-weight: 600;">{{ $item->product?->name ?? 'Product' }}</div>
                                        <small style="color: var(--insignia-muted);">
                                            Qty: {{ $item->quantity }}
                                            @if($item->variant)
                                                • {{ $item->variant->size ?? '' }} {{ $item->variant->color ?? '' }}
                                            @endif
                                        </small>
                                        @if($fullDesignUrl || $logoUrl)
                                            <div class="mt-3 d-flex flex-wrap gap-3">
                                                @if($fullDesignUrl)
                                                    <div>
                                                        <img src="{{ $fullDesignUrl }}" alt="Custom design preview" class="img-fluid rounded border" style="width: 120px; height: 120px; object-fit: cover; background: rgba(255,255,255,0.04); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#orderDesignModal{{ $item->id }}">
                                                        <div class="mt-2 text-center"><span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1.5px;">Artwork</span></div>
                                                    </div>
                                                @endif
                                                @if($logoUrl)
                                                    <div>
                                                        <img src="{{ $logoUrl }}" alt="Uploaded logo" class="img-fluid rounded border" style="width: 120px; height: 120px; object-fit: cover; background: rgba(255,255,255,0.04); cursor: pointer;" data-bs-toggle="modal" data-bs-target="#orderDesignModal{{ $item->id }}">
                                                        <div class="mt-2 text-center"><span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1.5px;">Logo</span></div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-link p-0" data-bs-toggle="modal" data-bs-target="#orderDesignModal{{ $item->id }}" style="color: var(--insignia-gold); text-decoration: none;">View Artwork & Logo</button>
                                            </div>
                                        @endif
                                    </div>
                                    <div style="color: var(--insignia-gold);">₹{{ number_format((float) ($item->unit_price * $item->quantity), 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="insignia-card p-4 h-100">
                            <h3 class="insignia-serif mb-4" style="color: var(--insignia-white);">Delivery Address</h3>
                            <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                                {{ $order->shipping_address ?: 'Address not available.' }}
                            </p>

                            <hr style="border-color: var(--insignia-border); margin: 1.5rem 0;">

                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: var(--insignia-muted);">Subtotal</span>
                                <span style="color: var(--insignia-white);">₹{{ number_format((float) ($order->total_amount + ($order->coupon_discount ?? 0)), 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: var(--insignia-muted);">Coupon Discount</span>
                                <span style="color: var(--insignia-white);">-₹{{ number_format((float) ($order->coupon_discount ?? 0), 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <strong style="color: var(--insignia-white);">Total</strong>
                                <strong style="color: var(--insignia-gold);">₹{{ number_format((float) $order->total_amount, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@foreach($order->items as $item)
    @php
        $fullDesignPath = $item->design?->design_image_path ?: ($item->final_design_image_path ?? null);
        $logoPath = $item->design?->logo_image_path ?: ($item->final_design_image_path ?? null);
        $fullDesignUrl = $fullDesignPath ? asset('storage/' . $fullDesignPath) : null;
        $logoUrl = $logoPath && $logoPath !== $fullDesignPath ? asset('storage/' . $logoPath) : null;
    @endphp

    @if($fullDesignUrl || $logoUrl)
        <div class="modal fade" id="orderDesignModal{{ $item->id }}" tabindex="-1" aria-labelledby="orderDesignModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0" style="background: #111111;">
                    <div class="modal-header border-0 pb-0" style="background: #111111; color: var(--insignia-white);">
                        <h5 class="modal-title insignia-serif" id="orderDesignModalLabel{{ $item->id }}">{{ $item->product?->name ?? 'Design Preview' }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4" style="background: #111111;">
                        <div class="row g-3">
                            @if($fullDesignUrl)
                                <div class="col-md-8">
                                    <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1.5px; margin-bottom: 0.75rem;">Artwork</div>
                                    <img src="{{ $fullDesignUrl }}" alt="Custom artwork preview" class="img-fluid rounded w-100 border" style="max-height: 76vh; object-fit: contain; background: #f8f9fa;">
                                </div>
                            @endif
                            @if($logoUrl)
                                <div class="col-md-4 d-flex flex-column">
                                    <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1.5px; margin-bottom: 0.75rem;">Uploaded logo</div>
                                    <img src="{{ $logoUrl }}" alt="Uploaded logo preview" class="img-fluid rounded w-100 border mt-auto" style="max-height: 36vh; object-fit: contain; background: #f8f9fa;">
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 1.5px;">Artwork & logo</span>
                            <button type="button" class="btn-insignia-outline btn-sm" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

@endsection
