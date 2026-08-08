<div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-10 text-center transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mb-4" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                Edukasi Finansial 📚
            </h1>
            <p class="text-lg font-medium max-w-2xl mx-auto" style="color: var(--color-text-secondary);">
                Pahami dasar-dasar investasi sebelum lo mulai. Belajar dulu, baru cuan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach ($modules as $index => $module)
                @php
                    $isCompleted = $module->userProgress->isNotEmpty();
                    $delay = ($index % 3) * 150 + 100;
                @endphp
                <a href="{{ route('learn.show', $module->id) }}" wire:navigate class="block transition-all duration-700 transform hover:-translate-y-2 hover:scale-[1.02] group" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-12 opacity-0'" style="transition-delay: {{ $delay }}ms;">
                    <div class="h-full p-6 sm:p-8 rounded-3xl flex flex-col justify-between glass" style="box-shadow: var(--shadow-md);">
                        <div>
                            <div class="flex items-center justify-between mb-6">
                                <span class="px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider rounded-full shadow-sm" style="background-color: var(--color-brand-50); color: var(--color-interactive-primary);">
                                    Modul {{ $module->order }}
                                </span>
                                @if ($isCompleted)
                                    <span class="text-sm font-bold flex items-center gap-1 px-3 py-1 rounded-full" style="background-color: var(--badge-earned-bg); color: var(--color-positive);">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        Selesai
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-2xl font-bold mb-3 tracking-tight group-hover:text-brand-600 transition-colors" style="font-family: var(--font-heading); color: var(--color-text-primary);">
                                {{ $module->title }}
                            </h2>
                            <p class="text-sm line-clamp-3 font-medium leading-relaxed" style="color: var(--color-text-secondary);">
                                {{ \Illuminate\Support\Str::limit(strip_tags(Str::markdown($module->content)), 100) }}
                            </p>
                        </div>
                        <div class="mt-6 pt-4 border-t flex justify-between items-center" style="border-color: var(--color-border-default);">
                            <span class="text-sm font-bold transition-transform group-hover:translate-x-1" style="color: var(--color-interactive-primary);">
                                {{ $isCompleted ? 'Baca Lagi →' : 'Mulai Belajar →' }}
                            </span>
                            <div class="w-8 h-8 rounded-full flex items-center justify-center transition-colors" style="background-color: var(--color-brand-50); color: var(--color-brand-600);">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
