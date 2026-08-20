<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    public function index(): View
    {
        $variants = ProductVariant::with('product')
            ->latest()
            ->paginate(15);

        return view('admin.product-variants.index', compact('variants'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get();

        return view(
            'admin.product-variants.create',
            compact('products')
        );
    }

    public function store(ProductVariantRequest $request): RedirectResponse
    {
        ProductVariant::create($request->validated());

        return redirect()
            ->route('admin.product-variants.index')
            ->with('success', 'Product variant created successfully.');
    }

    public function show(ProductVariant $productVariant): View
    {
        $productVariant->load('product');

        return view(
            'admin.product-variants.show',
            compact('productVariant')
        );
    }

    public function edit(ProductVariant $productVariant): View
    {
        $products = Product::orderBy('name')->get();

        return view(
            'admin.product-variants.edit',
            compact('productVariant', 'products')
        );
    }

    public function update(
        ProductVariantRequest $request,
        ProductVariant $productVariant
    ): RedirectResponse {
        $productVariant->update($request->validated());

        return redirect()
            ->route('admin.product-variants.index')
            ->with('success', 'Product variant updated successfully.');
    }

    public function destroy(ProductVariant $productVariant): RedirectResponse
    {
        $productVariant->delete();

        return redirect()
            ->route('admin.product-variants.index')
            ->with('success', 'Product variant deleted successfully.');
    }
}
