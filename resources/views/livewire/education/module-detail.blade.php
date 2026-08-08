<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-8 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
            <a href="{{ route('learn') }}" wire:navigate class="inline-flex items-center text-sm font-bold px-4 py-2 rounded-full glass hover:bg-white/20 transition-all hover:-translate-x-1" style="color: var(--color-interactive-primary);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Modul
            </a>
        </div>

        @if (session()->has('success'))
            <div class="mb-8 p-4 sm:p-5 rounded-2xl flex items-center shadow-sm transition-all duration-500 transform animate-float-fast" style="background-color: var(--badge-earned-bg); color: var(--color-positive);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-bold text-sm sm:text-base">{{ session('success') }}</span>
            </div>
        @endif

        <div class="p-6 sm:p-10 rounded-3xl glass transition-all duration-700 delay-150 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'" style="box-shadow: var(--shadow-lg);">
            <div class="mb-10 pb-8 border-b" style="border-color: var(--color-border-default);">
                <span class="px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider rounded-full mb-6 inline-block shadow-sm" style="background-color: var(--color-brand-50); color: var(--color-interactive-primary);">
                    Modul {{ $module->order }}
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight mt-2 leading-tight" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                    {{ $module->title }}
                </h1>
            </div>

            <div class="prose prose-lg sm:prose-xl max-w-none prose-headings:font-extrabold prose-headings:tracking-tight prose-a:text-brand-600 prose-a:font-semibold prose-img:rounded-2xl" style="font-family: var(--font-body); color: var(--color-text-primary);">
                {!! Str::markdown($module->content) !!}
            </div>
            
            <div class="mt-16 pt-8 flex flex-col sm:flex-row items-center justify-between gap-6 border-t" style="border-color: var(--color-border-default);">
                @if ($isCompleted)
                    <div class="inline-flex items-center px-6 py-3 rounded-2xl font-bold shadow-sm" style="background-color: var(--badge-earned-bg); color: var(--color-positive);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        Selesai ✓
                    </div>
                @else
                    <button wire:click="markAsCompleted" class="w-full sm:w-auto px-8 py-3 rounded-2xl font-bold text-white transition-all hover:scale-105 hover:-translate-y-1" style="background-image: var(--gradient-brand); box-shadow: var(--shadow-glow-brand);">
                        Tandai Selesai
                    </button>
                @endif

                @if ($module->quiz)
                    <a href="{{ route('learn.quiz', $module->id) }}" wire:navigate class="w-full sm:w-auto text-center px-8 py-3 rounded-2xl font-bold transition-all hover:bg-brand-50" style="border: 2px solid var(--color-interactive-primary); color: var(--color-interactive-primary);">
                        Ikuti Kuis Modul Ini →
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
