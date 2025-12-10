<x-guest-layout>
    @php
        $allowedDomain = config('app.allowed_domain', env('ALLOWED_DOMAIN', 'chnu.edu.ua'));
    @endphp

    <!-- Статус сесії -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="space-y-6">
        <div class="text-center">
            <h2 class="text-2xl font-semibold text-gray-900">{{ __('Вхід через корпоративну пошту') }}</h2>
            <p class="mt-2 text-sm text-gray-600">
                {{ __('Увійдіть за допомогою Google акаунта, щоб працювати в системі обліку відпусток.') }}
            </p>
{{--            <p class="mt-1 text-xs text-gray-500">--}}
{{--                {{ __('Доступ дозволено лише поштовим адресам з доменом :domain.', ['domain' => '@'.$allowedDomain]) }}--}}
{{--            </p>--}}
            <a href="{{ route('google.redirect') }}"
               class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="h-5 w-5" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6 1.53 7.38 2.82l5.06-4.94C33.46 4.19 29.2 2 24 2 14.58 2 6.68 7.98 3.42 16.09l6.59 5.12C11.5 13.46 17.27 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.73-.15-3.02-.47-4.35H24v8.1h12.85c-.26 2.06-1.68 5.17-4.84 7.26l7.41 5.51c4.36-4.02 6.08-9.94 6.08-16.52z"/>
                    <path fill="#FBBC05" d="M10.01 28.79A14.48 14.48 0 0 1 9.5 24c0-1.66.29-3.27.79-4.79L3.7 14.09A22.052 22.052 0 0 0 2 24c0 3.53.84 6.87 2.31 9.91l6.7-5.12z"/>
                    <path fill="#34A853" d="M24 46c5.64 0 10.39-1.86 13.85-5.06l-7.41-5.51c-2.03 1.37-4.78 2.33-8.44 2.33-6.73 0-12.5-3.96-14.99-9.71l-6.59 5.12C6.68 40.02 14.58 46 24 46z"/>
                </svg>
                {{ __('Увійти через Google') }}
            </a>
        </div>

        <div class="relative">
            <div class="absolute inset-0 flex items-center" aria-hidden="true">
                <div class="w-full border-t border-gray-200"></div>
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-white px-2 text-gray-500">{{ __('Хочете використати парольний вхід?') }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Електронна пошта')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Пароль')" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Запам’ятати мене') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-600 hover:text-indigo-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Забули пароль?') }}
                    </a>
                @endif
            </div>

            <x-primary-button class="w-full justify-center">
                {{ __('Увійти за паролем') }}
            </x-primary-button>
        </form>

        <div class="flex items-center justify-center text-sm text-gray-600">
            <span class="mr-2">{{ __('Не маєте облікового запису?') }}</span>
            <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-900">{{ __('Зареєструватися') }}</a>
        </div>
    </div>
</x-guest-layout>
