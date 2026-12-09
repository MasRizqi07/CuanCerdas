<?php

use App\Livewire\Forms\LoginForm;
use App\Services\StreakService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (Auth::user()) {
            app(StreakService::class)->recordActivity(Auth::user());
        }

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <h1 class="font-display text-2xl font-extrabold text-slate-900 dark:text-white mb-1">Masuk ke CuanCerdas</h1>
    <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">Lanjutkan simulasi portofolio dan progres belajarmu.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-4">
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full min-h-[44px]" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full min-h-[44px]"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <div class="block pt-1">
            <label for="remember" class="inline-flex items-center min-h-[44px]">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-slate-300 dark:border-dark-border text-primary-600 focus:ring-primary-500 dark:bg-dark-surface" name="remember">
                <span class="ms-2 text-sm text-slate-700 dark:text-slate-300">{{ __('Ingat saya') }}</span>
            </label>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
            @if (Route::has('password.request'))
                <a class="inline-flex items-center min-h-[44px] underline text-sm text-slate-600 dark:text-slate-300 hover:text-primary-700 dark:hover:text-primary-300 rounded-md transition-colors" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Lupa password?') }}
                </a>
            @endif

            <x-primary-button class="ms-auto">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="pt-4 border-t border-slate-200 dark:border-dark-border text-center text-sm text-slate-600 dark:text-slate-400">
                Belum punya akun?
                <a href="{{ route('register') }}" wire:navigate class="font-bold text-primary-700 dark:text-primary-300 hover:underline">
                    Daftar gratis
                </a>
            </p>
        @endif
    </form>
</div>
