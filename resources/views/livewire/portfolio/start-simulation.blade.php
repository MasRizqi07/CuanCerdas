<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="p-8 rounded-xl" style="background-color: var(--card-bg); box-shadow: var(--card-shadow); border: 1px solid var(--color-border-default);">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full mb-4 text-3xl" style="background-color: var(--color-brand-50);">
                    💼
                </div>
                <h1 class="text-3xl font-bold" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Mulai Simulasi Portofolio
                </h1>
                <p class="mt-2 text-base" style="color: var(--color-text-secondary);">
                    Yuk latihan investasi! Tentukan modal awal virtual lo. Tenang, ini bukan uang beneran kok.
                </p>
            </div>

            @if (session()->has('error'))
                <div class="mb-6 p-4 rounded-lg" style="background-color: var(--color-risk-100); color: var(--color-risk-700); border: 1px solid var(--color-negative);">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-6">
                <div>
                    <label for="initialBalance" class="block text-sm font-medium mb-2" style="color: var(--color-text-primary);">
                        Modal Awal (Rp)
                    </label>
                    <input type="number" wire:model="initialBalance" id="initialBalance" min="100000" max="100000000" step="100000"
                           class="w-full rounded-lg shadow-sm font-bold text-lg tabular-nums focus:ring focus:ring-opacity-50"
                           style="border-color: var(--color-border-default); background-color: var(--color-bg-primary); color: var(--color-text-primary); focus-ring-color: var(--color-brand-300);">
                    @error('initialBalance')
                        <p class="mt-1 text-sm font-medium" style="color: var(--color-negative);">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-sm" style="color: var(--color-text-secondary);">
                        Min: Rp 100.000, Max: Rp 100.000.000. Coba dengan nominal yang kira-kira bakal beneran lo investasikan nanti.
                    </p>
                </div>

                <div class="pt-6">
                    <button wire:click="start" wire:loading.attr="disabled" class="w-full py-3 rounded-xl font-bold text-white text-lg transition-all duration-200" style="background-color: var(--color-interactive-primary); font-family: var(--font-heading);">
                        <span wire:loading.remove>Mulai Simulasi →</span>
                        <span wire:loading>Memproses...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
