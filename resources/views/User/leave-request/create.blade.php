{{-- resources/views/leaves/create.blade.php --}}
<x-app-layout>
    {{-- Заголовок сторінки --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Створення заявки на відпустку') }}
        </h2>
    </x-slot>

    {{-- Основний контейнер --}}
    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                <div class="p-6 text-gray-900">

                    {{-- Інформаційний блок для користувача --}}
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                        <p class="text-sm text-gray-700">
                            Будь ласка, уважно заповніть усі поля нижче. Після відправлення заявка буде надіслана на розгляд керівнику кафедри.
                        </p>
                    </div>

                    @if ($errors->has('leave_limit'))
                        <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded">
                            {{ $errors->first('leave_limit') }}
                        </div>
                    @endif

                    {{-- Форма створення заявки --}}
                    <form action="{{ route('leave-request.store') }}" method="POST">
                        @csrf

                        {{-- Вибір типу відпустки --}}
                        <div class="mb-4">
                            <label for="leave_type" class="block text-sm font-medium text-gray-700 mb-1">
                                Тип відпустки
                            </label>
                            @php($leaveTypes = config('leave.types'))
                            <select id="leave_type" name="leave_type"
                                    class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Оберіть тип відпустки</option>
                                @foreach($leaveTypes as $value => $type)
                                    <option value="{{ $value }}" {{ old('leave_type') === $value ? 'selected' : '' }}>
                                        {{ $type['label'] }}
                                    </option>
                                @endforeach
                            </select>
                            @error('leave_type')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Дата початку відпустки --}}
                        <div class="mb-4">
                            <label for="leave_from" class="block text-sm font-medium text-gray-700 mb-1">
                                Початок відпустки
                            </label>
                            <input type="date" name="leave_from" id="leave_from"
                                   class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('leave_from')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Дата завершення відпустки --}}
                        <div class="mb-4">
                            <label for="leave_to" class="block text-sm font-medium text-gray-700 mb-1">
                                Завершення відпустки
                            </label>
                            <input type="date" name="leave_to" id="leave_to"
                                   class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @error('leave_to')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Причина відпустки --}}
                        <div class="mb-4">
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">
                                Причина відпустки
                            </label>
                            <textarea id="reason" name="reason" rows="4"
                                      class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Коротко опишіть причину відпустки..."></textarea>
                            @error('reason')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Кнопка відправлення --}}
                        <div class="flex justify-center mt-6">
                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition">
                                Надіслати заявку
                            </button>
                        </div>
                    </form>

                    {{-- Довідка для користувачів кафедри --}}
                    <div class="mt-8 bg-gray-50 border rounded-lg p-4 text-sm text-gray-700">
                        <h4 class="font-semibold mb-2">Пам’ятка для співробітників</h4>
                        <ul class="list-disc list-inside">
                            <li>Усі заявки зберігаються в особистому кабінеті.</li>
                            <li>Ви можете подати нову заявку лише після розгляду попередньої.</li>
                            <li>Про статус заявки ви отримаєте повідомлення на електронну пошту.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Підпис у футері --}}
    <footer class="text-center text-gray-500 text-sm mt-10 mb-6">
        Система обліку відпусток кафедри прикладної математики © {{ date('Y') }} <br>
        Розроблено студентом кафедри <strong>Рошило Андрієм</strong>
    </footer>
</x-app-layout>
