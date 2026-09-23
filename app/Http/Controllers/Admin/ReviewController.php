<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::query()
            ->with(['user', 'product'])
            ->latest()
            ->paginate(15);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();

        return view('admin.reviews.create', compact('products', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:product_review,testimonial'],
            'product_id' => ['nullable', 'exists:products,id'],
            'user_id' => ['required', 'exists:users,id'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:2000'],
            'status' => ['required', 'in:approved,pending,rejected'],
        ]);

        if ($validated['type'] === 'testimonial') {
            $request->validate([
                'company_name' => ['required', 'string', 'max:255'],
            ]);
        } else {
            $request->validate([
                'product_id' => ['required', 'exists:products,id'],
            ]);
        }

        Review::create($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review added successfully.');
    }

    public function approve(Review $review): RedirectResponse
    {
        $review->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review approved successfully.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $review->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review rejected successfully.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }
}
