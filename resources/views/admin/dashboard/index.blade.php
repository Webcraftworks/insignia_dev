@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <div class="page-heading">
        <h1>Dashboard</h1>
        <p>Welcome back, {{ auth()->user()->name }}.</p>
    </div>

    <div class="row g-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="text-secondary small mb-2">
                                Products
                            </div>

                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\Product::count() }}
                            </h3>
                        </div>

                        <div class="bg-light rounded-3 p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="text-secondary small mb-2">
                                Orders
                            </div>

                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\Order::count() }}
                            </h3>
                        </div>

                        <div class="bg-light rounded-3 p-3">
                            <i class="bi bi-cart3 fs-4"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="text-secondary small mb-2">
                                Customers
                            </div>

                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\User::where('role', 'customer')->count() }}
                            </h3>
                        </div>

                        <div class="bg-light rounded-3 p-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-start">

                        <div>
                            <div class="text-secondary small mb-2">
                                Reviews Pending
                            </div>

                            <h3 class="fw-bold mb-0">
                                {{ \App\Models\Review::where('status', 'pending')->count() }}
                            </h3>
                        </div>

                        <div class="bg-light rounded-3 p-3">
                            <i class="bi bi-star fs-4"></i>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="row g-4 mt-1">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="mb-1 fw-semibold">
                        Recent Orders
                    </h5>

                    <p class="text-secondary small mb-0">
                        Latest orders placed on the platform
                    </p>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Order</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse(
                                    \App\Models\Order::with('user')
                                        ->latest()
                                        ->take(5)
                                        ->get()
                                    as $order
                                )

                                    <tr>

                                        <td class="px-4 fw-semibold">
                                            {{ $order->order_number }}
                                        </td>

                                        <td>
                                            {{ $order->user?->name ?? 'N/A' }}
                                        </td>

                                        <td>
                                            ₹{{ number_format($order->total_amount, 2) }}
                                        </td>

                                        <td>
                                            <span class="badge text-bg-light">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td
                                            colspan="4"
                                            class="text-center text-secondary py-5"
                                        >
                                            No orders found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="mb-1 fw-semibold">
                        Quick Overview
                    </h5>

                    <p class="text-secondary small mb-0">
                        Platform content summary
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Categories</span>
                        <strong>{{ \App\Models\Category::count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Designs</span>
                        <strong>{{ \App\Models\Design::count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Bulk Quotes</span>
                        <strong>{{ \App\Models\BulkQuote::count() }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3">
                        <span class="text-secondary">Blog Posts</span>
                        <strong>{{ \App\Models\BlogPost::count() }}</strong>
                    </div>

                </div>
            </div>

        </div>

    </div>

@endsection
