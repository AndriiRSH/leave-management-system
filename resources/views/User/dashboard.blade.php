{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    {{-- Заголовок сторінки --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Особистий кабінет співробітника') }}
        </h2>
    </x-slot>

    {{-- Якщо користувача не активовано як співробітника --}}
    @if($employee == null || $employee->status !== 'active')
        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6 text-gray-900 text-center">
                        <p class="text-lg font-semibold text-red-600 mb-2">
                            Ви ще не активовані як співробітник!
                        </p>
                        <p class="text-gray-700">
                            Будь ласка, зверніться до адміністратора кафедри для підтвердження вашого облікового запису.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    @else
        @php($leaveTypes = config('leave.types'))
        {{-- Повідомлення про успішну дію --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative m-6 shadow-md" role="alert">
                <strong class="font-bold">Успішно!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- === Кнопка створення нової заявки === --}}
        <section class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center p-6 border">
                    <p class="text-gray-700 mb-3">
                        Тут ви можете створити нову заявку на відпустку, переглянути вже подані запити та перевірити свій баланс днів.
                    </p>
                    <a href="{{ route('leave-request.create') }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded transition">
                        Створити нову заявку
                    </a>
                </div>
            </div>
        </section>

        {{-- === Залишок днів відпустки за типами === --}}
        <section class="pb-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 text-center">Доступні дні за типами відпусток</h3>
                        <table class="w-full table-auto border border-gray-200 rounded-lg text-sm">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Тип відпустки</th>
                                <th class="px-4 py-2 text-center">Дозволено адміністратором</th>
                                <th class="px-4 py-2 text-center">Вже заплановано</th>
                                <th class="px-4 py-2 text-center">Залишилось</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($leaveTypeStats as $stat)
                                <tr class="text-center border-t">
                                    <td class="px-4 py-2 text-left font-medium text-gray-800">{{ $stat['label'] }}</td>
                                    <td class="px-4 py-2">{{ $stat['limit'] !== null ? $stat['limit'] : 'Без обмежень' }}</td>
                                    <td class="px-4 py-2">{{ $stat['used'] }}</td>
                                    <td class="px-4 py-2 font-semibold text-gray-700">
                                        {{ $stat['remaining'] !== null ? $stat['remaining'] : '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                                        Немає даних для відображення
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                        <p class="text-xs text-gray-500 mt-3">
                            * Заплановані дні враховують заявки зі статусом “очікує” та “затверджено”.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- === Таблиця поданих заяв === --}}
        <section class="py-10">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-center font-semibold text-xl text-gray-800 mb-4">
                            {{ __('Мої заявки на відпустку') }}
                        </h2>

                        <div class="bg-white p-4 rounded-lg">
                            <div class="overflow-x-auto">
                                <table class="w-full table-auto text-sm">
                                    <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-center">№</th>
                                        <th class="px-4 py-2 text-start">Тип відпустки</th>
                                        <th class="px-4 py-2 text-start">Початок</th>
                                        <th class="px-4 py-2 text-start">Кінець</th>
                                        <th class="px-4 py-2 text-start">Причина</th>
                                        <th class="px-4 py-2 text-center">Статус</th>
                                        <th class="px-4 py-2 text-center">Дії</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if($leaveRequests == null || $leaveRequests->isEmpty())
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-gray-500">Заявки відсутні</td>
                                        </tr>
                                    @endif
                                    @foreach($leaveRequests as $leaveRequest)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 text-center">
                                                {{ ($leaveRequests->currentPage()-1) * $leaveRequests->perPage() + $loop->iteration }}
                                            </td>
                                            <td class="px-4 py-2">
                                                {{ data_get($leaveTypes, $leaveRequest->leave_type.'.label', $leaveRequest->leave_type) }}
                                            </td>
                                            <td class="px-4 py-2">{{ $leaveRequest->leave_from }}</td>
                                            <td class="px-4 py-2">{{ $leaveRequest->leave_to }}</td>
                                            <td class="px-4 py-2">{{ $leaveRequest->reason }}</td>

                                            {{-- Відображення статусу кольорами --}}
                                            <td class="px-4 py-2 text-center">
                                                @if($leaveRequest->status === 'Pending')
                                                    <span class="bg-yellow-400 text-white px-3 py-1 rounded text-xs font-semibold">Очікує</span>
                                                @elseif($leaveRequest->status === 'Approved')
                                                    <span class="bg-green-500 text-white px-3 py-1 rounded text-xs font-semibold">Затверджено</span>
                                                @elseif($leaveRequest->status === 'Rejected')
                                                    <span class="bg-red-500 text-white px-3 py-1 rounded text-xs font-semibold">Відхилено</span>
                                                @endif
                                            </td>

                                            {{-- Дії: редагування або видалення --}}
                                            <td class="px-4 py-2 text-center">
                                                @if($leaveRequest->status === 'Pending')
                                                    <div class="flex gap-2 justify-center">
                                                        <a href="{{ route('leave-request.edit', $leaveRequest->id) }}"
                                                           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-1 px-4 rounded transition">
                                                            Редагувати
                                                        </a>
                                                        <form action="{{ route('leave-request.destroy', $leaveRequest->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-4 rounded transition"
                                                                    onclick="return confirm('Ви впевнені, що хочете видалити цю заявку?')">
                                                                Видалити
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-sm">Редагування недоступне</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $leaveRequests->onEachSide(1)->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Футер --}}
        <footer class="text-center text-gray-500 text-sm mt-10 mb-6">
            Система обліку відпусток кафедри прикладної математики © {{ date('Y') }} <br>
            Розроблено студентом кафедри <strong>Рошило Андрієм</strong>
        </footer>

    @endif
</x-app-layout>
