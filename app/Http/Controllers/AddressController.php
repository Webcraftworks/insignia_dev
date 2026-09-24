<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address_line' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'digits:6'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        if (!$user instanceof User) {
            abort(403);
        }

        if ($request->boolean('is_default')) {
            $user->addresses()->update(['is_default' => false]);
        }

        $address = $user->addresses()->create([
            'address_line' => $validated['address_line'],
            'city' => $validated['city'],
            'state' => $validated['state'],
            'pincode' => $validated['pincode'],
            'is_default' => $request->boolean('is_default'),
        ]);

        return redirect()
            ->route('account.addresses')
            ->with('success', 'Address saved successfully.');
    }

    public function setDefault(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()
            ->route('account.addresses')
            ->with('success', 'Primary address updated.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return redirect()
            ->route('account.addresses')
            ->with('success', 'Address removed successfully.');
    }
}
