<div class="py-4 sm:py-8">
    <div class="max-w-3xl mx-auto space-y-8">

        {{-- Header --}}
        <div class="text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-5 text-xs sm:text-sm font-semibold text-accent-600 dark:text-accent-400 border border-accent-200 dark:border-accent-900/50 mx-auto">
                <span class="material-symbols-rounded text-lg">psychology</span>
                Kenali Dirimu Sendiri
            </div>
            <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-3">
                Kenali Profil Risiko Lo 🎯
            </h1>
            <p class="text-sm sm:text-lg font-medium text-slate-500 dark:text-slate-400">
                Jawab {{ count($questions) }} pertanyaan singkat ini biar kita tahu gaya investasi yang cocok buat lo.
            </p>
        </div>

        {{-- Error Flash --}}
        @if (session()->has('error'))
            <div class="p-4 sm:p-5 rounded-2xl flex items-center shadow-sm bg-risk-50 dark:bg-risk-900/20 text-risk-600 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                <span class="material-symbols-rounded mr-3 shrink-0 text-[24px]">error</span>
                <span class="font-bold text-sm sm:text-base">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Progress indicator --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 tabular-nums">
                    Progress Kuis: {{ count($selectedAnswers) }} / {{ count($questions) }}
                </span>
                <span class="text-xs sm:text-sm font-extrabold tabular-nums px-3 py-1 rounded-full shadow-sm bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400">
                    {{ count($questions) > 0 ? round((count($selectedAnswers) / count($questions)) * 100) : 0 }}%
                </span>
            </div>
            <div class="w-full rounded-full h-3 overflow-hidden bg-slate-200 dark:bg-slate-700">
                <div class="h-full rounded-full transition-all duration-500 ease-out bg-gradient-to-r from-primary-400 to-primary-600 shadow-glow-primary" style="width: {{ count($questions) > 0 ? (count($selectedAnswers) / count($questions)) * 100 : 0 }}%"></div>
            </div>
        </div>

        {{-- Questions --}}
        <div class="space-y-5 sm:space-y-7">
            @foreach ($questions as $index => $question)
                <div class="glass-card p-4 xs:p-5 sm:p-8 rounded-3xl">
                    <div class="flex items-start gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <span class="shrink-0 w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center font-bold text-xs sm:text-sm bg-primary-600 text-white shadow-glow-primary mt-0.5 tabular-nums">
                            {{ $index + 1 }}
                        </span>
                        <h2 class="font-display text-base xs:text-lg sm:text-xl font-bold leading-relaxed text-slate-900 dark:text-white">
                            {{ $question['text'] }}
                        </h2>
                    </div>

                    <div class="grid gap-2.5 sm:gap-3.5 pl-0 sm:pl-14">
                        @foreach ($question['options'] as $option)
                            @php
                                $isSelected = isset($selectedAnswers[$question['id']]) && $selectedAnswers[$question['id']] === $option['score'];
                            @endphp
                            <button
                                type="button"
                                wire:click="selectAnswer({{ $question['id'] }}, {{ $option['score'] }})"
                                class="w-full text-left p-3.5 sm:p-5 rounded-2xl border-2 transition-all duration-200 relative overflow-hidden group cursor-pointer {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/25 border-primary-500 text-primary-700 dark:text-primary-300 shadow-md shadow-primary-500/10' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-300 dark:hover:border-primary-700 text-slate-700 dark:text-slate-300' }}"
                            >
                                <span class="font-bold text-sm sm:text-base relative z-10 block pr-8">{{ $option['label'] }}</span>
                                @if ($isSelected)
                                    <div class="absolute right-3.5 sm:right-4 top-1/2 -translate-y-1/2 z-10 text-primary-600 dark:text-primary-400">
                                        <span class="material-symbols-rounded text-xl sm:text-2xl">check_circle</span>
                                    </div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Submit Button --}}
        <div class="pt-2 text-center">
            <button
                type="button"
                wire:click="submit"
                wire:loading.attr="disabled"
                class="w-full sm:w-auto px-6 sm:px-10 py-3.5 sm:py-4 rounded-2xl text-white font-extrabold text-base sm:text-lg transition-all duration-200 shadow-md flex items-center justify-center gap-2 mx-auto {{ count($selectedAnswers) < count($questions) ? 'opacity-50 cursor-not-allowed bg-slate-400 dark:bg-slate-700' : 'cursor-pointer bg-primary-600 hover:bg-primary-500 hover:-translate-y-0.5 hover:shadow-glow-primary' }}"
                {{ count($selectedAnswers) < count($questions) ? 'disabled' : '' }}
            >
                <span wire:loading.remove wire:target="submit">Lihat Profil Risiko Gue →</span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <span class="material-symbols-rounded animate-spin">refresh</span>
                    Memproses...
                </span>
            </button>

            @if (count($selectedAnswers) < count($questions))
                <p class="mt-3 text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400">
                    Jawab {{ count($questions) - count($selectedAnswers) }} pertanyaan lagi untuk bisa submit
                </p>
            @endif
        </div>
    </div>
</div>
