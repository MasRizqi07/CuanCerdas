<div class="py-4 sm:py-6">
    <div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

        <div class="text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-primary-700 dark:text-primary-300 mb-2">
                Kompetisi Simulasi Virtual
            </p>
            <h1 class="font-display heading-page font-extrabold text-slate-900 dark:text-white mb-2">
                Papan Peringkat Investasi
            </h1>
            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 max-w-xl mx-auto">
                Peringkat dihitung berdasarkan persentase return simulasi masing-masing portofolio. Nama disamarkan demi privasi.
            </p>
        </div>

        <div class="flex flex-wrap justify-center gap-2" role="group" aria-label="Filter profil peringkat">
            @foreach (['all' => 'Semua Profil', 'konservatif' => 'Konservatif', 'moderat' => 'Moderat', 'agresif' => 'Agresif'] as $key => $label)
                <button
                    wire:key="lb-filter-{{ $key }}"
                    type="button"
                    wire:click="setFilter('{{ $key }}')"
                    wire:loading.attr="disabled"
                    aria-pressed="{{ $profileFilter === $key ? 'true' : 'false' }}"
                    class="min-h-[44px] px-4 py-2 rounded-lg text-xs sm:text-sm font-bold transition-colors border {{ $profileFilter === $key ? 'bg-primary-600 text-white border-primary-600' : 'bg-white dark:bg-dark-surface text-slate-700 dark:text-slate-200 border-slate-200 dark:border-white/10 hover:border-primary-500' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div wire:loading wire:target="setFilter" role="status" class="text-center text-xs font-bold text-primary-700 dark:text-primary-300">
            Memperbarui peringkat...
        </div>

        @if (empty($rankings))
            <div class="surface-card p-10 rounded-2xl text-center">
                <span class="material-symbols-rounded text-4xl text-slate-500 dark:text-slate-400 mb-3" aria-hidden="true">leaderboard</span>
                <h2 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Belum Ada Peserta di Kategori Ini</h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">Mulai simulasi portofoliomu untuk tampil di papan peringkat.</p>
                <a href="{{ route('simulation.start') }}" wire:navigate class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 rounded-lg font-bold text-sm text-white bg-primary-600 hover:bg-primary-700 transition-colors">
                    Mulai Simulasi Portofolio
                </a>
            </div>
        @else
            @if (count($topThree) >= 1)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    @foreach ([1 => 1, 0 => 0, 2 => 2] as $slot => $idx)
                        @if (isset($topThree[$idx]))
                            @php
                                $item = $topThree[$idx];
                                $isFirst = $item['rank'] === 1;
                                $isSecond = $item['rank'] === 2;
                                $ringClass = $isFirst ? 'border-amber-500 bg-amber-50/60 dark:bg-amber-900/20 sm:order-2' : ($isSecond ? 'border-slate-300 dark:border-slate-600 sm:order-1' : 'border-orange-300 dark:border-orange-700 sm:order-3');
                                $badgeClass = $isFirst ? 'bg-amber-800 text-white' : ($isSecond ? 'bg-slate-700 text-white' : 'bg-orange-700 text-white');
                            @endphp
                            <div wire:key="lb-podium-{{ $item['user_id'] }}" class="surface-card p-5 rounded-2xl border-2 text-center {{ $ringClass }} {{ $isFirst ? 'sm:py-7' : '' }}">
                                <div class="inline-flex items-center justify-center px-3 py-1 rounded-full font-display font-extrabold text-xs mb-3 tabular-nums {{ $badgeClass }}">
                                    #{{ $item['rank'] }}
                                </div>
                                <div class="w-12 h-12 mx-auto rounded-xl bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 font-display font-extrabold text-base flex items-center justify-center mb-3">
                                    {{ $item['initials'] }}
                                </div>
                                <p class="font-bold text-slate-900 dark:text-white truncate">
                                    {{ $item['user_id'] === $currentUserId ? $item['display_name'].' (Kamu)' : $item['display_name'] }}
                                </p>
                                <p class="text-xs text-slate-600 dark:text-slate-400 capitalize mb-2">{{ $item['profile_type'] }}</p>
                                <p class="font-display font-extrabold text-lg tabular-nums {{ $item['return_percentage'] >= 0 ? 'text-accent-700 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
                                    {{ $item['return_percentage'] >= 0 ? '+' : '' }}{{ number_format($item['return_percentage'], 2) }}%
                                </p>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            @if ($myEntry)
                <div class="p-4 sm:p-5 rounded-2xl bg-primary-700 text-white flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-lg bg-white/15 flex items-center justify-center font-display font-extrabold tabular-nums">
                            #{{ $myEntry['rank'] }}
                        </span>
                        <div>
                            <p class="font-bold text-sm sm:text-base">Posisi Kamu Saat Ini</p>
                            <p class="text-xs text-primary-100 capitalize">Profil {{ $myEntry['profile_type'] }} · {{ $myEntry['badge_count'] }} badge</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-display font-extrabold text-lg tabular-nums">
                            {{ $myEntry['return_percentage'] >= 0 ? '+' : '' }}{{ number_format($myEntry['return_percentage'], 2) }}%
                        </p>
                        <p class="text-xs text-primary-100 tabular-nums">Rp {{ number_format($myEntry['current_value'], 0, ',', '.') }}</p>
                    </div>
                </div>
            @endif

            <div class="surface-card rounded-2xl overflow-hidden">
                <div class="divide-y divide-slate-200 dark:divide-white/10">
                    @foreach ($rankings as $entry)
                        @php $isMe = $entry['user_id'] === $currentUserId; @endphp
                        <div wire:key="lb-row-{{ $entry['user_id'] }}" class="p-4 sm:px-6 flex items-center justify-between gap-3 {{ $isMe ? 'bg-primary-50 dark:bg-primary-900/20' : '' }}">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <span class="w-7 text-center font-display font-extrabold text-sm tabular-nums {{ $entry['rank'] <= 3 ? 'text-amber-800 dark:text-amber-400' : 'text-slate-600 dark:text-slate-400' }}">
                                    {{ $entry['rank'] }}
                                </span>
                                <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-white/10 text-slate-800 dark:text-slate-200 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $entry['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-slate-900 dark:text-white truncate">
                                        {{ $entry['display_name'] }}
                                        @if ($isMe)
                                            <span class="ml-1.5 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-primary-600 text-white">Kamu</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 capitalize">
                                        {{ $entry['profile_type'] }} · {{ $entry['days_active'] }} hari aktif · {{ $entry['badge_count'] }} badge
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-display font-extrabold text-sm sm:text-base tabular-nums {{ $entry['return_percentage'] >= 0 ? 'text-accent-700 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
                                    {{ $entry['return_percentage'] >= 0 ? '+' : '' }}{{ number_format($entry['return_percentage'], 2) }}%
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
