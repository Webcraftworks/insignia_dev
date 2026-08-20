<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductImageRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductImageController extends Controller
{
    public function index(): View
    {
        $images = ProductImage::with('product')
            ->latest()
            ->paginate(15);

        return view('admin.product-images.index', compact('images'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get();

        return view(
            'admin.product-images.create',
            compact('products')
        );
    }

    public function store(ProductImageRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $request
                ->file('image')
                ->store('products/images', 'public');
        }

        unset($data['image']);

        $data['is_mockup_base'] = $request->boolean('is_mockup_base');

        ProductImage::create($data);

        return redirect()
            ->route('admin.product-images.index')
            ->with('success', 'Product image uploaded successfully.');
    }

    public function show(ProductImage $productImage): View
    {
        $productImage->load('product');

        return view(
            'admin.product-images.show',
            compact('productImage')
        );
    }

    public function edit(ProductImage $productImage): View
    {
        $products = Product::orderBy('name')->get();

        return view(
            'admin.product-images.edit',
            compact('productImage', 'products')
        );
    }

    public function update(
        ProductImageRequest $request,
        ProductImage $productImage
    ): RedirectResponse {
        $data = $request->validated();

        if ($request->hasFile('image')) {

            if (
                $productImage->image_path &&
                Storage::disk('public')->exists($productImage->image_path)
            ) {
                Storage::disk('public')->delete(
                    $productImage->image_path
                );
            }

            $data['image_path'] = $request
                ->file('image')
                ->store('products/images', 'public');
        }

        unset($data['image']);

        $data['is_mockup_base'] = $request->boolean('is_mockup_base');

        $productImage->update($data);

        return redirect()
            ->route('admin.product-images.index')
            ->with('success', 'Product image updated successfully.');
    }

    public function destroy(ProductImage $productImage): RedirectResponse
    {
        if (
            $productImage->image_path &&
            Storage::disk('public')->exists($productImage->image_path)
        ) {
            Storage::disk('public')->delete(
                $productImage->image_path
            );
        }

        $productImage->delete();

        return redirect()
            ->route('admin.product-images.index')
            ->with('success', 'Product image deleted successfully.');
    }
}
