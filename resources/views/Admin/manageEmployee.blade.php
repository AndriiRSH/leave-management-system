{{-- resources/views/admin/manage-employee.blade.php --}}
<x-app-layout>
    {{-- Заголовок сторінки --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Керування співробітниками') }}
        </h2>
    </x-slot>

    {{-- Повідомлення про успіх --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative m-6 shadow-md" role="alert">
            <strong class="font-bold">Успіх!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    {{-- === Блок 1. Заявки на підтвердження === --}}
    <section class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h2 class="font-semibold text-xl text-gray-800 mb-4">
                        {{ __('Заявки на підтвердження реєстрації') }}
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Тут відображаються користувачі, які створили обліковий запис і очікують підтвердження адміністратора.
                    </p>

                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="w-full table-auto border-collapse">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-center">№</th>
                                <th class="px-4 py-2 text-start">ПІБ</th>
                                <th class="px-4 py-2 text-start">Електронна пошта</th>
                                <th class="px-4 py-2 text-center">Дія</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($pendingUsers == null || $pendingUsers->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Немає заявок на підтвердження</td>
                                </tr>
                            @endif

                            @foreach($pendingUsers as $pendingUser)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        {{ ($pendingUsers->currentPage()-1) * $pendingUsers->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2">{{ $pendingUser->name }}</td>
                                    <td class="px-4 py-2">{{ $pendingUser->email }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('admin.approve-employee', $pendingUser->id) }}"
                                           class="bg-green-500 hover:bg-green-600 text-white font-semibold py-1 px-4 rounded transition">
                                            Підтвердити
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Пагінація --}}
                    <div class="mt-4">
                        {{ $pendingUsers->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Блок 2. Активні співробітники === --}}
    <section class="pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h2 class="font-semibold text-xl text-gray-800 mb-4">
                        {{ __('Активні співробітники') }}
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Список усіх активних користувачів системи, які мають доступ до подання заяв на відпустку.
                    </p>

                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="w-full table-auto border-collapse">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-center">№</th>
                                <th class="px-4 py-2 text-start">ПІБ</th>
                                <th class="px-4 py-2 text-start">Електронна пошта</th>
                                <th class="px-4 py-2 text-center">Дія</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($activeEmployees == null || $activeEmployees->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Активні співробітники відсутні</td>
                                </tr>
                            @endif

                            @foreach($activeEmployees as $activeEmployee)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        {{ ($activeEmployees->currentPage()-1) * $activeEmployees->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2">{{ $activeEmployee->name }}</td>
                                    <td class="px-4 py-2">{{ $activeEmployee->email }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('admin.block-employee', $activeEmployee->id) }}"
                                           class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-4 rounded transition">
                                            Заблокувати
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $activeEmployees->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Блок 3. Заблоковані співробітники === --}}
    <section class="pb-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h2 class="font-semibold text-xl text-gray-800 mb-4">
                        {{ __('Заблоковані облікові записи') }}
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Ці користувачі наразі не мають доступу до системи. Ви можете відновити доступ у будь-який момент.
                    </p>

                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="w-full table-auto border-collapse">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-center">№</th>
                                <th class="px-4 py-2 text-start">ПІБ</th>
                                <th class="px-4 py-2 text-start">Електронна пошта</th>
                                <th class="px-4 py-2 text-center">Дія</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($blockedEmployees == null || $blockedEmployees->isEmpty())
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-gray-500">Заблокованих користувачів немає</td>
                                </tr>
                            @endif

                            @foreach($blockedEmployees as $blockedEmployee)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        {{ ($blockedEmployees->currentPage()-1) * $blockedEmployees->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2">{{ $blockedEmployee->name }}</td>
                                    <td class="px-4 py-2">{{ $blockedEmployee->email }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('admin.unblock-employee', $blockedEmployee->id) }}"
                                           class="bg-green-500 hover:bg-green-600 text-white font-semibold py-1 px-4 rounded transition">
                                            Розблокувати
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $blockedEmployees->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Підпис сторінки --}}
    <footer class="text-center text-gray-500 text-sm mt-10 mb-6">
        Система обліку відпусток кафедри прикладної математики © {{ date('Y') }} <br>
        Розроблено студентом кафедри <strong>Рошило Андрієм</strong>
    </footer>
</x-app-layout>
