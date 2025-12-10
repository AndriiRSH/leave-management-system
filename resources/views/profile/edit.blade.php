<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Профіль користувача') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Основна інформація -->
            <div class="p-6 sm:p-8 bg-white shadow-md sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        {{ __('Особисті дані') }}
                    </h3>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Зміна пароля -->
            <div class="p-6 sm:p-8 bg-white shadow-md sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        {{ __('Безпека облікового запису') }}
                    </h3>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Видалення облікового запису -->
            <div class="p-6 sm:p-8 bg-white shadow-md sm:rounded-lg border border-gray-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        {{ __('Керування обліковим записом') }}
                    </h3>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
