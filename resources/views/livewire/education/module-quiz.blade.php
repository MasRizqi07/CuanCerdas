<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <a href="{{ route('learn.show', $module->id) }}" wire:navigate class="inline-flex items-center text-sm font-bold px-4 py-2 rounded-full glass hover:bg-white/20 transition-all hover:-translate-x-1 text-primary-600 dark:text-primary-400">
                <span class="material-symbols-rounded mr-2">arrow_back</span>
                Kembali ke Modul
            </a>
        </div>

        @if ($score !== null)
            {{-- Result View --}}
            <div class="glass-card p-8 sm:p-12 rounded-3xl text-center transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100 scale-100' : 'translate-y-12 opacity-0 scale-95'">
                
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-8 shadow-sm transition-transform hover:rotate-12 hover:scale-110 {{ $passed ? 'bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 shadow-glow-accent' : 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400 shadow-glow-amber' }}">
                    @if ($passed)
                        <span class="material-symbols-rounded text-5xl">verified</span>
                    @else
                        <span class="material-symbols-rounded text-5xl">sentiment_dissatisfied</span>
                    @endif
                </div>

                <p class="text-sm font-extrabold uppercase tracking-wider mb-2 text-slate-500 dark:text-slate-400">Hasil Kuis</p>
                <h2 class="font-display text-5xl font-extrabold mb-4 tabular-nums tracking-tight text-slate-900 dark:text-white">
                    Skor: <span class="{{ $passed ? 'text-accent-600 dark:text-accent-400' : 'text-orange-600 dark:text-orange-400' }}">{{ $score }}</span>
                </h2>
                
                <p class="text-xl font-medium mb-10 max-w-lg mx-auto leading-relaxed text-slate-600 dark:text-slate-400">
                    @if ($passed)
                        Mantap! Lo udah paham konsepnya. Siap lanjut ke materi berikutnya.
                    @else
                        Belum lulus (butuh 70). Santai aja, coba baca modulnya lagi dan ulangi kuisnya.
                    @endif
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button wire:click="$set('score', null)" class="px-8 py-3 rounded-2xl font-bold transition-all border-2 border-primary-600 text-primary-600 hover:bg-primary-50 dark:border-primary-500 dark:text-primary-400 dark:hover:bg-primary-900/20">
                        Ulangi Kuis
                    </button>
                    <a href="{{ route('learn') }}" wire:navigate class="px-8 py-3 rounded-2xl font-bold text-white transition-all hover:-translate-y-1 hover:scale-105 bg-primary-600 hover:bg-primary-500 shadow-md hover:shadow-glow-primary">
                        Lanjut Modul Lain
                    </a>
                </div>
            </div>
        @else
            {{-- Quiz View --}}
            <div class="mb-10 text-center transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-3">
                    Kuis: {{ $module->title }} 📝
                </h1>
                <p class="text-lg font-medium text-slate-500 dark:text-slate-400">Jawab semua pertanyaan untuk menyelesaikan modul ini.</p>
            </div>

            @if (session()->has('error'))
                <div class="mb-8 p-5 rounded-2xl flex items-center shadow-sm bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/50">
                    <span class="material-symbols-rounded mr-3 flex-shrink-0 text-[24px]">error</span>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-6 sm:space-y-8">
                @foreach ($questions as $index => $question)
                    @php $delay = ($index * 150) + 200; @endphp
                    <div class="glass-card p-6 sm:p-8 rounded-3xl transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ $delay }}ms;">
                        <div class="flex items-start gap-4 mb-6">
                            <span class="flex-shrink-0 w-10 h-10 rounded-xl flex items-center justify-center font-bold text-sm bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 shadow-inner">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="font-display text-xl font-bold leading-relaxed pt-1 text-slate-900 dark:text-white">
                                {{ $question['text'] }}
                            </h3>
                        </div>

                        <div class="grid gap-3 sm:gap-4 pl-0 sm:pl-14">
                            @foreach ($question['options'] as $option)
                                @php
                                    $isSelected = isset($answers[$question['id']]) && $answers[$question['id']] === $option['value'];
                                @endphp
                                <button
                                    wire:click="selectAnswer({{ $question['id'] }}, {{ $option['value'] }})"
                                    class="w-full text-left p-4 sm:p-5 rounded-2xl border-2 transition-all duration-300 hover:-translate-y-1 relative overflow-hidden group {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/20 border-primary-500 text-primary-700 dark:text-primary-300 shadow-md shadow-primary-500/10' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-300 dark:hover:border-primary-700 text-slate-700 dark:text-slate-300' }}"
                                >
                                    <span class="font-bold text-base sm:text-lg relative z-10">{{ $option['label'] }}</span>
                                    @if ($isSelected)
                                        <div class="absolute right-4 top-1/2 -translate-y-1/2 z-10 text-primary-600 dark:text-primary-400">
                                            <span class="material-symbols-rounded">check_circle</span>
                                        </div>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ count($questions) * 150 + 200 }}ms;">
                <button
                    wire:click="submit"
                    class="w-full sm:w-auto px-10 py-4 rounded-2xl text-white font-extrabold text-lg transition-all duration-300 shadow-md {{ count($answers) < count($questions) ? 'opacity-50 cursor-not-allowed bg-slate-400 dark:bg-slate-700' : 'bg-primary-600 hover:bg-primary-500 hover:scale-105 hover:-translate-y-1 hover:shadow-glow-primary' }}"
                    {{ count($answers) < count($questions) ? 'disabled' : '' }}
                >
                    Kumpulkan Jawaban
                </button>
                @if (count($answers) < count($questions))
                    <p class="mt-4 text-sm font-medium text-slate-500 dark:text-slate-400">Jawab {{ count($questions) - count($answers) }} pertanyaan lagi untuk submit.</p>
                @endif
            </div>
        @endif
    </div>
</div>
