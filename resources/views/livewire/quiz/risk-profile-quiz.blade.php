<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center mb-10 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                Kenali Profil Risiko Lo 🎯
            </h1>
            <p class="mt-3 text-lg font-medium" style="color: var(--color-text-secondary);">
                Jawab 6 pertanyaan singkat ini biar kita tahu gaya investasi yang cocok buat lo.
            </p>
        </div>

        {{-- Error Flash --}}
        @if (session()->has('error'))
            <div class="mb-8 p-5 rounded-2xl flex items-center shadow-sm" style="background-color: var(--badge-locked-bg); color: var(--color-negative);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span class="font-bold">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Progress indicator --}}
        <div class="mb-10 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-bold uppercase tracking-wider" style="color: var(--color-text-secondary);">
                    Progress Kuis: {{ count($selectedAnswers) }} / {{ count($questions) }}
                </span>
                <span class="text-sm font-extrabold tabular-nums px-3 py-1 rounded-full shadow-sm" style="background-color: var(--color-brand-50); color: var(--color-interactive-primary);">
                    {{ count($questions) > 0 ? round((count($selectedAnswers) / count($questions)) * 100) : 0 }}%
                </span>
            </div>
            <div class="w-full rounded-full h-3 overflow-hidden" style="background-color: var(--color-bg-secondary); border: 1px solid var(--color-border-default);">
                <div class="h-full rounded-full transition-all duration-700 ease-out" style="width: {{ count($questions) > 0 ? (count($selectedAnswers) / count($questions)) * 100 : 0 }}%; background-image: var(--gradient-brand);"></div>
            </div>
        </div>

        {{-- Questions --}}
        <div class="space-y-6 sm:space-y-8">
            @foreach ($questions as $index => $question)
                @php $delay = ($index * 150) + 200; @endphp
                <div class="p-6 sm:p-8 rounded-3xl glass transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="box-shadow: var(--shadow-md); transition-delay: {{ $delay }}ms;">
                    <h2 class="text-xl font-bold mb-6 leading-relaxed flex items-start" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full mr-4 flex-shrink-0 text-sm shadow-sm" style="background-color: var(--color-interactive-primary); color: white;">
                            {{ $index + 1 }}
                        </span>
                        <span class="pt-1">{{ $question['text'] }}</span>
                    </h2>

                    <div class="grid gap-3 sm:gap-4 pl-0 sm:pl-12">
                        @foreach ($question['options'] as $option)
                            @php
                                $isSelected = isset($selectedAnswers[$question['id']]) && $selectedAnswers[$question['id']] === $option['score'];
                            @endphp
                            <button
                                wire:click="selectAnswer({{ $question['id'] }}, {{ $option['score'] }})"
                                class="w-full text-left p-4 sm:p-5 rounded-2xl border-2 transition-all duration-300 hover:shadow-md hover:-translate-y-1 relative overflow-hidden group"
                                style="
                                    background-color: {{ $isSelected ? 'var(--color-brand-50)' : 'var(--color-bg-secondary)' }};
                                    border-color: {{ $isSelected ? 'var(--color-interactive-primary)' : 'transparent' }};
                                    color: {{ $isSelected ? 'var(--color-interactive-primary)' : 'var(--color-text-primary)' }};
                                "
                            >
                                <span class="font-bold text-base sm:text-lg relative z-10">{{ $option['label'] }}</span>
                                @if ($isSelected)
                                    <div class="absolute inset-0 bg-brand-100 opacity-20 z-0"></div>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 z-10">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Submit Button --}}
        <div class="mt-12 text-center transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ count($questions) * 150 + 200 }}ms;">
            <button
                wire:click="submit"
                wire:loading.attr="disabled"
                class="w-full sm:w-auto px-10 py-4 rounded-2xl text-white font-extrabold text-lg transition-all duration-300 shadow-lg {{ count($selectedAnswers) < count($questions) ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105 hover:-translate-y-1' }}"
                style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand); font-family: var(--font-heading);"
                {{ count($selectedAnswers) < count($questions) ? 'disabled' : '' }}
            >
                <span wire:loading.remove>Lihat Profil Risiko Gue →</span>
                <span wire:loading>Memproses...</span>
            </button>

            @if (count($selectedAnswers) < count($questions))
                <p class="mt-4 text-sm font-medium" style="color: var(--color-text-secondary);">
                    Jawab {{ count($questions) - count($selectedAnswers) }} pertanyaan lagi untuk bisa submit
                </p>
            @endif
        </div>
    </div>
</div>
