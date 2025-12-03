<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - AeroMarket</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #000;
        }
        .login-image-side {
            /* PERBAIKAN: Mengubah .jpg menjadi .png agar cocok dengan file Anda */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('{{ asset('images/login_bg.png') }}');
            background-size: cover;
            background-position: center;
        }
        .form-container {
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body class="antialiased text-white">

    <main class="d-md-flex min-vh-100">

        <div class="col-md-7 col-lg-8 login-image-side d-none d-md-block"></div>

        <div class="col-md-5 col-lg-4 d-flex align-items-center justify-content-center bg-black">
            <div class="form-container p-4 p-md-5">
                <div class="text-center text-md-start mb-5">
                    <a href="/" class="navbar-brand fw-bold fs-3">✈️ AeroMarket</a>
                    <h2 class="mt-4">Welcome Back</h2>
                    <p class="text-muted">Log in to access your dashboard.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success mb-4" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input id="email" type="email" class="form-control form-control-lg bg-dark border-secondary text-white" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                        @error('email')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control form-control-lg bg-dark border-secondary text-white" name="password" required autocomplete="current-password" />
                         @error('password')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                            <label class="form-check-label" for="remember_me">
                                Remember me
                            </label>
                        </div>
                        @if (Route::has('password.request'))
                            <a class="text-decoration-none" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Log In
                        </button>
                    </div>
                </form>

                <p class="mt-4 text-center text-muted">Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
