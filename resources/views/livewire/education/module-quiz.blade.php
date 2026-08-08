<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <a href="{{ route('learn.show', $module->id) }}" wire:navigate class="inline-flex items-center text-sm font-bold px-4 py-2 rounded-full glass hover:bg-white/20 transition-all hover:-translate-x-1" style="color: var(--color-interactive-primary);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Modul
            </a>
        </div>

        @if ($score !== null)
            {{-- Result View --}}
            <div class="p-8 sm:p-12 rounded-3xl text-center glass transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100 scale-100' : 'translate-y-12 opacity-0 scale-95'" style="box-shadow: var(--shadow-lg);">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full mb-8 shadow-sm transition-transform hover:rotate-12 hover:scale-110"
                    style="background-color: {{ $passed ? 'var(--color-growth-100)' : 'var(--color-risk-100)' }}; color: {{ $passed ? 'var(--color-growth-700)' : 'var(--color-risk-700)' }};">
                    @if ($passed)
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    @endif
                </div>

                <p class="text-sm font-extrabold uppercase tracking-wider mb-2" style="color: var(--color-text-secondary);">Hasil Kuis</p>
                <h2 class="text-5xl font-extrabold mb-4 tabular-nums tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Skor: <span style="color: {{ $passed ? 'var(--color-positive)' : 'var(--color-negative)' }}">{{ $score }}</span>
                </h2>
                
                <p class="text-xl font-medium mb-10 max-w-lg mx-auto leading-relaxed" style="color: var(--color-text-secondary);">
                    @if ($passed)
                        Mantap! Lo udah paham konsepnya. Siap lanjut ke materi berikutnya.
                    @else
                        Belum lulus (butuh 70). Santai aja, coba baca modulnya lagi dan ulangi kuisnya.
                    @endif
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button wire:click="$set('score', null)" class="px-8 py-3 rounded-2xl font-bold transition-all hover:bg-brand-50 hover:scale-105" style="border: 2px solid var(--color-interactive-primary); color: var(--color-interactive-primary);">
                        Ulangi Kuis
                    </button>
                    <a href="{{ route('learn') }}" wire:navigate class="px-8 py-3 rounded-2xl font-bold text-white transition-all hover:-translate-y-1 hover:scale-105" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                        Lanjut Modul Lain
                    </a>
                </div>
            </div>
        @else
            {{-- Quiz View --}}
            <div class="mb-10 text-center transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    Kuis: {{ $module->title }} 📝
                </h1>
                <p class="mt-3 text-lg font-medium" style="color: var(--color-text-secondary);">Jawab semua pertanyaan untuk menyelesaikan modul ini.</p>
            </div>

            @if (session()->has('error'))
                <div class="mb-8 p-5 rounded-2xl flex items-center shadow-sm" style="background-color: var(--badge-locked-bg); color: var(--color-negative);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="font-bold">{{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-6 sm:space-y-8">
                @foreach ($questions as $index => $question)
                    @php $delay = ($index * 150) + 200; @endphp
                    <div class="p-6 sm:p-8 rounded-3xl glass transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="box-shadow: var(--shadow-md); transition-delay: {{ $delay }}ms;">
                        <div class="flex items-start gap-4 mb-6">
                            <span class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm" style="background-color: var(--color-brand-100); color: var(--color-interactive-primary);">
                                {{ $index + 1 }}
                            </span>
                            <h3 class="text-xl font-bold leading-relaxed pt-1" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                                {{ $question['text'] }}
                            </h3>
                        </div>

                        <div class="grid gap-3 sm:gap-4 pl-0 sm:pl-12">
                            @foreach ($question['options'] as $option)
                                @php
                                    $isSelected = isset($answers[$question['id']]) && $answers[$question['id']] === $option['value'];
                                @endphp
                                <button
                                    wire:click="selectAnswer({{ $question['id'] }}, {{ $option['value'] }})"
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

            <div class="mt-12 text-center transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ count($questions) * 150 + 200 }}ms;">
                <button
                    wire:click="submit"
                    class="w-full sm:w-auto px-10 py-4 rounded-2xl text-white font-extrabold text-lg transition-all duration-300 shadow-lg {{ count($answers) < count($questions) ? 'opacity-50 cursor-not-allowed' : 'hover:scale-105 hover:-translate-y-1' }}"
                    style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand); font-family: var(--font-heading);"
                    {{ count($answers) < count($questions) ? 'disabled' : '' }}
                >
                    Submit Jawaban
                </button>
                @if (count($answers) < count($questions))
                    <p class="mt-4 text-sm font-medium" style="color: var(--color-text-secondary);">Jawab {{ count($questions) - count($answers) }} pertanyaan lagi untuk submit.</p>
                @endif
            </div>
        @endif
    </div>
</div>
