<div class="py-4 sm:py-6">
    <div class="max-w-4xl mx-auto space-y-8">

        <div class="text-center">
            <h1 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-3">
                Pusat Bantuan CuanCerdas
            </h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 max-w-xl mx-auto">
                Jawaban cepat seputar simulasi investasi virtual, penghitungan NAV historis, robo-advisor, dan akunmu.
            </p>
        </div>

        <div class="relative max-w-2xl mx-auto">
            <label for="help-search" class="sr-only">Cari pertanyaan bantuan</label>
            <span class="material-symbols-rounded absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 dark:text-slate-400 text-2xl pointer-events-none" aria-hidden="true">search</span>
            <input
                id="help-search"
                type="search"
                wire:model.live.debounce.250ms="search"
                placeholder="Cari topik (misal: NAV, top up, streak, hapus akun)..."
                class="w-full min-h-[48px] pl-12 pr-4 py-3.5 rounded-xl border-2 border-slate-200 dark:border-white/15 bg-white dark:bg-dark-surface text-slate-900 dark:text-white font-medium focus:border-primary-600"
            >
        </div>

        <div class="flex flex-wrap justify-center gap-2" role="group" aria-label="Filter kategori bantuan">
            @foreach (['all' => 'Semua Topik', 'simulasi' => 'Simulasi & NAV', 'robo' => 'Robo-Advisor', 'edukasi' => 'Akademi', 'akun' => 'Akun & Streak'] as $key => $label)
                <button
                    wire:key="help-cat-{{ $key }}"
                    type="button"
                    wire:click="setCategory('{{ $key }}')"
                    wire:loading.attr="disabled"
                    aria-pressed="{{ $category === $key ? 'true' : 'false' }}"
                    class="min-h-[44px] px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors border {{ $category === $key ? 'bg-primary-600 text-white border-primary-600' : 'bg-white dark:bg-dark-surface text-slate-700 dark:text-slate-200 border-slate-200 dark:border-white/10 hover:border-primary-500' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div wire:loading wire:target="search,setCategory" role="status" class="text-center text-xs font-bold text-primary-700 dark:text-primary-300">
            Mencari topik bantuan...
        </div>

        @if (empty($faqs))
            <div class="surface-card p-10 rounded-2xl text-center">
                <span class="material-symbols-rounded text-4xl text-slate-500 dark:text-slate-400 mb-2" aria-hidden="true">search_off</span>
                <p class="font-bold text-slate-800 dark:text-slate-200">Topik tidak ditemukan</p>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">Coba kata kunci lain atau pilih kategori Semua Topik.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($faqs as $index => $faq)
                    <div wire:key="faq-item-{{ md5($faq['question']) }}" x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }" class="surface-card rounded-xl overflow-hidden">
                        <button
                            type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            class="w-full min-h-[52px] p-5 text-left flex items-center justify-between gap-4 hover:bg-slate-50 dark:hover:bg-white/5 transition-colors"
                        >
                            <span class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white">{{ $faq['question'] }}</span>
                            <span class="material-symbols-rounded text-slate-600 dark:text-slate-400 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180 text-primary-600 dark:text-primary-400' : ''" aria-hidden="true">expand_more</span>
                        </button>
                        <div x-show="open" x-transition class="px-5 pb-5 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-white/5 pt-3">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="surface-card p-6 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">Informasi Legal &amp; Ketentuan</h2>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">Pelajari batasan simulasi edukasi dan cara data akun dikelola.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('terms') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold bg-slate-100 dark:bg-white/10 text-slate-800 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-white/20 transition-colors">
                    Syarat &amp; Ketentuan
                </a>
                <a href="{{ route('privacy') }}" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-lg text-xs font-bold bg-slate-100 dark:bg-white/10 text-slate-800 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-white/20 transition-colors">
                    Kebijakan Privasi
                </a>
            </div>
        </div>
    </div>
</div>
