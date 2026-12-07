<div class="py-4 sm:py-8">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6 sm:mb-8">
            <a href="{{ route('learn.show', $module->id) }}" wire:navigate class="inline-flex items-center text-sm font-bold px-4 py-2 rounded-full glass hover:bg-white/60 dark:hover:bg-slate-800/60 transition-all text-primary-600 dark:text-primary-400">
                <span class="material-symbols-rounded mr-2 text-[18px]">arrow_back</span>
                Kembali ke Modul
            </a>
        </div>

        @if ($score !== null)
            {{-- Result View --}}
            <div class="glass-card p-6 sm:p-12 rounded-3xl text-center">

                <div class="inline-flex items-center justify-center w-20 h-20 sm:w-24 sm:h-24 rounded-full mb-6 sm:mb-8 shadow-sm {{ $passed ? 'bg-accent-100 text-accent-600 dark:bg-accent-900/30 dark:text-accent-400 shadow-glow-accent' : 'bg-orange-100 text-orange-600 dark:bg-orange-900/30 dark:text-orange-400' }}">
                    @if ($passed)
                        <span class="material-symbols-rounded text-4xl sm:text-5xl">verified</span>
                    @else
                        <span class="material-symbols-rounded text-4xl sm:text-5xl">sentiment_dissatisfied</span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm font-extrabold uppercase tracking-wider mb-2 text-slate-500 dark:text-slate-400">Hasil Kuis</p>
                <h2 class="font-display text-4xl sm:text-5xl font-extrabold mb-4 tabular-nums tracking-tight text-slate-900 dark:text-white">
                    Skor: <span class="{{ $passed ? 'text-accent-600 dark:text-accent-400' : 'text-orange-600 dark:text-orange-400' }}">{{ $score }}</span>
                </h2>

                <p class="text-base sm:text-xl font-medium mb-8 sm:mb-10 max-w-lg mx-auto leading-relaxed text-slate-600 dark:text-slate-400">
                    @if ($passed)
                        Mantap! Lo udah paham konsepnya. Modul ditandai selesai dan siap lanjut ke materi berikutnya.
                    @else
                        Belum lulus (butuh minimal 70). Santai aja, coba baca modulnya lagi dan ulangi kuisnya.
                    @endif
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
                    <button type="button" wire:click="retake" class="px-8 py-3 rounded-2xl font-bold transition-all border-2 border-primary-600 text-primary-600 hover:bg-primary-50 dark:border-primary-500 dark:text-primary-400 dark:hover:bg-primary-900/20 cursor-pointer">
                        Ulangi Kuis
                    </button>
                    <a href="{{ route('learn') }}" wire:navigate class="px-8 py-3 rounded-2xl font-bold text-white transition-all bg-primary-600 hover:bg-primary-500 shadow-md hover:shadow-glow-primary">
                        Lanjut Modul Lain
                    </a>
                </div>
            </div>
        @else
            {{-- Quiz View --}}
            <div class="mb-8 text-center">
                <h1 class="font-display text-2xl xs:text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-2 sm:mb-3">
                    Kuis: {{ $module->title }} 📝
                </h1>
                <p class="text-sm sm:text-lg font-medium text-slate-500 dark:text-slate-400">Jawab semua pertanyaan untuk menguji pemahamanmu (minimal skor 70).</p>
            </div>

            {{-- Progress Bar --}}
            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 tabular-nums">
                        Terjawab: {{ count($answers) }} / {{ count($questions) }}
                    </span>
                    <span class="text-xs sm:text-sm font-extrabold tabular-nums px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400">
                        {{ count($questions) > 0 ? round((count($answers) / count($questions)) * 100) : 0 }}%
                    </span>
                </div>
                <div class="w-full rounded-full h-2.5 overflow-hidden bg-slate-200 dark:bg-slate-700">
                    <div class="h-full rounded-full transition-all duration-500 ease-out bg-gradient-to-r from-primary-400 to-primary-600" style="width: {{ count($questions) > 0 ? (count($answers) / count($questions)) * 100 : 0 }}%"></div>
                </div>
            </div>

            @if (session()->has('error'))
                <div class="mb-6 p-4 sm:p-5 rounded-2xl flex items-center shadow-sm bg-risk-50 dark:bg-risk-900/20 text-risk-600 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                    <span class="material-symbols-rounded mr-3 shrink-0 text-[24px]">error</span>
                    <span class="font-bold text-sm sm:text-base">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-5 sm:space-y-7">
                @foreach ($questions as $index => $question)
                    <div class="glass-card p-5 sm:p-8 rounded-3xl">
                        <div class="flex items-start gap-3 sm:gap-4 mb-5 sm:mb-6">
                            <span class="shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center font-bold text-xs sm:text-sm bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 shadow-inner tabular-nums">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="font-display text-base sm:text-xl font-bold leading-relaxed pt-1 text-slate-900 dark:text-white">
                                {{ $question['text'] }}
                            </h3>
                        </div>

                        <div class="grid gap-3 sm:gap-3.5 pl-0 sm:pl-14">
                            @foreach ($question['options'] as $option)
                                @php
                                    $isSelected = isset($answers[$question['id']]) && (int) $answers[$question['id']] === (int) $option['value'];
                                @endphp
                                <button
                                    type="button"
                                    wire:click="selectAnswer({{ $question['id'] }}, {{ $option['value'] }})"
                                    class="w-full text-left p-3.5 sm:p-5 rounded-2xl border-2 transition-all duration-200 relative overflow-hidden group cursor-pointer {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/25 border-primary-500 text-primary-700 dark:text-primary-300 shadow-md shadow-primary-500/10' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-300 dark:hover:border-primary-700 text-slate-700 dark:text-slate-300' }}"
                                >
                                    <span class="font-bold text-sm sm:text-base relative z-10 block pr-8">{{ $option['label'] }}</span>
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

            <div class="mt-10 text-center">
                <button
                    type="button"
                    wire:click="submit"
                    wire:loading.attr="disabled"
                    class="w-full sm:w-auto px-8 sm:px-10 py-3.5 sm:py-4 rounded-2xl text-white font-extrabold text-base sm:text-lg transition-all duration-200 shadow-md flex items-center justify-center gap-2 mx-auto {{ count($answers) < count($questions) ? 'opacity-50 cursor-not-allowed bg-slate-400 dark:bg-slate-700' : 'cursor-pointer bg-primary-600 hover:bg-primary-500 hover:-translate-y-0.5 hover:shadow-glow-primary' }}"
                    {{ count($answers) < count($questions) ? 'disabled' : '' }}
                >
                    <span wire:loading.remove wire:target="submit">Kumpulkan Jawaban</span>
                    <span wire:loading wire:target="submit" class="flex items-center gap-2">
                        <span class="material-symbols-rounded animate-spin">refresh</span>
                        Memeriksa...
                    </span>
                </button>
                @if (count($answers) < count($questions))
                    <p class="mt-3 text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">Jawab {{ count($questions) - count($answers) }} pertanyaan lagi untuk submit.</p>
                @endif
            </div>
        @endif
    </div>
</div>
