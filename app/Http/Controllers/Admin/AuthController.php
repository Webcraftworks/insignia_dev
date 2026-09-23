<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }


    public function login(
        Request $request
    ): RedirectResponse {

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


        if (!Auth::guard('admin')->attempt(
            [
                'email' =>
                    $credentials['email'],

                'password' =>
                    $credentials['password'],

                'status' => true,
            ],
            $request->boolean('remember')
        )) {

            throw ValidationException::withMessages([
                'email' =>
                    'Invalid admin credentials.',
            ]);
        }


        $request->session()->regenerate();
        $request->session()->put('url.intended', route('admin.dashboard'));


        return redirect()->intended(route('admin.dashboard'));
    }


    public function logout(
        Request $request
    ): RedirectResponse {

        Auth::guard('admin')->logout();

        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login');
    }
}
