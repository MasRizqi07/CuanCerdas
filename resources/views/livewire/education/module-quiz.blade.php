<div class="py-4 sm:py-8">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6 sm:mb-8">
            <a href="{{ route('learn.show', $module->id) }}" wire:navigate class="inline-flex items-center min-h-[44px] text-sm font-bold px-4 py-2 rounded-lg bg-white dark:bg-dark-surface border border-slate-200 dark:border-white/10 hover:border-primary-500 transition-colors text-primary-700 dark:text-primary-300">
                <span class="material-symbols-rounded mr-2 text-[18px]" aria-hidden="true">arrow_back</span>
                Kembali ke Modul
            </a>
        </div>

        @if ($score !== null)
            <div class="surface-card p-6 sm:p-12 rounded-2xl text-center">

                <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl mb-6 {{ $passed ? 'bg-accent-100 text-accent-700 dark:bg-accent-900/30 dark:text-accent-400' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' }}">
                    @if ($passed)
                        <span class="material-symbols-rounded text-4xl" aria-hidden="true">verified</span>
                    @else
                        <span class="material-symbols-rounded text-4xl" aria-hidden="true">sentiment_dissatisfied</span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm font-extrabold uppercase tracking-wider mb-2 text-slate-600 dark:text-slate-400">Hasil Kuis</p>
                <h1 class="font-display text-4xl sm:text-5xl font-extrabold mb-4 tabular-nums tracking-tight text-slate-900 dark:text-white">
                    Skor: <span class="{{ $passed ? 'text-accent-700 dark:text-accent-400' : 'text-orange-700 dark:text-orange-400' }}">{{ $score }}</span>
                </h1>

                <p class="text-base sm:text-lg font-medium mb-8 max-w-lg mx-auto leading-relaxed text-slate-600 dark:text-slate-300">
                    @if ($passed)
                        Selamat, kamu sudah memahami konsep utama modul ini. Materi ditandai selesai dan siap lanjut ke topik berikutnya.
                    @else
                        Skor belum mencapai batas lulus minimal 70. Baca ulang ringkasan modul lalu coba kerjakan kuis kembali.
                    @endif
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
                    <button type="button" wire:click="retake" class="min-h-[44px] px-7 py-2.5 rounded-lg font-bold transition-colors border-2 border-primary-600 text-primary-700 hover:bg-primary-50 dark:border-primary-400 dark:text-primary-300 dark:hover:bg-primary-900/20">
                        Ulangi Kuis
                    </button>
                    <a href="{{ route('learn') }}" wire:navigate class="inline-flex items-center justify-center min-h-[44px] px-7 py-2.5 rounded-lg font-bold text-white transition-colors bg-primary-600 hover:bg-primary-700">
                        Lanjut Modul Lain
                    </a>
                </div>
            </div>
        @else
            <div class="mb-8 text-center">
                <h1 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-2">
                    Kuis: {{ $module->title }}
                </h1>
                <p class="text-sm sm:text-base font-medium text-slate-600 dark:text-slate-400">
                    Jawab seluruh pertanyaan untuk menguji pemahamanmu dengan syarat lulus minimal skor 70.
                </p>
            </div>

            <div class="mb-8">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 tabular-nums">
                        Terjawab: {{ count($answers) }} / {{ count($questions) }}
                    </span>
                    <span class="text-xs sm:text-sm font-extrabold tabular-nums px-3 py-1 rounded-full bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300">
                        {{ count($questions) > 0 ? round((count($answers) / count($questions)) * 100) : 0 }}%
                    </span>
                </div>
                <div class="w-full rounded-full h-2.5 overflow-hidden bg-slate-200 dark:bg-slate-700">
                    <div class="h-full rounded-full transition-all duration-300 ease-out bg-primary-600" style="width: {{ count($questions) > 0 ? (count($answers) / count($questions)) * 100 : 0 }}%"></div>
                </div>
            </div>

            @if (session()->has('error'))
                <div role="alert" class="mb-6 p-4 rounded-xl flex items-center bg-risk-50 dark:bg-risk-900/20 text-risk-700 dark:text-risk-400 border border-risk-200 dark:border-risk-900/50">
                    <span class="material-symbols-rounded mr-3 shrink-0 text-[22px]" aria-hidden="true">error</span>
                    <span class="font-bold text-sm sm:text-base">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-5 sm:space-y-6">
                @foreach ($questions as $index => $question)
                    <fieldset wire:key="lit-q-{{ $question['id'] }}" class="surface-card p-5 sm:p-8 rounded-2xl">
                        <legend class="sr-only">Pertanyaan {{ $index + 1 }}: {{ $question['text'] }}</legend>
                        <div class="flex items-start gap-3 sm:gap-4 mb-5">
                            <span class="shrink-0 w-9 h-9 rounded-lg flex items-center justify-center font-bold text-xs sm:text-sm bg-primary-100 dark:bg-primary-900/30 text-primary-700 dark:text-primary-300 tabular-nums" aria-hidden="true">
                                {{ $index + 1 }}
                            </span>
                            <h2 class="font-display text-base sm:text-xl font-bold leading-relaxed pt-0.5 text-slate-900 dark:text-white">
                                {{ $question['text'] }}
                            </h2>
                        </div>

                        <div class="grid gap-3 pl-0 sm:pl-13">
                            @foreach ($question['options'] as $option)
                                @php
                                    $isSelected = isset($answers[$question['id']]) && (int) $answers[$question['id']] === (int) $option['value'];
                                @endphp
                                <button
                                    wire:key="lit-q-{{ $question['id'] }}-opt-{{ $option['value'] }}"
                                    type="button"
                                    wire:click="selectAnswer({{ $question['id'] }}, {{ $option['value'] }})"
                                    aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                    class="w-full min-h-[48px] text-left p-3.5 sm:p-4 rounded-xl border-2 transition-colors relative {{ $isSelected ? 'bg-primary-50 dark:bg-primary-900/25 border-primary-600 text-primary-800 dark:text-primary-200' : 'bg-white dark:bg-dark-surface border-slate-200 dark:border-dark-border hover:border-primary-400 dark:hover:border-primary-500 text-slate-800 dark:text-slate-200' }}"
                                >
                                    <span class="font-bold text-sm sm:text-base block pr-8">{{ $option['label'] }}</span>
                                    @if ($isSelected)
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-primary-700 dark:text-primary-300" aria-hidden="true">
                                            <span class="material-symbols-rounded">check_circle</span>
                                        </span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>

            <div class="mt-8 text-center">
                <button
                    type="button"
                    wire:click="submit"
                    wire:loading.attr="disabled"
                    class="w-full sm:w-auto min-h-[48px] px-8 py-3.5 rounded-lg text-white font-bold text-base transition-colors inline-flex items-center justify-center gap-2 {{ count($answers) < count($questions) ? 'opacity-60 bg-slate-500 dark:bg-slate-700' : 'bg-primary-600 hover:bg-primary-700' }}"
                    {{ count($answers) < count($questions) ? 'disabled' : '' }}
                >
                    <span wire:loading.remove wire:target="submit">Kumpulkan Jawaban</span>
                    <span wire:loading wire:target="submit" class="flex items-center gap-2">
                        <span class="material-symbols-rounded animate-spin text-[18px]" aria-hidden="true">refresh</span>
                        Memeriksa...
                    </span>
                </button>
                @if (count($answers) < count($questions))
                    <p class="mt-3 text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-400">
                        Jawab {{ count($questions) - count($answers) }} pertanyaan lagi untuk mengirim jawaban.
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>
