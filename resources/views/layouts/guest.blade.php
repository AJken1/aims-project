<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AIMS') }} - Login</title>

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <!-- Custom Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-inter login-page" style="font-weight: 300; min-height: 100vh;">
        <div class="d-flex align-items-center justify-content-center min-vh-100 p-3">
            <div class="w-100" style="max-width: 400px;">
                <!-- Logo/Title -->
                <div class="text-center mb-4">
                    <h1 class="h3 mb-0 text-white" style="font-weight: 300; letter-spacing: -0.025em;">
                        {{ config('app.name', 'AIMS') }}
                    </h1>
                    <p class="small text-white-50 mt-2 mb-0" style="font-weight: 300;">Sign in to your account</p>
                </div>

                <!-- Login Card -->
                <div class="card login-card shadow-lg border-0">
                    <div class="card-body p-5">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap 5 JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
