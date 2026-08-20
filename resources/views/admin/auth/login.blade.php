<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Admin Login - INSIGNIA</title>

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f5f7fb;
            font-family:
                Inter,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        .admin-login-page {
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px 15px;
        }

        .admin-login-card {
            width: 100%;
            max-width: 420px;

            padding: 40px;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 10px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .06);
        }

        .admin-login-logo {
            color: #111827;

            font-size: 26px;
            font-weight: 700;

            letter-spacing: 3px;

            text-align: center;
        }

        .admin-login-subtitle {
            margin-top: 5px;

            color: #9ca3af;

            font-size: 9px;
            font-weight: 600;

            letter-spacing: 2px;

            text-align: center;
        }

        .admin-login-title {
            margin-top: 30px;
            margin-bottom: 6px;

            color: #111827;

            font-size: 24px;
            font-weight: 700;
        }

        .admin-login-text {
            margin-bottom: 25px;

            color: #6b7280;

            font-size: 13px;
        }

        .form-label {
            color: #111827;

            font-size: 13px;
            font-weight: 600;
        }

        .form-control {
            height: 46px;

            border-color: #d1d5db;

            font-size: 13px;
        }

        .form-control:focus {
            border-color: #111827;

            box-shadow:
                0 0 0 3px rgba(17, 24, 39, .08);
        }

        .admin-login-btn {
            height: 46px;

            background: #111827;

            border-color: #111827;

            font-size: 13px;
            font-weight: 600;
        }

        .admin-login-btn:hover {
            background: #1f2937;

            border-color: #1f2937;
        }

        .admin-login-error {
            margin-bottom: 20px;

            padding: 12px 14px;

            background: #fef2f2;

            border: 1px solid #fecaca;

            border-radius: 6px;

            color: #b91c1c;

            font-size: 13px;
        }

    </style>

</head>

<body>

<div class="admin-login-page">

    <div class="admin-login-card">

        <div class="admin-login-logo">
            INSIGNIA
        </div>

        <div class="admin-login-subtitle">
            ADMINISTRATION PANEL
        </div>


        <h1 class="admin-login-title">
            Admin Login
        </h1>

        <p class="admin-login-text">
            Sign in to access your administration panel.
        </p>


        @if($errors->any())

            <div class="admin-login-error">
                {{ $errors->first() }}
            </div>

        @endif


        <form
            method="POST"
            action="{{ route('admin.login.submit') }}"
        >

            @csrf


            <div class="mb-3">

                <label
                    for="email"
                    class="form-label"
                >
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Enter email address"
                    autocomplete="email"
                    required
                    autofocus
                >

            </div>


            <div class="mb-3">

                <label
                    for="password"
                    class="form-label"
                >
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <div class="form-check mb-4">

                <input
                    type="checkbox"
                    class="form-check-input"
                    id="remember"
                    name="remember"
                    value="1"
                >

                <label
                    class="form-check-label"
                    for="remember"
                >
                    Remember me
                </label>

            </div>


            <button
                type="submit"
                class="btn btn-dark w-100 admin-login-btn"
            >
                Sign In
                <i class="bi bi-arrow-right ms-1"></i>
            </button>

        </form>

    </div>

</div>

</body>

</html>