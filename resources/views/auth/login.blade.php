@extends('layouts.app')

@section('title', 'Login — INSIGNIA')

@section('content')

<section
    class="insignia-section insignia-section-dark"
    style="min-height: 75vh;"
>
    <div class="container">

        <div
            class="auth-wrapper"
        >

            <div class="auth-heading text-center">

                <span class="auth-eyebrow">
                    Welcome Back
                </span>

                <h1 class="insignia-serif">
                    Sign In
                </h1>

                <p>
                    Sign in to continue your INSIGNIA journey.
                </p>

            </div>


            <div class="insignia-card auth-card">

                @if($errors->any())

                    <div class="auth-error">

                        {{ $errors->first() }}

                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('login.submit') }}"
                >

                    @csrf


                    {{-- Email --}}
                    <div class="auth-field">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>


                    {{-- Password --}}
                    <div class="auth-field">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >

                    </div>


                    {{-- Remember --}}
                    <div class="auth-remember">

                        <label>

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                            >

                            <span>
                                Remember me
                            </span>

                        </label>

                    </div>


                    <button
                        type="submit"
                        class="btn-insignia w-100 auth-button"
                    >
                        Sign In →
                    </button>

                </form>


                <div class="auth-footer">

                    <span>
                        Don't have an account?
                    </span>

                    <a href="{{ route('register') }}">
                        Create Account
                    </a>

                </div>

            </div>

        </div>

    </div>
</section>


<style>

    .auth-wrapper {
        width: 100%;
        max-width: 480px;
        margin: 0 auto;
    }


    .auth-heading {
        margin-bottom: 35px;
    }


    .auth-eyebrow {
        display: block;

        color: var(--insignia-gold);

        font-size: 11px;
        font-weight: 600;

        letter-spacing: 3px;

        text-transform: uppercase;

        margin-bottom: 10px;
    }


    .auth-heading h1 {
        color: var(--insignia-white);

        font-size: 48px;

        margin-bottom: 10px;
    }


    .auth-heading p {
        color: var(--insignia-muted);

        font-size: 14px;

        margin: 0;
    }


    .auth-card {
        padding: 32px;
    }


    .auth-field {
        margin-bottom: 22px;
    }


    .auth-field label {
        display: block;

        color: var(--insignia-white);

        font-size: 13px;

        margin-bottom: 8px;
    }


    .auth-field input {
        width: 100%;

        height: 48px;

        padding: 0 14px;

        background: #151a22;

        border: 1px solid var(--insignia-border);

        color: var(--insignia-white);

        outline: none;

        transition: border-color 0.2s ease;
    }


    .auth-field input:focus {
        border-color: var(--insignia-gold);
    }


    .auth-field input::placeholder {
        color: #69717d;
    }


    .auth-remember {
        margin-bottom: 24px;
    }


    .auth-remember label {
        display: flex;

        align-items: center;

        gap: 8px;

        color: var(--insignia-muted);

        font-size: 13px;

        cursor: pointer;
    }


    .auth-remember input {
        accent-color: var(--insignia-gold);
    }


    .auth-button {
        min-height: 48px;
    }


    .auth-footer {
        margin-top: 24px;

        padding-top: 22px;

        border-top: 1px solid var(--insignia-border);

        text-align: center;

        color: var(--insignia-muted);

        font-size: 13px;
    }


    .auth-footer a {
        margin-left: 5px;

        color: var(--insignia-gold);

        text-decoration: none;
    }


    .auth-footer a:hover {
        text-decoration: underline;
    }


    .auth-error {
        padding: 12px 14px;

        margin-bottom: 22px;

        background: #241719;

        border: 1px solid #713b3f;

        color: #e5aaaa;

        font-size: 13px;
    }


    @media (max-width: 576px) {

        .auth-heading h1 {
            font-size: 38px;
        }

        .auth-card {
            padding: 24px;
        }

    }

</style>

@endsection