<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header class="mb-6">
        <p class="text-sm font-medium text-slate-600 dark:text-slate-400">
            {{ __('Perbarui informasi profil dan alamat email akunmu.') }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">{{ __('Nama Lengkap') }}</label>
                <input wire:model="name" id="name" name="name" type="text" class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-primary-600 transition-colors text-slate-900 dark:text-white font-medium" required autofocus autocomplete="name" />
                <x-input-error class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">{{ __('Email') }}</label>
                <input wire:model="email" id="email" name="email" type="email" class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-primary-600 transition-colors text-slate-900 dark:text-white font-medium" required autocomplete="username" />
                <x-input-error class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" :messages="$errors->get('email')" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                    <div class="mt-3 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-300 dark:border-amber-900/50">
                        <p class="text-sm font-medium text-amber-800 dark:text-amber-300">
                            {{ __('Alamat emailmu belum diverifikasi.') }}

                            <button type="button" wire:click.prevent="sendVerification" class="underline font-bold text-amber-900 dark:text-amber-200 hover:text-amber-700 rounded-md">
                                {{ __('Kirim ulang email verifikasi.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p role="status" class="mt-2 font-bold text-sm text-accent-700 dark:text-accent-400 flex items-center gap-1">
                                <span class="material-symbols-rounded text-[16px]" aria-hidden="true">check_circle</span>
                                {{ __('Tautan verifikasi baru sudah dikirim ke emailmu.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="pt-6 border-t border-slate-200 dark:border-dark-border flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-7 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors gap-2">
                <span class="material-symbols-rounded text-[19px]" aria-hidden="true">save</span>
                {{ __('Simpan Perubahan') }}
            </button>

            <x-action-message class="me-3 font-bold text-accent-700 dark:text-accent-400 flex items-center gap-1" on="profile-updated">
                <span class="material-symbols-rounded text-[19px]" aria-hidden="true">done</span>
                {{ __('Berhasil disimpan.') }}
            </x-action-message>
        </div>
    </form>
</section>
