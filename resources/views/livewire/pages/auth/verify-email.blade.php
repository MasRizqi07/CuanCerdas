<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div>
    <h1 class="font-display text-xl font-extrabold text-slate-900 dark:text-white mb-3">Verifikasi Email</h1>
    <div class="mb-4 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
        {{ __('Terima kasih telah mendaftar. Sebelum memulai, silakan verifikasi alamat emailmu melalui tautan yang telah dikirimkan.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div role="status" class="mb-4 font-semibold text-sm text-accent-700 dark:text-accent-400">
            {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.') }}
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <x-primary-button wire:click="sendVerification">
            {{ __('Kirim Ulang Email') }}
        </x-primary-button>

        <button wire:click="logout" type="button" class="inline-flex items-center min-h-[44px] px-2 underline text-sm text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white rounded-md">
            {{ __('Keluar') }}
        </button>
    </div>
</div>
