<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6 relative z-10">
    <header class="mb-6">
        <p class="text-sm font-medium text-risk-700 dark:text-risk-400">
            {{ __('Kalo akun lo dihapus, semua data dan progress simulasi bakal ilang selamanya. Pastiin lo udah yakin banget sebelum ngelakuin ini.') }}
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="px-8 py-3 rounded-xl font-bold text-white bg-risk-600 hover:bg-risk-500 shadow-md transition-all flex items-center gap-2"
    >
        <span class="material-symbols-rounded text-[20px]">warning</span>
        {{ __('Ya, Hapus Akun Gue') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-8">

            <h2 class="font-display text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                <span class="material-symbols-rounded text-risk-500 text-3xl">error</span>
                {{ __('Lo yakin mau hapus akun?') }}
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
                {{ __('Sekali dihapus, semua data portofolio, progress belajar, dan simulasi bakal ilang permanen. Masukin password lo buat konfirmasi.') }}
            </p>

            <div class="mb-8">
                <label for="password" class="sr-only">{{ __('Password') }}</label>
                <input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="w-full px-4 py-3 rounded-xl border-2 border-slate-200 dark:border-dark-border bg-white dark:bg-dark-surface focus:border-risk-500 focus:ring focus:ring-risk-500/20 transition-colors text-slate-900 dark:text-white font-medium"
                    placeholder="{{ __('Password Lo') }}"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-risk-500 text-sm font-bold" />
            </div>

            <div class="flex justify-end gap-4">
                <button type="button" x-on:click="$dispatch('close')" class="px-6 py-3 rounded-xl font-bold text-slate-700 dark:text-slate-300 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 transition-colors">
                    {{ __('Batal') }}
                </button>

                <button type="submit" class="px-6 py-3 rounded-xl font-bold text-white bg-risk-600 hover:bg-risk-500 shadow-md transition-all flex items-center gap-2">
                    <span class="material-symbols-rounded text-[20px]">delete_forever</span>
                    {{ __('Konfirmasi Hapus') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
