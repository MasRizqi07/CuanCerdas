<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header --}}
        <div class="text-center mb-10 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass mb-6 text-sm font-semibold text-accent-600 dark:text-accent-400 border border-accent-200 dark:border-accent-900/50 mx-auto">
                <span class="material-symbols-rounded text-lg">psychology</span>
                Kenali Dirimu Sendiri
            </div>
            <h1 class="font-display text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-4">
                Kenali Profil Risiko Lo 🎯
            </h1>
            <p class="text-lg font-medium text-slate-500 dark:text-slate-400">
                Jawab 6 pertanyaan singkat ini biar kita tahu gaya investasi yang cocok buat lo.
            </p>
        </div>

        {{-- Error Flash --}}
        @if (session()->has('error'))
            <div class="mb-8 p-5 rounded-2xl flex items-center shadow-sm bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-200 dark:border-red-900/50">
                <span class="material-symbols-rounded mr-3 flex-shrink-0 text-[24px]">error</span>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Progress indicator --}}
        <div class="mb-10 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    Progress Kuis: {{ count($selectedAnswers) }} / {{ count($questions) }}
                </span>
                <span class="text-sm font-extrabold tabular-nums px-3 py-1 rounded-full shadow-sm bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400">
                    {{ count($questions) > 0 ? round((count($selectedAnswers) / count($questions)) * 100) : 0 }}%
                </span>
            </div>
            <div class="w-full rounded-full h-3 overflow-hidden bg-slate-200 dark:bg-slate-700">
                <div class="h-full rounded-full transition-all duration-700 ease-out bg-gradient-to-r from-primary-400 to-primary-600 shadow-glow-primary" style="width: {{ count($questions) > 0 ? (count($selectedAnswers) / count($questions)) * 100 : 0 }}%"></div>
            </div>
        </div>

        {{-- Questions --}}
        <div class="space-y-6 sm:space-y-8">
            @foreach ($questions as $index => $question)
                @php $delay = ($index * 150) + 200; @endphp
                <div class="glass-card p-4 xs:p-5 sm:p-8 rounded-3xl transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ $delay }}ms;">
                    <div class="flex items-start gap-3 sm:gap-4 mb-4 sm:mb-6">
                        <span class="flex-shrink-0 w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center font-bold text-xs sm:text-sm bg-primary-600 text-white shadow-glow-primary mt-0.5">
                            {{ $index + 1 }}
                        </span>
                        <h2 class="font-display text-base xs:text-lg sm:text-xl font-bold leading-relaxed text-slate-900 dark:text-white">
                            {{ $question['text'] }}
                        </h2>
                    </div>

                    <div class="grid gap-2.5 sm:gap-4 pl-0 sm:pl-14">
                        @foreach ($question['options'] as $option)
                            @php
                                $isSelected = isset($selectedAnswers[$question['id']]) && $selectedAnswers[$question['id']] === $option['score'];
                            @endphp
                            <button
                                wire:click="selectAnswer({{ $question['id'] }}, {{ $option['score'] }})"
                                class="w-full text-left p-3.5 sm:p-5 rounded-2xl border-2 transition-all duration-300 hover:-translate-y-1 relative overflow-hidden group cursor-pointer {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/20 border-primary-500 text-primary-700 dark:text-primary-300 shadow-md shadow-primary-500/10' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-300 dark:hover:border-primary-700 text-slate-700 dark:text-slate-300' }}"
                            >
                                <span class="font-bold text-sm sm:text-lg relative z-10 pr-6 sm:pr-0">{{ $option['label'] }}</span>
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
        <div class="mt-8 sm:mt-12 text-center transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ count($questions) * 150 + 200 }}ms;">
            <button
                wire:click="submit"
                wire:loading.attr="disabled"
                class="w-full sm:w-auto px-6 sm:px-10 py-3.5 sm:py-4 rounded-2xl text-white font-extrabold text-base sm:text-lg transition-all duration-300 shadow-md flex items-center justify-center gap-2 mx-auto cursor-pointer {{ count($selectedAnswers) < count($questions) ? 'opacity-50 cursor-not-allowed bg-slate-400 dark:bg-slate-700' : 'bg-primary-600 hover:bg-primary-500 hover:scale-105 hover:-translate-y-1 hover:shadow-glow-primary' }}"
                {{ count($selectedAnswers) < count($questions) ? 'disabled' : '' }}
            >
                <span wire:loading.remove>Lihat Profil Risiko Gue →</span>
                <span wire:loading class="flex items-center gap-2">
                    <span class="material-symbols-rounded animate-spin">refresh</span>
                    Memproses...
                </span>
            </button>

            @if (count($selectedAnswers) < count($questions))
                <p class="mt-4 text-sm font-medium text-slate-500 dark:text-slate-400">
                    Jawab {{ count($questions) - count($selectedAnswers) }} pertanyaan lagi untuk bisa submit
                </p>
            @endif
        </div>
    </div>
</div>
