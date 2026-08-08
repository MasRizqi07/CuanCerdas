<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <form wire:submit="register">
        <!-- Name -->
        <div class="transition-all duration-500 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4 transition-all duration-500 delay-75 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4 transition-all duration-500 delay-150 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="password" id="password" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4 transition-all duration-500 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full bg-white/50 dark:bg-black/20 focus:bg-white dark:focus:bg-black/50 transition-colors"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6 transition-all duration-500 delay-300 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <a class="underline text-sm hover:text-brand-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors" style="color: var(--color-text-secondary);" href="{{ route('login') }}" wire:navigate>
                {{ __('Sudah punya akun?') }}
            </a>

            <x-primary-button class="ms-4 transition-transform hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>
</div>
