<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-xl text-slate-900 dark:text-white leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="glass-card overflow-hidden shadow-sm sm:rounded-3xl p-6 text-slate-900 dark:text-white">
                {{ __("You're logged in!") }}
            </div>
        </div>
    </div>
</x-app-layout>
