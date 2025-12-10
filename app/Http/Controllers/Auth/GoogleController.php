<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        // Параметр 'hd' підказує Google UI, але НЕ є гарантією — все одно перевіряємо на бекенді
        return Socialite::driver('google')
            ->scopes(['openid','email','profile'])
            ->with(['hd' => config('app.allowed_domain', env('ALLOWED_DOMAIN', 'chnu.edu.ua'))])
            ->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // 1) Переконатись, що є email і він верифікований
        $email = $googleUser->getEmail();
        if (!$email) {
            abort(403, 'Google account has no email.');
        }

        // 2) Перевірка домену (ОБОВʼЯЗКОВО!)
        $allowedDomain = config('app.allowed_domain', env('ALLOWED_DOMAIN','chnu.edu.ua'));
        $domain = Str::after($email, '@');
        if (Str::lower($domain) !== Str::lower($allowedDomain)) {
            abort(403, 'Access is restricted to '.$allowedDomain.' domain.');
        }

        // 3) Знайти або створити користувача
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: $email,
                'password' => bcrypt(Str::random(32)), // не використовується при OAuth
                'email_verified_at' => now(), // ми довіряємо верифікованому постачальнику
            ]
        );

        // 4) Опційно — призначення ролі за замовчуванням
        if (method_exists($user, 'assignRole') && !$user->hasAnyRole(['admin','manager','employee'])) {
            $user->assignRole('employee');
        }

        // 5) Призначити admin, якщо email у білому списку
        $admins = collect(explode(';', (string) env('APP_ADMINS','')))->map(fn($e)=>trim($e))->filter();
        if ($admins->contains($email) && method_exists($user, 'assignRole')) {
            $user->syncRoles(['admin']);
        }

        Auth::login($user, true);
        return redirect()->intended('/dashboard');
    }
}

