@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page-title', 'Categories')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3 fw-bold mb-1">Categories</h1>

        <p class="text-secondary mb-0">
            Manage product categories and sub-categories.
        </p>
    </div>

    <a
        href="{{ route('admin.categories.create') }}"
        class="btn btn-dark"
    >
        <i class="bi bi-plus-lg me-1"></i>
        Add Category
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

@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show">

        {{ session('error') }}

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
                        <th>Category</th>
                        <th>Slug</th>
                        <th>Parent</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($categories as $category)

                    <tr>

                        <td class="px-4">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $category->name }}
                            </div>

                        </td>

                        <td>

                            <span class="font-monospace text-secondary">
                                {{ $category->slug }}
                            </span>

                        </td>

                        <td>

                            @if($category->parent)

                                <span class="badge text-bg-light">
                                    {{ $category->parent->name }}
                                </span>

                            @else

                                <span class="text-secondary">
                                    Main Category
                                </span>

                            @endif

                        </td>

                        <td>

                            <span class="badge text-bg-light">
                                {{ $category->products_count }}
                            </span>

                        </td>

                        <td>

                            <span class="text-secondary small">
                                {{ $category->created_at?->format('d M Y') }}
                            </span>

                        </td>

                        <td class="text-end px-4">

                            <div class="btn-group">

                                <a
                                    href="{{ route('admin.categories.show', $category) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="View"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a
                                    href="{{ route('admin.categories.edit', $category) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit"
                                >
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.categories.destroy', $category) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');"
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
                            colspan="7"
                            class="text-center py-5 text-secondary"
                        >

                            <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>

                            No categories found.

                            <div class="mt-3">

                                <a
                                    href="{{ route('admin.categories.create') }}"
                                    class="btn btn-dark btn-sm"
                                >
                                    Add your first category
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if($categories->hasPages())

        <div class="card-footer bg-white border-0 p-4">
            {{ $categories->links() }}
        </div>

    @endif

</div>

@endsection
