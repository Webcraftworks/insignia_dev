@extends('admin.layouts.app')

@section('title', 'Coupons')
@section('page-title', 'Coupons')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Coupons</h1>
        <p class="text-secondary mb-0">Manage discount codes for storefront campaigns and promotions.</p>
    </div>

    <a href="{{ route('admin.coupons.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i>
        Add Coupon
    </a>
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
                        <th class="px-4">#</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Min Order</th>
                        <th>Validity</th>
                        <th>Status</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td class="px-4">{{ $coupons->firstItem() + $loop->index }}</td>
                            <td><span class="badge text-bg-light border">{{ $coupon->code }}</span></td>
                            <td>{{ $coupon->type === 'percentage' ? 'Percentage' : 'Fixed' }}</td>
                            <td>
                                @if($coupon->type === 'percentage')
                                    {{ $coupon->value }}%
                                @else
                                    ₹{{ number_format((float) $coupon->value, 2) }}
                                @endif
                            </td>
                            <td>{{ $coupon->minimum_order_amount ? '₹' . number_format((float) $coupon->minimum_order_amount, 2) : '—' }}</td>
                            <td>
                                {{ $coupon->starts_at?->format('d M Y') ?? '—' }}
                                <div class="small text-secondary">to {{ $coupon->expires_at?->format('d M Y') ?? 'No expiry' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $coupon->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end px-4">
                                <div class="btn-group">
                                    <a href="{{ route('admin.coupons.show', $coupon) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete this coupon?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-secondary">
                                <i class="bi bi-ticket-perforated fs-2 d-block mb-2"></i>
                                No coupons found.
                                <div class="mt-3">
                                    <a href="{{ route('admin.coupons.create') }}" class="btn btn-dark btn-sm">Add your first coupon</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($coupons->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $coupons->links() }}
        </div>
    @endif
</div>

@endsection
