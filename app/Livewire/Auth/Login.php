<?php

namespace App\Livewire\Auth;

use App\Contract\AuthContract;
use Livewire\Component;
use Illuminate\Validation\ValidationException;

class Login extends Component
{
    public string $login = '';
    public string $password = '';
    public bool $remember = false;
    public bool $showPassword = false;

    protected array $rules = [
        'login' => 'required|string',
        'password' => 'required|string',
    ];

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function loginUser(AuthContract $authService)
    {
        $this->validate();

        try {
            $authService->attempt([
                'login' => $this->login,
                'password' => $this->password,
                'remember' => $this->remember,
            ]);

            return redirect()->intended(route('dashboard'));
        } catch (ValidationException $e) {
            $this->addError('login', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.auth.login')
            ->layout('components.layouts.app')
            ->title('BarberKu - Log In');
    }
}
