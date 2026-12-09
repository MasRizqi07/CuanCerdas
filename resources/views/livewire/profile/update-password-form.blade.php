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
        <p class="text-sm font-medium text-slate-600 dark:text-slate-400">
            {{ __('Gunakan password yang panjang dan unik agar akun tetap aman.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="space-y-5">
        <div>
            <label for="update_password_current_password" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">{{ __('Password Saat Ini') }}</label>
            <input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-primary-600 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" />
        </div>

        <div>
            <label for="update_password_password" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">{{ __('Password Baru') }}</label>
            <input wire:model="password" id="update_password_password" name="password" type="password" class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-primary-600 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">{{ __('Konfirmasi Password Baru') }}</label>
            <input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-primary-600 transition-colors text-slate-900 dark:text-white font-medium" autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" />
        </div>

        <div class="pt-6 border-t border-slate-200 dark:border-dark-border flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-7 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors gap-2">
                <span class="material-symbols-rounded text-[19px]" aria-hidden="true">save</span>
                {{ __('Simpan Password') }}
            </button>

            <x-action-message class="me-3 font-bold text-accent-700 dark:text-accent-400 flex items-center gap-1" on="password-updated">
                <span class="material-symbols-rounded text-[19px]" aria-hidden="true">done</span>
                {{ __('Tersimpan.') }}
            </x-action-message>
        </div>
    </form>
</section>
