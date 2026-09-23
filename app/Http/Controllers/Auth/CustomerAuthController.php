<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }


    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'string',
            ],
        ]);


        if (!Auth::guard('web')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }


        $request->session()->regenerate();
        $request->session()->put('url.intended', route('home'));


        return redirect()->intended(route('home'));
    }


    public function showRegister(): View
    {
        return view('auth.register');
    }


    public function register(
        Request $request
    ): RedirectResponse {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

        ]);


        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make(
                $validated['password']
            ),

        ]);


        Auth::guard('web')->login($user);

        $savedDesigns = $request->session()->get(
            'saved_designs',
            []
        );

        if (!empty($savedDesigns)) {

            \App\Models\Design::whereNull('user_id')
                ->whereIn('id', $savedDesigns)
                ->update([
                    'user_id' => $user->id,
                ]);

            $request->session()->forget('saved_designs');
        }

        $request->session()->regenerate();


        return redirect()->route('home');
    }


    public function logout(
        Request $request
    ): RedirectResponse {

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect()->route('home');
    }
}
