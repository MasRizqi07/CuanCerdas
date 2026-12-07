<div class="py-4 sm:py-6">
    <div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

        <!-- Header -->
        <div class="text-center">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full glass mb-4 text-xs font-bold text-amber-600 dark:text-amber-400">
                <span class="material-symbols-rounded text-[16px]">emoji_events</span>
                Kompetisi Simulasi Virtual
            </div>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-2">
                Papan Peringkat Investasi 🏆
            </h1>
            <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
                Peringkat dihitung berdasarkan persentase return simulasi masing-masing portofolio. Nama disamarkan demi privasi.
            </p>
        </div>

        <!-- Filter Tabs -->
        <div class="flex flex-wrap justify-center gap-2">
            @foreach (['all' => 'Semua Profil', 'konservatif' => 'Konservatif', 'moderat' => 'Moderat', 'agresif' => 'Agresif'] as $key => $label)
                <button type="button" wire:click="setFilter('{{ $key }}')"
                        class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer {{ $profileFilter === $key ? 'bg-primary-600 text-white shadow-md shadow-primary-500/20' : 'glass text-slate-600 dark:text-slate-300 hover:text-primary-600' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        @if (empty($rankings))
            <div class="glass-card p-10 rounded-3xl text-center">
                <div class="text-5xl mb-3">📊</div>
                <h2 class="font-display text-xl font-bold text-slate-900 dark:text-white mb-2">Belum Ada Peserta di Kategori Ini</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Mulai simulasi portofoliomu untuk muncul di papan peringkat!</p>
                <a href="{{ route('simulation.start') }}" wire:navigate class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 shadow-md">
                    Mulai Simulasi Sekarang
                </a>
            </div>
        @else
            <!-- Top 3 Podium -->
            @if (count($topThree) >= 1)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    @foreach ([1 => 1, 0 => 0, 2 => 2] as $slot => $idx)
                        @if (isset($topThree[$idx]))
                            @php
                                $item = $topThree[$idx];
                                $isFirst = $item['rank'] === 1;
                                $isSecond = $item['rank'] === 2;
                                $ringClass = $isFirst ? 'border-amber-400 bg-amber-50/70 dark:bg-amber-900/20 sm:order-2' : ($isSecond ? 'border-slate-300 dark:border-slate-600 sm:order-1' : 'border-orange-300 dark:border-orange-700 sm:order-3');
                                $badgeClass = $isFirst ? 'bg-amber-400 text-amber-950' : ($isSecond ? 'bg-slate-300 dark:bg-slate-600 text-slate-900 dark:text-white' : 'bg-orange-400 text-orange-950');
                            @endphp
                            <div class="glass-card p-5 rounded-3xl border-2 text-center {{ $ringClass }} {{ $isFirst ? 'sm:py-7' : '' }}">
                                <div class="inline-flex items-center justify-center w-8 h-8 rounded-full font-display font-extrabold text-sm mb-3 {{ $badgeClass }}">
                                    #{{ $item['rank'] }}
                                </div>
                                <div class="w-14 h-14 mx-auto rounded-2xl bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 font-display font-extrabold text-lg flex items-center justify-center mb-3">
                                    {{ $item['initials'] }}
                                </div>
                                <p class="font-bold text-slate-900 dark:text-white truncate">
                                    {{ $item['user_id'] === $currentUserId ? $item['display_name'].' (Kamu)' : $item['display_name'] }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 capitalize mb-2">{{ $item['profile_type'] }}</p>
                                <p class="font-display font-extrabold text-lg tabular-nums {{ $item['return_percentage'] >= 0 ? 'text-accent-600 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
                                    {{ $item['return_percentage'] >= 0 ? '+' : '' }}{{ number_format($item['return_percentage'], 2) }}%
                                </p>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif

            <!-- Current User Highlight Banner -->
            @if ($myEntry)
                <div class="p-4 sm:p-5 rounded-2xl bg-primary-600 text-white shadow-lg flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center font-display font-extrabold tabular-nums">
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

            <!-- Full Table -->
            <div class="glass-card rounded-3xl overflow-hidden">
                <div class="divide-y divide-slate-200/70 dark:divide-white/10">
                    @foreach ($rankings as $entry)
                        @php $isMe = $entry['user_id'] === $currentUserId; @endphp
                        <div class="p-4 sm:px-6 flex items-center justify-between gap-3 {{ $isMe ? 'bg-primary-50/70 dark:bg-primary-900/20' : '' }}">
                            <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                                <span class="w-7 text-center font-display font-extrabold text-sm tabular-nums {{ $entry['rank'] <= 3 ? 'text-amber-500' : 'text-slate-400' }}">
                                    {{ $entry['rank'] }}
                                </span>
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-slate-200 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $entry['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-slate-900 dark:text-white truncate">
                                        {{ $entry['display_name'] }}
                                        @if ($isMe)
                                            <span class="ml-1.5 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-primary-600 text-white">Kamu</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 capitalize">
                                        {{ $entry['profile_type'] }} · {{ $entry['days_active'] }} hari aktif · {{ $entry['badge_count'] }} badge
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="font-display font-extrabold text-sm sm:text-base tabular-nums {{ $entry['return_percentage'] >= 0 ? 'text-accent-600 dark:text-accent-400' : 'text-risk-600 dark:text-risk-400' }}">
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
