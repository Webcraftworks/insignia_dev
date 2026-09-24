@extends('admin.layouts.app')

@section('title', 'Order Details')
@section('page-title', 'Order Details')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h1 class="h3 fw-bold mb-1">{{ $order->order_number }}</h1>
        <p class="text-secondary mb-0">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Back to Orders</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="mb-0 fw-semibold">Order Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Product</th>
                                <th>Variant</th>
                                <th>Qty</th>
                                <th>Design</th>
                                <th>Unit Price</th>
                                <th class="text-end px-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                @php
                                    $productImagePath = $item->product?->images?->first()?->image_path ?? null;
                                    $fullDesignPath = $item->design?->design_image_path ?: ($item->final_design_image_path ?? null);
                                    $logoPath = $item->design?->logo_image_path ?: ($item->final_design_image_path ?? null);
                                    $productImageUrl = $productImagePath ? asset('storage/' . $productImagePath) : null;
                                    $fullDesignUrl = $fullDesignPath ? asset('storage/' . $fullDesignPath) : null;
                                    $logoUrl = $logoPath && $logoPath !== $fullDesignPath ? asset('storage/' . $logoPath) : null;
                                @endphp
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($productImageUrl)
                                                <img src="{{ $productImageUrl }}" alt="Product image" class="img-fluid rounded border" style="width: 56px; height: 56px; object-fit: cover;">
                                            @endif
                                            <div class="d-flex flex-column gap-2">
                                                <span>{{ $item->product?->name ?? 'Product' }}</span>
                                                @if($fullDesignUrl || $logoUrl)
                                                    <div class="d-flex flex-wrap gap-2">
                                                        @if($fullDesignUrl)
                                                            <img
                                                                src="{{ $fullDesignUrl }}"
                                                                alt="Custom design preview"
                                                                class="img-fluid rounded border"
                                                                style="width: 90px; height: 90px; object-fit: cover;"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#designModal{{ $item->id }}"
                                                                role="button"
                                                            >
                                                        @endif
                                                        @if($logoUrl)
                                                            <img
                                                                src="{{ $logoUrl }}"
                                                                alt="Uploaded logo"
                                                                class="img-fluid rounded border"
                                                                style="width: 90px; height: 90px; object-fit: cover;"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#designModal{{ $item->id }}"
                                                                role="button"
                                                            >
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $item->variant?->size ?? '—' }} {{ $item->variant?->color ?? '' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>
                                        @if($fullDesignUrl || $logoUrl)
                                            <div class="d-flex flex-column gap-2">
                                                <span class="badge text-bg-light border">Artwork + Logo</span>
                                                <button type="button" class="btn btn-outline-dark btn-sm w-auto" data-bs-toggle="modal" data-bs-target="#designModal{{ $item->id }}">
                                                    View Both
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-secondary">No design</span>
                                        @endif
                                    </td>
                                    <td>₹{{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="text-end px-4 fw-semibold">₹{{ number_format((float) ($item->unit_price * $item->quantity), 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="mb-0 fw-semibold">Shipping Address</h5>
            </div>
            <div class="card-body p-4">
                @if($order->shipping_address)
                    <p class="mb-0 text-dark">{{ $order->shipping_address }}</p>
                @else
                    <p class="mb-0 text-secondary">No shipping address saved.</p>
                @endif
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="mb-0 fw-semibold">Order Summary</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Customer</span>
                    <strong>{{ $order->user?->name ?? 'N/A' }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Email</span>
                    <span>{{ $order->user?->email ?? 'N/A' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Status</span>
                    <span class="badge text-bg-light border">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Payment Method</span>
                    <span>{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Payment</span>
                    <span>{{ $order->payment_status === 'partially_paid' ? 'Partially Paid' : ucfirst(str_replace('_', ' ', $order->payment_status)) }}</span>
                </div>
                @if($order->payment_method === 'cod')
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Advance Paid</span>
                        <span>₹{{ number_format((float) ($order->advance_amount ?? 0), 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Remaining Due</span>
                        <span>₹{{ number_format((float) ($order->remaining_amount ?? max(0, (float) $order->total_amount - (float) ($order->advance_amount ?? 0))), 2) }}</span>
                    </div>
                @else
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Paid Amount</span>
                        <span>₹{{ number_format((float) $order->total_amount, 2) }}</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Coupon</span>
                    <span>{{ $order->coupon_code ?: '—' }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Discount</span>
                    <span>₹{{ number_format((float) ($order->coupon_discount ?? 0), 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>₹{{ number_format((float) $order->total_amount, 2) }}</strong>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 p-4">
                <h5 class="mb-0 fw-semibold">Update Status</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['pending', 'confirmed', 'in_production', 'shipped', 'delivered'] as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $status)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Save Status</button>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach($order->items as $item)
    @php
        $fullDesignPath = $item->design?->design_image_path ?: ($item->final_design_image_path ?? null);
        $logoPath = $item->design?->logo_image_path ?: ($item->final_design_image_path ?? null);
        $fullDesignUrl = $fullDesignPath ? asset('storage/' . $fullDesignPath) : null;
        $logoUrl = $logoPath && $logoPath !== $fullDesignPath ? asset('storage/' . $logoPath) : null;
    @endphp

    @if($fullDesignUrl || $logoUrl)
        <div class="modal fade" id="designModal{{ $item->id }}" tabindex="-1" aria-labelledby="designModalLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-semibold" id="designModalLabel{{ $item->id }}">{{ $item->product?->name ?? 'Design Preview' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="row g-3">
                            @if($fullDesignUrl)
                                <div class="col-md-8">
                                    <div class="small text-secondary mb-2">Custom artwork / mockup</div>
                                    <img src="{{ $fullDesignUrl }}" alt="Custom artwork preview" class="img-fluid rounded w-100 border" style="max-height: 76vh; object-fit: contain; background: #f8f9fa;">
                                </div>
                            @endif
                            @if($logoUrl)
                                <div class="col-md-4 d-flex flex-column">
                                    <div class="small text-secondary mb-2">Uploaded logo</div>
                                    <img src="{{ $logoUrl }}" alt="Uploaded logo preview" class="img-fluid rounded w-100 border mt-auto" style="max-height: 36vh; object-fit: contain; background: #f8f9fa;">
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="small text-secondary">Artwork and logo</span>
                            <button type="button" class="btn btn-sm btn-outline-dark" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endforeach

@endsection
