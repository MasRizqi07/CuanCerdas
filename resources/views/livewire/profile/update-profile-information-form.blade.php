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

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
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

    /**
     * Send an email verification notification to the current user.
     */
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
        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">
            {{ __("Perbarui informasi profil dan alamat email akun lo.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('Nama Lengkap') }}</label>
                <input wire:model="name" id="name" name="name" type="text" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-primary-500 focus:ring focus:ring-primary-500/20 transition-colors text-slate-900 dark:text-white font-medium" required autofocus autocomplete="name" />
                <x-input-error class="mt-2 text-red-500 text-sm font-bold" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">{{ __('Email') }}</label>
                <input wire:model="email" id="email" name="email" type="email" class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-primary-500 focus:ring focus:ring-primary-500/20 transition-colors text-slate-900 dark:text-white font-medium" required autocomplete="username" />
                <x-input-error class="mt-2 text-red-500 text-sm font-bold" :messages="$errors->get('email')" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                    <div class="mt-3 p-4 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-900/50">
                        <p class="text-sm font-medium text-amber-800 dark:text-amber-400">
                            {{ __('Alamat email lo belum diverifikasi.') }}

                            <button wire:click.prevent="sendVerification" class="underline font-bold text-amber-900 dark:text-amber-300 hover:text-amber-700 rounded-md focus:outline-none">
                                {{ __('Klik di sini buat kirim ulang email verifikasi.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-bold text-sm text-green-600 dark:text-green-400 flex items-center gap-1">
                                <span class="material-symbols-rounded text-[16px]">check_circle</span>
                                {{ __('Link verifikasi baru udah dikirim ke email lo.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="pt-6 border-t border-slate-200 dark:border-dark-border flex items-center gap-4">
            <button type="submit" class="px-8 py-3 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 shadow-md hover:shadow-glow-primary transition-all flex items-center gap-2">
                <span class="material-symbols-rounded text-[20px]">save</span>
                {{ __('Simpan Perubahan') }}
            </button>

            <x-action-message class="me-3 font-bold text-green-500 flex items-center gap-1" on="profile-updated">
                <span class="material-symbols-rounded text-[20px]">done</span>
                {{ __('Berhasil disimpan.') }}
            </x-action-message>
        </div>
    </form>
</section>
