{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    {{-- Заголовок сторінки (слот із назвою) --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{-- Назва розділу українською --}}
            {{ __('Адміністративна панель') }}
        </h2>
    </x-slot>

    {{-- Попередження про нові заявки --}}
    @if(($leaveRequests ?? 0) > 0)
        <div class="py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-yellow-100 border border-yellow-300 text-yellow-900 rounded-lg shadow-sm p-4 flex items-start gap-3">
                    <div class="text-2xl">⚠️</div>
                    <div>
                        <p class="font-semibold">Є нові заявки на відпустку</p>
                        @php
                            $declension = match(true) {
                                $leaveRequests % 10 === 1 && $leaveRequests % 100 !== 11 => 'заявка',
                                in_array($leaveRequests % 10, [2,3,4]) && !in_array($leaveRequests % 100, [12,13,14]) => 'заявки',
                                default => 'заявок',
                            };
                        @endphp
                        <p class="text-sm text-yellow-800">
                            Наразі очікують розгляду {{ $leaveRequests }} {{ $declension }}. Перейдіть до розділу керування, щоб переглянути їх.
                        </p>
                        <a href="{{ route('admin.manage-leave') }}"
                           class="inline-block mt-2 text-sm font-semibold text-yellow-900 underline">
                            Перейти до заяв
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Основний контейнер сторінки --}}
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Карточка з короткою інформацією --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Привітальне повідомлення --}}
                    <h3 class="text-lg font-medium text-gray-700 mb-2">Ласкаво просимо, {{ auth()->user()->name }}!</h3>
                    <p class="text-gray-600">
                        Ви увійшли до адміністративного розділу системи обліку відпусток.
                        Тут ви можете керувати співробітниками, розглядати та затверджувати заявки на відпустки.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Блок із картками для переходів до основних модулів --}}
    <div class="container mx-auto py-8 px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Картка керування співробітниками --}}
            <a href="{{ route('admin.manage-employee') }}"
               class="card bg-white shadow-md rounded-lg overflow-hidden border hover:border-blue-500 hover:shadow-lg transition-transform hover:-translate-y-1">
                <div class="card-content p-6">
                    <h2 class="text-xl font-semibold text-blue-700 mb-2">Керування співробітниками</h2>
                    <p class="text-gray-700">
                        У системі зареєстровано <span class="font-bold">{{ $totalEmployees ?? '—' }}</span> співробітників.
                        Нових заявок на розгляд: <span class="font-semibold text-blue-600">{{ $pendingReq }}</span>.
                    </p>
                </div>
            </a>

            {{-- Картка керування заявками на відпустки --}}
            <a href="{{ route('admin.manage-leave') }}"
               class="card bg-white shadow-md rounded-lg overflow-hidden border hover:border-green-500 hover:shadow-lg transition-transform hover:-translate-y-1">
                <div class="card-content p-6">
                    <h2 class="text-xl font-semibold text-green-700 mb-2">Керування заявками на відпустку</h2>
                    <p class="text-gray-700">
                        Активних заявок, що очікують підтвердження:
                        <span class="font-semibold text-green-600">{{ $leaveRequests }}</span>.
                    </p>
                </div>
            </a>

        </div>

        {{-- Додатковий інформативний блок --}}
        <div class="mt-8 bg-gray-50 border rounded-lg p-6 text-sm text-gray-700">
            <h4 class="text-md font-semibold mb-2">Довідка</h4>
            <p>
                У цьому розділі ви можете:
            <ul class="list-disc list-inside mt-1">
                <li>додавати та редагувати профілі співробітників;</li>
                <li>розглядати нові заявки на відпустку;</li>
                <li>переглядати історію рішень і статистику по відділах.</li>
            </ul>
            </p>
        </div>

        {{-- Підпис у футері --}}
        <footer class="text-center text-gray-500 text-sm mt-10">
            Система обліку відпусток кафедри прикладної математики © {{ date('Y') }} <br>
            Розроблено студентом кафедри <strong>Рошило Андрієм</strong>
        </footer>
    </div>
</x-app-layout>
