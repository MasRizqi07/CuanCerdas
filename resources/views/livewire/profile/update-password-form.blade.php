<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header class="mb-6">
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
            {{ __('Pastiin akun lo pake password yang panjang dan acak supaya tetep aman.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="space-y-6">
        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('Password Saat Ini') }}</label>
            <input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-primary-500 focus:ring focus:ring-primary-500/20 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2 text-red-500 text-sm font-bold" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('Password Baru') }}</label>
            <input wire:model="password" id="update_password_password" name="password" type="password" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-primary-500 focus:ring focus:ring-primary-500/20 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm font-bold" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('Konfirmasi Password Baru') }}</label>
            <input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-primary-500 focus:ring focus:ring-primary-500/20 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500 text-sm font-bold" />
        </div>

        <div class="pt-6 border-t border-slate-200 dark:border-dark-border flex items-center gap-4">
            <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 shadow-md hover:shadow-glow-primary transition-all flex items-center gap-2">
                <span class="material-symbols-rounded text-[20px]">save</span>
                {{ __('Simpan Password') }}
            </button>

            <x-action-message class="me-3 font-bold text-green-500 flex items-center gap-1" on="password-updated">
                <span class="material-symbols-rounded text-[20px]">done</span>
                {{ __('Tersimpan.') }}
            </x-action-message>
        </div>
    </form>
</section>
