<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function profile()
    {
        $user = Auth::guard('web')->user();

        if (!$user instanceof User) {
            abort(403);
        }

        $addresses = $user
            ->addresses()
            ->orderByDesc('is_default')
            ->get();

        return view('account.profile', compact('user', 'addresses'));
    }

    public function addresses()
    {
        $user = Auth::guard('web')->user();

        if (!$user instanceof User) {
            abort(403);
        }

        $addresses = $user
            ->addresses()
            ->orderByDesc('is_default')
            ->get();

        return view('account.addresses', compact('addresses'));
    }

    public function orders()
    {
        $user = Auth::guard('web')->user();

        if (!$user instanceof User) {
            abort(403);
        }

        $orders = $user
            ->orders()
            ->with(['items.product'])
            ->latest()
            ->get();

        return view('account.orders', compact('orders'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('account.profile')
            ->with('success', 'Profile updated successfully.');
    }

    public function showOrder(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant', 'items.design']);

        return view('account.order-show', compact('order'));
    }
}
