<section>
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('Оновлення пароля') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 leading-relaxed">
            {{ __('Рекомендуємо використовувати довгий і надійний пароль, який містить великі та малі літери, цифри й спеціальні символи — це допоможе захистити ваш обліковий запис.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- Поточний пароль -->
        <div>
            <x-input-label for="update_password_current_password" :value="__('Поточний пароль')" />
            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
                placeholder="Введіть поточний пароль"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <!-- Новий пароль -->
        <div>
            <x-input-label for="update_password_password" :value="__('Новий пароль')" />
            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                placeholder="Введіть новий пароль"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <!-- Підтвердження пароля -->
        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Підтвердження пароля')" />
            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
                placeholder="Повторіть новий пароль"
            />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Кнопка збереження -->
        <div class="flex items-center gap-4">
            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 focus:ring-indigo-500">
                {{ __('Зберегти зміни') }}
            </x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >
                    {{ __('Пароль успішно оновлено.') }}
                </p>
            @endif
        </div>
    </form>
</section>
