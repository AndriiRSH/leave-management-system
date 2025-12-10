<section class="space-y-6">
    <header>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('Видалення облікового запису') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 leading-relaxed">
            {{ __('Після видалення вашого облікового запису всі особисті дані, пов’язані заявки та записи будуть остаточно видалені. Перед тим як продовжити, радимо зберегти інформацію, яку ви бажаєте залишити.') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        {{ __('Видалити обліковий запис') }}
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-gray-900">
                {{ __('Ви впевнені, що хочете видалити обліковий запис?') }}
            </h2>

            <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                {{ __('Після підтвердження ваш обліковий запис і всі пов’язані з ним дані буде остаточно видалено з системи. Для підтвердження, будь ласка, введіть ваш пароль.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Пароль') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Введіть пароль') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Скасувати') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-red-600 hover:bg-red-700 focus:ring-red-500">
                    {{ __('Підтвердити видалення') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
