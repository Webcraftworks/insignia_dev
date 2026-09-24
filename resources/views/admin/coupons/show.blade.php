@extends('admin.layouts.app')

@section('title', 'Coupon Details')
@section('page-title', 'Coupon Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Coupon Details</h1>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-dark">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Code</div>
                <div class="fs-5 fw-semibold">{{ $coupon->code }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Status</div>
                <span class="badge {{ $coupon->is_active ? 'text-bg-success' : 'text-bg-secondary' }} px-3 py-2">
                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div class="col-md-3">
                <div class="text-secondary small text-uppercase mb-2">Type</div>
                <div class="fs-6">{{ $coupon->type === 'percentage' ? 'Percentage' : 'Fixed' }}</div>
            </div>

            <div class="col-md-3">
                <div class="text-secondary small text-uppercase mb-2">Value</div>
                <div class="fs-6">
                    @if($coupon->type === 'percentage')
                        {{ $coupon->value }}%
                    @else
                        ₹{{ number_format((float) $coupon->value, 2) }}
                    @endif
                </div>
            </div>

            <div class="col-md-3">
                <div class="text-secondary small text-uppercase mb-2">Min Order</div>
                <div class="fs-6">{{ $coupon->minimum_order_amount ? '₹' . number_format((float) $coupon->minimum_order_amount, 2) : '—' }}</div>
            </div>

            <div class="col-md-3">
                <div class="text-secondary small text-uppercase mb-2">Usage Limit</div>
                <div class="fs-6">{{ $coupon->usage_limit ?? 'Unlimited' }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Starts At</div>
                <div class="fs-6">{{ $coupon->starts_at?->format('d M Y') ?? '—' }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Expires At</div>
                <div class="fs-6">{{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Used Count</div>
                <div class="fs-6">{{ $coupon->used_count }}</div>
            </div>

            <div class="col-md-6">
                <div class="text-secondary small text-uppercase mb-2">Created</div>
                <div class="fs-6">{{ $coupon->created_at?->format('d M Y, h:i A') }}</div>
            </div>
        </div>
    </div>
</div>

@endsection
