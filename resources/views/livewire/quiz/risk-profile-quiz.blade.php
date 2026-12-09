<div class="py-4 sm:py-8">
    <div class="max-w-3xl mx-auto space-y-8">

        <div class="text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-2">
                Pemetaan Profil Risiko
            </p>
            <h1 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-3">
                Kenali Profil Risiko Kamu
            </h1>
            <p class="text-sm sm:text-base font-medium text-slate-600 dark:text-slate-400">
                Jawab {{ count($questions) }} pertanyaan singkat ini agar alokasi portofolio virtual disesuaikan dengan toleransi risikomu.
            </p>
        </div>

        @if (session()->has('error'))
            <div role="alert" class="p-4 sm:p-5 rounded-xl flex items-center bg-risk-50 dark:bg-risk-900/20 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                <span class="material-symbols-rounded mr-3 shrink-0 text-[22px]" aria-hidden="true">error</span>
                <span class="font-bold text-sm sm:text-base">{{ session('error') }}</span>
            </div>
        @endif

        <div>
            <div class="flex items-center justify-between mb-2.5">
                <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 tabular-nums">
                    Progress Kuis: {{ count($selectedAnswers) }} / {{ count($questions) }}
                </span>
                <span class="text-xs sm:text-sm font-extrabold tabular-nums px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300">
                    {{ count($questions) > 0 ? round((count($selectedAnswers) / count($questions)) * 100) : 0 }}%
                </span>
            </div>
            <div class="w-full rounded-full h-2.5 overflow-hidden bg-slate-200 dark:bg-slate-700">
                <div class="h-full rounded-full transition-all duration-300 ease-out bg-primary-600" style="width: {{ count($questions) > 0 ? (count($selectedAnswers) / count($questions)) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div class="space-y-5 sm:space-y-6">
            @foreach ($questions as $index => $question)
                <fieldset wire:key="risk-q-{{ $question['id'] }}" class="surface-card p-4 xs:p-5 sm:p-8 rounded-2xl">
                    <legend class="sr-only">Pertanyaan {{ $index + 1 }}: {{ $question['text'] }}</legend>
                    <div class="flex items-start gap-3 sm:gap-4 mb-4 sm:mb-5">
                        <span class="shrink-0 w-8 h-8 sm:w-9 sm:h-9 rounded-lg flex items-center justify-center font-bold text-xs sm:text-sm bg-primary-600 text-white mt-0.5 tabular-nums" aria-hidden="true">
                            {{ $index + 1 }}
                        </span>
                        <h2 class="font-display text-base xs:text-lg sm:text-xl font-bold leading-relaxed text-slate-900 dark:text-white">
                            {{ $question['text'] }}
                        </h2>
                    </div>

                    <div class="grid gap-2.5 sm:gap-3 pl-0 sm:pl-13">
                        @foreach ($question['options'] as $option)
                            @php
                                $isSelected = isset($selectedAnswers[$question['id']]) && $selectedAnswers[$question['id']] === $option['score'];
                            @endphp
                            <button
                                wire:key="risk-q-{{ $question['id'] }}-opt-{{ $option['score'] }}"
                                type="button"
                                wire:click="selectAnswer({{ $question['id'] }}, {{ $option['score'] }})"
                                aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                class="w-full min-h-[48px] text-left p-3.5 sm:p-4 rounded-xl border-2 transition-colors relative {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/25 border-primary-600 text-primary-800 dark:text-primary-200' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-400 dark:hover:border-primary-500 text-slate-800 dark:text-slate-200' }}"
                            >
                                <span class="font-bold text-sm sm:text-base block pr-8">{{ $option['label'] }}</span>
                                @if ($isSelected)
                                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-primary-700 dark:text-primary-300" aria-hidden="true">
                                        <span class="material-symbols-rounded text-xl">check_circle</span>
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <div class="pt-2 text-center">
            <button
                type="button"
                wire:click="submit"
                wire:loading.attr="disabled"
                class="w-full sm:w-auto min-h-[48px] px-8 py-3.5 rounded-lg text-white font-bold text-base transition-colors inline-flex items-center justify-center gap-2 {{ count($selectedAnswers) < count($questions) ? 'opacity-60 bg-slate-500 dark:bg-slate-700' : 'bg-primary-600 hover:bg-primary-700' }}"
                {{ count($selectedAnswers) < count($questions) ? 'disabled' : '' }}
            >
                <span wire:loading.remove wire:target="submit">Lihat Hasil Profil Risiko</span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <span class="material-symbols-rounded animate-spin text-[18px]" aria-hidden="true">refresh</span>
                    Memproses...
                </span>
            </button>

            @if (count($selectedAnswers) < count($questions))
                <p class="mt-3 text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-400">
                    Jawab {{ count($questions) - count($selectedAnswers) }} pertanyaan lagi untuk melanjutkan.
                </p>
            @endif
        </div>
    </div>
</div>
