<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('Профіль користувача') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 leading-relaxed">
            {{ __('Оновіть свої особисті дані та електронну адресу, щоб інформація у системі залишалась актуальною.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Ім’я користувача -->
        <div>
            <x-input-label for="name" :value="__('ПІБ')" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
                placeholder="Введіть прізвище, ім’я та по батькові"
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- Електронна адреса -->
        <div>
            <x-input-label for="email" :value="__('Електронна адреса')" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
                placeholder="Введіть вашу робочу електронну пошту"
            />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-sm text-gray-700">
                        {{ __('Ваша електронна адреса ще не підтверджена.') }}
                        <button
                            form="send-verification"
                            class="underline text-sm text-indigo-600 hover:text-indigo-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                            {{ __('Натисніть тут, щоб повторно надіслати лист підтвердження.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Новий лист із посиланням для підтвердження було надіслано на вашу електронну адресу.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Кнопка збереження -->
        <div class="flex items-center gap-4">
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500">
                {{ __('Зберегти зміни') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    {{ __('Дані успішно оновлено.') }}
                </p>
            @endif
        </div>
    </form>
</section>
