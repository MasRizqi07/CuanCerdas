<x-app-layout>
    @php
        $riskProfile = auth()->user()->riskProfile;
    @endphp
    <div class="py-4 sm:py-8">
        <div class="max-w-6xl mx-auto space-y-8">
            <div>
                <h1 class="font-display heading-page font-bold mb-2 text-slate-900 dark:text-white">Pengaturan Akun</h1>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium">
                    Atur profil, ulangi kuis profil risiko, dan kelola keamanan akun simulasi investasimu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8">
                <nav class="md:col-span-3 space-y-1.5" aria-label="Bagian Pengaturan Akun">
                    <a href="#risk-profile-section" class="flex items-center gap-3 min-h-[44px] px-4 py-2.5 rounded-lg bg-primary-50 text-primary-700 dark:bg-primary-900/25 dark:text-primary-300 font-bold transition-colors">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">psychology</span>
                        Profil Risiko
                    </a>
                    <a href="#profile-info" class="flex items-center gap-3 min-h-[44px] px-4 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 font-semibold transition-colors">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">person</span>
                        Profil Saya
                    </a>
                    <a href="#update-password" class="flex items-center gap-3 min-h-[44px] px-4 py-2.5 rounded-lg text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 font-semibold transition-colors">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">security</span>
                        Keamanan
                    </a>
                    <a href="#delete-account" class="flex items-center gap-3 min-h-[44px] px-4 py-2.5 rounded-lg text-risk-700 dark:text-risk-400 hover:bg-risk-50 dark:hover:bg-risk-900/20 font-semibold transition-colors">
                        <span class="material-symbols-rounded text-[20px]" aria-hidden="true">warning</span>
                        Hapus Akun
                    </a>
                </nav>

                <div class="md:col-span-9 space-y-6 sm:space-y-8">
                    <section id="risk-profile-section" class="surface-card p-6 sm:p-8 rounded-2xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-4 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-600 dark:text-primary-400" aria-hidden="true">psychology</span>
                            Profil Risiko Investasi
                        </h2>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                @if ($riskProfile)
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Profil saat ini:</p>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300">
                                            {{ ucfirst($riskProfile->profile_type) }}
                                        </span>
                                        <span class="text-xs font-semibold tabular-nums text-slate-600 dark:text-slate-400">
                                            Skor: {{ $riskProfile->score }}/24
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-2">
                                        Mengulang kuis akan memperbarui profil dan rekomendasi tanpa mengubah simulasi portofolio yang sedang berjalan.
                                    </p>
                                @else
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                        Kamu belum mengisi kuis profil risiko. Isi kuis terlebih dahulu untuk mendapatkan rekomendasi alokasi.
                                    </p>
                                @endif
                            </div>
                            <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 rounded-lg font-bold text-white bg-primary-600 hover:bg-primary-700 transition-colors shrink-0 text-sm">
                                <span class="material-symbols-rounded text-[18px]" aria-hidden="true">refresh</span>
                                {{ $riskProfile ? 'Ulangi Kuis' : 'Mulai Kuis' }}
                            </a>
                        </div>
                    </section>

                    <section id="profile-info" class="surface-card p-6 sm:p-8 rounded-2xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-600 dark:text-primary-400" aria-hidden="true">manage_accounts</span>
                            Informasi Pribadi
                        </h2>
                        <livewire:profile.update-profile-information-form />
                    </section>

                    <section id="update-password" class="surface-card p-6 sm:p-8 rounded-2xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-600 dark:text-primary-400" aria-hidden="true">password</span>
                            Ubah Password
                        </h2>
                        <livewire:profile.update-password-form />
                    </section>

                    <section id="delete-account" class="surface-card p-6 sm:p-8 rounded-2xl border border-risk-200 dark:border-risk-900/50">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-risk-700 dark:text-risk-400 flex items-center gap-2">
                            <span class="material-symbols-rounded" aria-hidden="true">delete_forever</span>
                            Hapus Akun
                        </h2>
                        <livewire:profile.delete-user-form />
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
