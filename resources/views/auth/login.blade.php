<x-guest-layout>
    <x-slot name="tabs">
        <a class="auth-tab" href="{{ route('login') }}" aria-current="page">{{ __('Log in') }}</a>
        @if (Route::has('register'))
            <a class="auth-tab" href="{{ route('register') }}">{{ __('Register') }}</a>
        @endif
    </x-slot>

    <h1 class="auth-title">{{ __('Welcome back') }}</h1>
    <p class="auth-sub">{{ __('Use your Alpha work account') }}</p>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" data-page-loader="{{ __('Opening your workspace') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                placeholder="name@alpha.lk"
                :class="$errors->has('email') ? 'has-error' : ''"
                :aria-invalid="$errors->has('email') ? 'true' : 'false'" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <div class="password-field">
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password"
                    :class="$errors->has('password') ? 'has-error' : ''"
                    :aria-invalid="$errors->has('password') ? 'true' : 'false'" />
                <button type="button" class="password-toggle" data-toggle-password="password" aria-controls="password" aria-label="{{ __('Show password') }}">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <div class="form-check mb-0">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label" for="remember_me">{{ __('Remember me') }}</label>
            </div>

            @if (Route::has('password.request'))
                <a class="auth-link" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
        </div>

        <x-primary-button class="w-100" data-loading="{{ __('Signing in') }}">
            {{ __('Log in') }}
        </x-primary-button>
    </form>
</x-guest-layout>
