<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RecentProject;
use Illuminate\Support\Facades\Schema;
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
                        ->where('type', 'product_review')
                        ->latest();
                },
            ])
            ->firstOrFail();

        $recentProjectsQuery = RecentProject::query()
            ->where('status', 'published');

        if (Schema::hasTable('recent_project_media')) {
            $recentProjectsQuery->with('media');
        }

        $recentProjects = $recentProjectsQuery
            ->latest()
            ->take(4)
            ->get();

        return view('product.show', compact('product', 'recentProjects'));
    }
}
