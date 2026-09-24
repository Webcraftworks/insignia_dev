@extends('admin.layouts.app')

@section('title', 'Orders')
@section('page-title', 'Orders')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Orders</h1>
        <p class="text-secondary mb-0">Track customer purchases, payment status, and fulfillment updates.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Order</th>
                        <th>Customer</th>
                        <th>Artwork</th>
                        <th>Total</th>
                        <th>Advance</th>
                        <th>Remaining</th>
                        <th>Coupon</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $productImagePath = $firstItem?->product?->images?->first()?->image_path ?? null;
                            $fullDesignPath = $firstItem?->design?->design_image_path ?: ($firstItem?->final_design_image_path ?? null);
                            $logoPath = $firstItem?->design?->logo_image_path ?: ($firstItem?->final_design_image_path ?? null);
                            $productImageUrl = $productImagePath ? asset('storage/' . $productImagePath) : null;
                            $fullDesignUrl = $fullDesignPath ? asset('storage/' . $fullDesignPath) : null;
                            $logoUrl = $logoPath && $logoPath !== $fullDesignPath ? asset('storage/' . $logoPath) : null;
                        @endphp
                        @php
                            $advanceValue = (float) ($order->advance_amount ?? 0);
                            $remainingValue = (float) ($order->remaining_amount ?? max(0, (float) $order->total_amount - $advanceValue));
                        @endphp
                        <tr>
                            <td class="px-4 fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->user?->name ?? 'N/A' }}</td>
                            <td>
                                @if($productImageUrl || $fullDesignUrl || $logoUrl)
                                    <div class="d-flex gap-2 align-items-center flex-wrap">
                                        @if($productImageUrl)
                                            <img src="{{ $productImageUrl }}" alt="Product" class="img-fluid rounded border" style="width: 42px; height: 42px; object-fit: cover;">
                                        @endif
                                        @if($fullDesignUrl)
                                            <img src="{{ $fullDesignUrl }}" alt="Artwork" class="img-fluid rounded border" style="width: 42px; height: 42px; object-fit: cover;">
                                        @endif
                                        @if($logoUrl)
                                            <img src="{{ $logoUrl }}" alt="Logo" class="img-fluid rounded border" style="width: 42px; height: 42px; object-fit: cover;">
                                        @endif
                                    </div>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>₹{{ number_format((float) $order->total_amount, 2) }}</td>
                            <td>
                                @if($order->payment_method === 'cod')
                                    <span class="text-secondary">₹{{ number_format($advanceValue, 2) }}</span>
                                @else
                                    <span class="text-secondary">₹{{ number_format((float) $order->total_amount, 2) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($order->payment_method === 'cod')
                                    <span class="text-secondary">₹{{ number_format($remainingValue, 2) }}</span>
                                @else
                                    <span class="text-secondary">₹0.00</span>
                                @endif
                            </td>
                            <td>
                                @if($order->coupon_code)
                                    <span class="badge text-bg-light border">{{ $order->coupon_code }}</span>
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge text-bg-light border">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $order->payment_status === 'partially_paid' ? 'Partially Paid' : ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-secondary">
                                <i class="bi bi-cart3 fs-2 d-block mb-2"></i>
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
