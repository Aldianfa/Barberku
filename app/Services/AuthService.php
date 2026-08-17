<?php

namespace App\Services;

use App\Contract\AuthContract;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthContract
{
    public function attempt(array $credentials): bool
    {
        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($loginField, $credentials['login'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'login' => __('auth.failed'),
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'login' => __('Your account is inactive. Please contact the administrator.'),
            ]);
        }

        $authCredentials = [
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
        ];

        if (Auth::attempt($authCredentials, $credentials['remember'] ?? false)) {
            $user->update([
                'last_login_at' => now(),
            ]);
            session()->regenerate();
            return true;
        }

        throw ValidationException::withMessages([
            'login' => __('auth.failed'),
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
    }
}
