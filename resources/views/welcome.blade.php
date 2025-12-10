<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Система обліку відпусток — Кафедра прикладної математики</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800">
<div class="relative min-h-screen flex flex-col justify-center items-center">
    <!-- Фонова декорація -->
    <div class="absolute inset-0 -z-10 bg-gradient-to-br from-indigo-50 via-white to-blue-100"></div>

    <!-- Контейнер -->
    <div class="w-full max-w-3xl px-6 py-12 bg-white shadow-xl rounded-2xl ring-1 ring-gray-100">
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-indigo-700 mb-2">
                Система обліку відпусток
            </h1>
            <p class="text-lg text-gray-600">
                Кафедра прикладної математики <br> Чернівецького національного університету ім. Ю. Федьковича
            </p>
        </div>

        <!-- Основні дії -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Викладач -->
            <a href="{{ route('login') }}"
               class="group bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a9.75 9.75 0 1115 0v.75H4.5v-.75z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Вхід для викладачів</h2>
                        <p class="text-gray-600 text-sm">Авторизуйтесь, щоб подати або переглянути запит на відпустку</p>
                    </div>
                </div>
            </a>

            <!-- Адміністратор -->
            <a href="{{ route('login') }}"
               class="group bg-white border border-gray-200 rounded-xl p-6 shadow-sm hover:shadow-md transition hover:-translate-y-1">
                <div class="flex items-center gap-4">
                    <div class="bg-indigo-100 p-3 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 7.5h18m-2.25 0v9a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 16.5v-9m5.25 3.75h4.5" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Вхід для адміністрації</h2>
                        <p class="text-gray-600 text-sm">Керування запитами, відпустками та користувачами системи</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Інформаційний блок -->
        <div class="mt-10 border-t border-gray-200 pt-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Довідка</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Якщо у вас виникли запитання щодо користування системою — звертайтесь до адміністратора кафедри прикладної математики.
                <br>
                <span class="block mt-2">Email: <a href="mailto:math@chnu.edu.ua" class="text-indigo-600 hover:underline">math@chnu.edu.ua</a></span>
            </p>
        </div>
    </div>

    <!-- Футер -->
    <footer class="mt-10 text-gray-500 text-sm text-center">
        © {{ date('Y') }} Кафедра прикладної математики, ЧНУ ім. Ю. Федьковича. Всі права захищені.
    </footer>
</div>
</body>
</html>
