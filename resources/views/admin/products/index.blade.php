@extends('admin.layouts.app')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Products</h1>
        <p class="text-secondary mb-0">
            Manage your merchandise products.
        </p>
    </div>

    <a
        href="{{ route('admin.products.create') }}"
        class="btn btn-dark"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Add Product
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
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($products as $product)

                    <tr>

                        <td class="px-4">
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $product->name }}
                            </div>

                            <small class="text-secondary">
                                {{ $product->slug }}
                            </small>
                        </td>

                        <td>
                            {{ $product->category?->name ?? '—' }}
                        </td>

                        <td>
                            ₹{{ number_format($product->base_price, 2) }}
                        </td>

                        <td>

                            @if($product->status === 'active')

                                <span class="badge text-bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge text-bg-secondary">
                                    Inactive
                                </span>

                            @endif

                        </td>

                        <td class="text-end px-4">

                            <div class="btn-group">

                                <a
                                    href="{{ route('admin.products.show', $product) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="View"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a
                                    href="{{ route('admin.products.edit', $product) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.products.destroy', $product) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this product?');"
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
                            colspan="6"
                            class="text-center py-5 text-secondary"
                        >
                            <i class="bi bi-box-seam fs-2 d-block mb-2"></i>

                            No products found.

                            <div class="mt-3">
                                <a
                                    href="{{ route('admin.products.create') }}"
                                    class="btn btn-dark btn-sm"
                                >
                                    Add your first product
                                </a>
                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($products->hasPages())

        <div class="card-footer bg-white border-0 p-4">
            {{ $products->links() }}
        </div>

    @endif

</div>

@endsection
