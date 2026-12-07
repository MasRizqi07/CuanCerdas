<div class="py-4 sm:py-6">
    <div class="max-w-4xl mx-auto space-y-8">

        <!-- Header -->
        <div class="text-center">
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-3">
                Pusat Bantuan CuanCerdas 💡
            </h1>
            <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
                Jawaban cepat seputar simulasi investasi virtual, penghitungan NAV historis, robo-advisor, dan akunmu.
            </p>
        </div>

        <!-- Search Input -->
        <div class="relative max-w-2xl mx-auto">
            <span class="material-symbols-rounded absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-2xl">search</span>
            <input
                type="search"
                wire:model.live.debounce.250ms="search"
                aria-label="Cari pertanyaan bantuan"
                placeholder="Cari topik (misal: 'NAV', 'top up', 'streak', 'hapus akun')..."
                class="w-full pl-12 pr-4 py-4 rounded-2xl border-2 border-slate-200 dark:border-white/10 bg-white dark:bg-dark-surface text-slate-900 dark:text-white font-medium focus:border-primary-500 focus:ring focus:ring-primary-500/20 shadow-sm"
            >
        </div>

        <!-- Category Filter -->
        <div class="flex flex-wrap justify-center gap-2">
            @foreach (['all' => 'Semua Topik', 'simulasi' => 'Simulasi & NAV', 'robo' => 'Robo-Advisor', 'edukasi' => 'Akademi', 'akun' => 'Akun & Streak'] as $key => $label)
                <button type="button" wire:click="setCategory('{{ $key }}')"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $category === $key ? 'bg-primary-600 text-white shadow-md' : 'glass text-slate-600 dark:text-slate-300 hover:text-primary-600' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <!-- FAQ List -->
        @if (empty($faqs))
            <div class="glass-card p-10 rounded-3xl text-center">
                <span class="material-symbols-rounded text-4xl text-slate-400 mb-2">search_off</span>
                <p class="font-bold text-slate-700 dark:text-slate-200">Topik tidak ditemukan</p>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Coba kata kunci lain atau pilih kategori Semua Topik.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($faqs as $index => $faq)
                    <div x-data="{ open: {{ $index === 0 ? 'true' : 'false' }} }" class="glass-card rounded-2xl overflow-hidden">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                class="w-full p-5 text-left flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/70 dark:hover:bg-white/5 transition-colors">
                            <span class="font-display font-bold text-sm sm:text-base text-slate-900 dark:text-white">{{ $faq['question'] }}</span>
                            <span class="material-symbols-rounded text-slate-400 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180 text-primary-500' : ''">expand_more</span>
                        </button>
                        <div x-show="open" x-transition class="px-5 pb-5 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-white/5 pt-3">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Legal Quick Links -->
        <div class="glass-card p-6 rounded-3xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">Informasi Legal &amp; Ketentuan</h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">Pelajari batasan simulasi edukasi dan cara kami menjaga privasi datamu.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('terms') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-white/20">
                    Syarat &amp; Ketentuan
                </a>
                <a href="{{ route('privacy') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-white/20">
                    Kebijakan Privasi
                </a>
            </div>
        </div>
    </div>
</div>
