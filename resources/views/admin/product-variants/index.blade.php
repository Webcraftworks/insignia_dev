@extends('admin.layouts.app')

@section('title', 'Product Variants')
@section('page-title', 'Product Variants')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Product Variants</h1>
        <p class="text-secondary mb-0">
            Manage product sizes, colors, SKUs and stock.
        </p>
    </div>

    <a
        href="{{ route('admin.product-variants.create') }}"
        class="btn btn-dark"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Add Variant
    </a>

</div>

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>
    </div>

@endif

<div class="card border-0 shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th class="px-4">#</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($variants as $variant)

                    <tr>

                        <td class="px-4">
                            {{ $variants->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $variant->product?->name ?? '—' }}
                            </div>
                        </td>

                        <td>
                            <span class="font-monospace">
                                {{ $variant->sku }}
                            </span>
                        </td>

                        <td>
                            {{ $variant->size ?: '—' }}
                        </td>

                        <td>
                            {{ $variant->color ?: '—' }}
                        </td>

                        <td>

                            @if($variant->stock_quantity > 0)

                                <span class="badge text-bg-success">
                                    {{ $variant->stock_quantity }}
                                </span>

                            @else

                                <span class="badge text-bg-danger">
                                    Out of Stock
                                </span>

                            @endif

                        </td>

                        <td>

                            @if($variant->price_override !== null)

                                ₹{{ number_format($variant->price_override, 2) }}

                            @else

                                <span class="text-secondary">
                                    Base Price
                                </span>

                            @endif

                        </td>

                        <td class="text-end px-4">

                            <div class="btn-group">

                                <a
                                    href="{{ route('admin.product-variants.show', $variant) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="View"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a
                                    href="{{ route('admin.product-variants.edit', $variant) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.product-variants.destroy', $variant) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this variant?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Delete"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center py-5 text-secondary"
                        >

                            <i class="bi bi-layers fs-2 d-block mb-2"></i>

                            No product variants found.

                            <div class="mt-3">

                                <a
                                    href="{{ route('admin.product-variants.create') }}"
                                    class="btn btn-dark btn-sm"
                                >
                                    Add your first variant
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($variants->hasPages())

        <div class="card-footer bg-white border-0 p-4">
            {{ $variants->links() }}
        </div>

    @endif

</div>

@endsection
