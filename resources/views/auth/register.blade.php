<x-guest-layout>
    <x-slot name="tabs">
        <a class="auth-tab" href="{{ route('login') }}">{{ __('Log in') }}</a>
        @if (Route::has('register'))
            <a class="auth-tab" href="{{ route('register') }}" aria-current="page">{{ __('Register') }}</a>
        @endif
    </x-slot>

    <h1 class="auth-title">{{ __('Create your account') }}</h1>
    <p class="auth-sub">{{ __('Get access to IBMP') }}</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="name" :value="__('Full name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                :class="$errors->has('name') ? 'has-error' : ''"
                :aria-invalid="$errors->has('name') ? 'true' : 'false'" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" :value="__('Work email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                placeholder="name@alpha.lk"
                :class="$errors->has('email') ? 'has-error' : ''"
                :aria-invalid="$errors->has('email') ? 'true' : 'false'" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-row">
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <div class="password-field">
                    <x-text-input id="password" type="password" name="password" required autocomplete="new-password"
                        :class="$errors->has('password') ? 'has-error' : ''"
                        :aria-invalid="$errors->has('password') ? 'true' : 'false'" />
                    <button type="button" class="password-toggle" data-toggle-password="password" aria-controls="password" aria-label="{{ __('Show password') }}">
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm')" />
                <div class="password-field">
                    <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        :class="$errors->has('password_confirmation') ? 'has-error' : ''"
                        :aria-invalid="$errors->has('password_confirmation') ? 'true' : 'false'" />
                    <button type="button" class="password-toggle" data-toggle-password="password_confirmation" aria-controls="password_confirmation" aria-label="{{ __('Show password') }}">
                        <i class="ti ti-eye" aria-hidden="true"></i>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>
        </div>

        <p class="auth-help mb-4">{{ __('At least 8 characters') }}</p>

        <x-primary-button class="w-100" data-loading="{{ __('Creating account') }}">
            {{ __('Create account') }}
        </x-primary-button>
    </form>
</x-guest-layout>
