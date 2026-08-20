<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', 'active')
            ->with([
                'category',
                'variants',
                'images',
                'reviews' => function ($query) {
                    $query->where('status', 'approved')
                        ->latest();
                },
            ])
            ->firstOrFail();

        return view('product.show', compact('product'));
    }
}
