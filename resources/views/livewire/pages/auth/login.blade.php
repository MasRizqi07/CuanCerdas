<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<x-guest-layout>
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login">
            <!-- Email Address -->
            <div class="transition-all duration-500 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors" type="email" name="email" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4 transition-all duration-500 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4 transition-all duration-500 delay-150 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                <label for="remember" class="inline-flex items-center">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-brand-600 shadow-sm focus:ring-brand-500 dark:bg-black/20 dark:border-white/10" name="remember">
                    <span class="ms-2 text-sm" style="color: var(--color-text-secondary);">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-6 transition-all duration-500 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
                @if (Route::has('password.request'))
                    <a class="underline text-sm hover:text-brand-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors" style="color: var(--color-text-secondary);" href="{{ route('password.request') }}" wire:navigate>
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3 transition-transform hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
