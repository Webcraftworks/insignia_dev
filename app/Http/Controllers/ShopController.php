<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();

        $products = Product::query()
            ->where('status', 'active')
            ->with([
                'category',
                'images' => function ($query) {
                    $query->orderByDesc('is_mockup_base');
                },
            ])
            ->latest()
            ->paginate(12);

        return view('shop.index', compact(
            'categories',
            'products'
        ));
    }

    public function category(Category $category): View
    {
        $categories = Category::orderBy('name')->get();

        $products = Product::query()
            ->where('status', 'active')
            ->where('category_id', $category->id)
            ->with([
                'category',
                'images' => function ($query) {
                    $query->orderByDesc('is_mockup_base');
                },
            ])
            ->latest()
            ->paginate(12);

        return view('shop.index', compact(
            'categories',
            'products',
            'category'
        ));
    }
}
