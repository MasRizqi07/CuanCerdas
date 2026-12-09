<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6">
    <header class="mb-4">
        <p class="text-sm font-medium text-risk-700 dark:text-risk-400">
            {{ __('Jika akun dihapus, seluruh data portofolio, transaksi virtual, dan progres belajar akan terhapus permanen.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center justify-center min-h-[44px] px-7 py-2.5 rounded-lg font-bold text-sm text-white bg-risk-600 hover:bg-risk-700 transition-colors gap-2"
    >
        <span class="material-symbols-rounded text-[19px]" aria-hidden="true">warning</span>
        {{ __('Hapus Akun Permanen') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-6 sm:p-8">

            <h2 class="font-display text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                <span class="material-symbols-rounded text-risk-600 dark:text-risk-400 text-3xl" aria-hidden="true">error</span>
                {{ __('Yakin ingin menghapus akun?') }}
            </h2>

            <p class="text-sm text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
                {{ __('Setelah dihapus, seluruh data portofolio virtual, riwayat transaksi, dan progres belajar tidak dapat dikembalikan. Masukkan password akunmu untuk konfirmasi.') }}
            </p>

            <div class="mb-6">
                <label for="delete_account_password" class="block text-sm font-bold text-slate-800 dark:text-slate-200 mb-2">
                    {{ __('Password Konfirmasi') }}
                </label>
                <input
                    wire:model="password"
                    id="delete_account_password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    class="w-full min-h-[48px] px-4 py-3 rounded-lg border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-bg focus:border-risk-600 transition-colors text-slate-900 dark:text-white font-medium"
                    placeholder="{{ __('Masukkan password saat ini') }}"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-risk-700 dark:text-risk-400 text-sm font-bold" />
            </div>

            <div class="flex flex-wrap justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-slate-700 dark:text-slate-200 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 transition-colors">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-white bg-risk-600 hover:bg-risk-700 transition-colors gap-2">
                    <span class="material-symbols-rounded text-[19px]" aria-hidden="true">delete_forever</span>
                    {{ __('Konfirmasi Hapus') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
