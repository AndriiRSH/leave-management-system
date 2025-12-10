{{-- resources/views/admin/manage-leave.blade.php --}}
<x-app-layout>
    {{-- Заголовок сторінки --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Керування заявками на відпустку') }}
        </h2>
    </x-slot>

    @php($leaveTypes = config('leave.types'))
    @php($selectedFilters = $filters ?? [])
    @php($usageByEmployee = $usageByEmployee ?? collect())
    @php($leaveTypeBreakdown = $leaveTypeBreakdown ?? collect())
    @php($leaveTypeLimits = $leaveTypeLimits ?? collect())
    @php($hasActiveFilters = collect(['employee','leave_type','date_from','date_to'])->contains(fn ($key) => !empty($selectedFilters[$key] ?? null)))

    {{-- Повідомлення про успіх --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded relative m-6 shadow-md" role="alert">
            <strong class="font-bold">Успіх!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded relative m-6 shadow-md" role="alert">
            <strong class="font-bold">Помилка!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    {{-- Фільтри --}}
    <section class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <h3 class="font-semibold text-lg mb-4">Фільтрувати заявки</h3>
                    <form method="GET" action="{{ route('admin.manage-leave') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div class="md:col-span-2">
                            <label for="employee_filter" class="block text-sm font-medium text-gray-700 mb-1">Пошук за ім’ям співробітника</label>
                            <input type="text" id="employee_filter" name="employee"
                                   value="{{ $selectedFilters['employee'] ?? '' }}"
                                   placeholder="Наприклад, Іван Петренко"
                                   class="w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                   autocomplete="off">
                            <p class="text-xs text-gray-500 mt-1">Відображає всі заявки обраного працівника в обох таблицях.</p>
                        </div>
                        <div>
                            <label for="leave_type_filter" class="block text-sm font-medium text-gray-700 mb-1">Тип відпустки</label>
                            <select id="leave_type_filter" name="leave_type"
                                    class="w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Усі типи</option>
                                @foreach($leaveTypes as $value => $type)
                                    <option value="{{ $value }}" {{ ($selectedFilters['leave_type'] ?? '') === $value ? 'selected' : '' }}>
                                        {{ $type['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="date_from_filter" class="block text-sm font-medium text-gray-700 mb-1">Дата з</label>
                            <input type="date" id="date_from_filter" name="date_from"
                                   value="{{ $selectedFilters['date_from'] ?? '' }}"
                                   class="w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="date_to_filter" class="block text-sm font-medium text-gray-700 mb-1">Дата по</label>
                            <input type="date" id="date_to_filter" name="date_to"
                                   value="{{ $selectedFilters['date_to'] ?? '' }}"
                                   class="w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div class="flex items-end gap-2">
                            <button type="submit"
                                    class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md transition">
                                Застосувати
                            </button>
                            @if(!empty($selectedFilters))
                                <a href="{{ route('admin.manage-leave') }}"
                                   class="w-full md:w-auto bg-gray-100 hover:bg-gray-200 text-gray-800 font-semibold px-4 py-2 rounded-md transition text-center">
                                    Скинути
                                </a>
                            @endif
                        </div>
                    </form>

                    @if($hasActiveFilters)
                        <div class="mt-4 flex flex-wrap gap-2 text-sm text-gray-600">
                            <span class="font-medium">Активні фільтри:</span>
                            @if($selectedFilters['employee'] ?? null)
                                <span class="inline-flex items-center bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                                    Працівник: {{ $selectedFilters['employee'] }}
                                </span>
                            @endif
                            @if($selectedFilters['leave_type'] ?? null)
                                <span class="inline-flex items-center bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                                    Тип: {{ data_get($leaveTypes, ($selectedFilters['leave_type'] ?? '').'.label', $selectedFilters['leave_type']) }}
                                </span>
                            @endif
                            @if($selectedFilters['date_from'] ?? null)
                                <span class="inline-flex items-center bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                                    З: {{ $selectedFilters['date_from'] }}
                                </span>
                            @endif
                            @if($selectedFilters['date_to'] ?? null)
                                <span class="inline-flex items-center bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                                    По: {{ $selectedFilters['date_to'] }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Налаштування лімітів відпусток --}}
    <section class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6">
                    <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-700 font-bold">⚙️</span>
                        Налаштування лімітів днів за типами відпусток
                    </h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Вкажіть максимальну кількість днів, яку співробітник може запланувати для кожного типу відпустки. Порожнє поле означає, що обмеження відсутнє.
                    </p>
                    <form method="POST" action="{{ route('admin.leave-type-limits.update') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($leaveTypes as $value => $type)
                                @php($existingLimit = $leaveTypeLimits->get($value))
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        {{ $type['label'] }}
                                    </label>
                                    <input type="number"
                                           name="limits[{{ $value }}]"
                                           min="0"
                                           class="w-full border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                           value="{{ old('limits.'.$value, optional($existingLimit)->max_days) }}"
                                           placeholder="Ліміт днів">
                                    @error('limits.'.$value)
                                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                    class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2 rounded-md transition">
                                Зберегти ліміти
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- === Аналітика використання відпусток === --}}
    <section class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Лідери за кількістю днів --}}
                <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold">1</span>
                            Лідери за кількістю днів у відпустці
                        </h3>
                        @if($usageByEmployee->isEmpty())
                            <p class="text-sm text-gray-500">Дані відсутні для поточних фільтрів.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full table-auto text-sm">
                                    <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Співробітник</th>
                                        <th class="px-4 py-2 text-center">К-сть заяв</th>
                                        <th class="px-4 py-2 text-center">Днів у відпустці</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($usageByEmployee as $stats)
                                        <tr class="border-b last:border-0 hover:bg-gray-50">
                                            <td class="px-4 py-2">
                                                <div class="font-medium text-gray-900">{{ $stats->employee->user->name ?? 'Невідомо' }}</div>
                                                <div class="text-xs text-gray-500">{{ $stats->employee->user->email ?? '' }}</div>
                                            </td>
                                            <td class="px-4 py-2 text-center font-semibold text-blue-600">{{ $stats->request_count }}</td>
                                            <td class="px-4 py-2 text-center font-semibold text-indigo-700">{{ $stats->total_days }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Популярність типів відпусток --}}
                <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <h3 class="font-semibold text-lg mb-4 flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 text-purple-600 font-bold">2</span>
                            Популярність типів відпусток
                        </h3>
                        @if($leaveTypeBreakdown->isEmpty())
                            <p class="text-sm text-gray-500">Дані відсутні для поточних фільтрів.</p>
                        @else
                            <div class="space-y-3">
                                @foreach($leaveTypeBreakdown as $typeStat)
                                    <div>
                                        <div class="flex justify-between text-sm font-medium text-gray-700">
                                            <span>{{ $typeStat->label }}</span>
                                            <span>{{ $typeStat->total_requests }} заяв · {{ $typeStat->total_days }} днів</span>
                                        </div>
                                        <div class="mt-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-purple-500 to-indigo-500" style="width: {{ $typeStat->width_percent }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- === Статистика заяв === --}}
    <section class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="font-semibold text-lg mb-4">Загальна статистика заявок</h3>
                    <p class="text-gray-600 mb-3">
                        У цьому розділі ви бачите кількість заяв, що знаходяться в різних станах — очікують підтвердження, затверджені або відхилені.
                    </p>
                    <table class="w-full table-auto border border-gray-200 rounded-lg">
                        <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-center">Очікують розгляду</th>
                            <th class="px-4 py-2 text-center">Затверджені</th>
                            <th class="px-4 py-2 text-center">Відхилені</th>
                            <th class="px-4 py-2 text-center">Усього</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="text-center font-semibold">
                            <td class="px-4 py-2 text-yellow-600">{{ $leaveRequests->where('status','Pending')->count() }}</td>
                            <td class="px-4 py-2 text-green-600">{{ $leaveRequests->where('status','Approved')->count() }}</td>
                            <td class="px-4 py-2 text-red-600">{{ $leaveRequests->where('status','Rejected')->count() }}</td>
                            <td class="px-4 py-2 text-gray-800">{{ $leaveRequests->count() }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- === Заявки, що очікують розгляду === --}}
    <section class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-center font-semibold text-xl text-gray-800 mb-4">
                        {{ __('Заявки, що очікують підтвердження') }}
                    </h2>
                    <p class="text-gray-600 mb-4 text-center">
                        Нижче подано список заяв співробітників, які ще не були розглянуті адміністрацією.
                    </p>
                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="w-full table-auto">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-center">№</th>
                                <th class="px-4 py-2 text-start">Працівник</th>
                                <th class="px-4 py-2 text-start">Тип відпустки</th>
                                <th class="px-4 py-2 text-start">Початок</th>
                                <th class="px-4 py-2 text-start">Кінець</th>
                                <th class="px-4 py-2 text-center">Тривалість</th>
                                <th class="px-4 py-2 text-start">Причина</th>
                                <th class="px-4 py-2 text-center">Дія</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($pendingLeaveRequests == null || $pendingLeaveRequests->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-gray-500">Немає заяв на розгляд</td>
                                </tr>
                            @endif
                            @foreach($pendingLeaveRequests as $pendingLeaveRequest)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        {{ ($pendingLeaveRequests->currentPage()-1)*$pendingLeaveRequests->perPage()+$loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2">{{ $pendingLeaveRequest->employee->user->name }}</td>
                                    <td class="px-4 py-2">
                                        {{ data_get($leaveTypes,$pendingLeaveRequest->leave_type.'.label',$pendingLeaveRequest->leave_type) }}
                                    </td>
                                    <td class="px-4 py-2">{{ $pendingLeaveRequest->leave_from }}</td>
                                    <td class="px-4 py-2">{{ $pendingLeaveRequest->leave_to }}</td>
                                    <td class="px-4 py-2 text-center">
                                        {{ \Carbon\Carbon::parse($pendingLeaveRequest->leave_from)->diffInDays(\Carbon\Carbon::parse($pendingLeaveRequest->leave_to)) }} днів
                                    </td>
                                    <td class="px-4 py-2">{{ $pendingLeaveRequest->reason }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('admin.approve-leave',$pendingLeaveRequest->id) }}" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-1 px-4 rounded transition">Підтвердити</a>
                                            <a href="{{ route('admin.reject-leave',$pendingLeaveRequest->id) }}" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-4 rounded transition">Відхилити</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $pendingLeaveRequests->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- === Архів заяв === --}}
    <section class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-center font-semibold text-xl text-gray-800 mb-4">
                        {{ __('Історія розглянутих заяв') }}
                    </h2>
                    <p class="text-gray-600 mb-4 text-center">
                        Тут зберігаються всі раніше розглянуті заявки співробітників — як затверджені, так і відхилені.
                    </p>
                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="w-full table-auto">
                            <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-center">№</th>
                                <th class="px-4 py-2 text-start">Працівник</th>
                                <th class="px-4 py-2 text-start">Тип відпустки</th>
                                <th class="px-4 py-2 text-start">Початок</th>
                                <th class="px-4 py-2 text-start">Кінець</th>
                                <th class="px-4 py-2 text-center">Тривалість</th>
                                <th class="px-4 py-2 text-start">Причина</th>
                                <th class="px-4 py-2 text-center">Статус</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($otherLeaveRequests == null || $otherLeaveRequests->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-gray-500">Історія заяв порожня</td>
                                </tr>
                            @endif
                            @foreach($otherLeaveRequests as $otherLeaveRequest)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2 text-center">
                                        {{ ($otherLeaveRequests->currentPage()-1)*$otherLeaveRequests->perPage()+$loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2">{{ $otherLeaveRequest->employee->user->name }}</td>
                                    <td class="px-4 py-2">
                                        {{ data_get($leaveTypes,$otherLeaveRequest->leave_type.'.label',$otherLeaveRequest->leave_type) }}
                                    </td>
                                    <td class="px-4 py-2">{{ $otherLeaveRequest->leave_from }}</td>
                                    <td class="px-4 py-2">{{ $otherLeaveRequest->leave_to }}</td>
                                    <td class="px-4 py-2 text-center">
                                        {{ \Carbon\Carbon::parse($otherLeaveRequest->leave_from)->diffInDays(\Carbon\Carbon::parse($otherLeaveRequest->leave_to)) }} днів
                                    </td>
                                    <td class="px-4 py-2">{{ $otherLeaveRequest->reason }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if($otherLeaveRequest->status === 'Approved')
                                            <span class="bg-green-500 text-white px-4 py-1 rounded text-sm font-semibold">Затверджено</span>
                                        @elseif($otherLeaveRequest->status === 'Rejected')
                                            <span class="bg-red-500 text-white px-4 py-1 rounded text-sm font-semibold">Відхилено</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $otherLeaveRequests->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Підпис сторінки --}}
    <footer class="text-center text-gray-500 text-sm mt-10 mb-6">
        Система обліку відпусток © {{ date('Y') }} <br>
        Розроблено студентом <strong>Рошило Андрієм</strong>
    </footer>
</x-app-layout>
