<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'IBMP') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.47.0/dist/tabler-icons.min.css" rel="stylesheet">

        <style>
            body {
                min-height: 100vh;
                display: flex;
                align-items: center;
                background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-lg border-0">
                        <div class="card-body p-5 text-center">
                            <div class="fs-1 text-primary mb-3"><i class="ti ti-layout-kanban"></i></div>
                            <h1 class="h3 mb-3">{{ config('app.name', 'IBMP') }}</h1>
                            <p class="text-muted mb-4">
                                {{ __('Laravel starter kit with Breeze authentication, role-based access, and an AJAX-powered task dashboard.') }}
                            </p>

                            @if (Route::has('login'))
                                <div class="d-flex gap-2 justify-content-center">
                                    @auth
                                        <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4">
                                            {{ __('Dashboard') }}
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary px-4">
                                            {{ __('Log in') }}
                                        </a>
                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="btn btn-outline-secondary px-4">
                                                {{ __('Register') }}
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
