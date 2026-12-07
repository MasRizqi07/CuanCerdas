<x-app-layout>
    @php
        $riskProfile = auth()->user()->riskProfile;
    @endphp
    <div class="py-4 sm:py-8">
        <div class="max-w-6xl mx-auto space-y-8">
            <!-- Header -->
            <div>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold mb-2 text-slate-900 dark:text-white">Pengaturan Akun</h1>
                <p class="text-sm sm:text-base text-slate-500 dark:text-slate-400 font-medium">Atur profil, ulangi kuis profil risiko, dan kelola keamanan akun simulasi investasimu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8">
                <!-- Sidebar Navigation -->
                <div class="md:col-span-3 space-y-2">
                    <a href="#risk-profile-section" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-900/20 dark:text-primary-400 font-bold transition-colors shadow-sm">
                        <span class="material-symbols-rounded">psychology</span> Profil Risiko
                    </a>
                    <a href="#profile-info" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-2xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/60 font-semibold transition-colors">
                        <span class="material-symbols-rounded">person</span> Profil Saya
                    </a>
                    <a href="#update-password" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-2xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/60 font-semibold transition-colors">
                        <span class="material-symbols-rounded">security</span> Keamanan
                    </a>
                    <a href="#delete-account" class="flex items-center gap-3 p-3.5 sm:p-4 rounded-2xl text-risk-600 dark:text-risk-400 hover:bg-risk-50 dark:hover:bg-risk-900/20 font-semibold transition-colors">
                        <span class="material-symbols-rounded">warning</span> Hapus Akun
                    </a>
                </div>

                <!-- Main Content Form -->
                <div class="md:col-span-9 space-y-6 sm:space-y-8">
                    <!-- Risk Profile Retake Card (US-B2) -->
                    <div id="risk-profile-section" class="glass-card p-6 sm:p-8 rounded-3xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-4 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">psychology</span>
                            Profil Risiko Investasi
                        </h2>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                @if ($riskProfile)
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Profil saat ini:</p>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300">
                                            {{ ucfirst($riskProfile->profile_type) }}
                                        </span>
                                        <span class="text-xs font-semibold tabular-nums text-slate-500 dark:text-slate-400">
                                            Skor: {{ $riskProfile->score }}/24
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                        Mengulang kuis akan memperbarui profil &amp; rekomendasi tanpa mengubah simulasi portofolio yang sedang berjalan.
                                    </p>
                                @else
                                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                        Kamu belum mengisi kuis profil risiko. Yuk isi dulu untuk mendapatkan rekomendasi alokasi!
                                    </p>
                                @endif
                            </div>
                            <a href="{{ route('quiz.risk-profile') }}" wire:navigate class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-bold text-white bg-primary-600 hover:bg-primary-500 shadow-md hover:shadow-glow-primary transition-all shrink-0 text-sm">
                                <span class="material-symbols-rounded text-[18px]">refresh</span>
                                {{ $riskProfile ? 'Ulangi Kuis' : 'Mulai Kuis' }}
                            </a>
                        </div>
                    </div>

                    <div id="profile-info" class="glass-card p-6 sm:p-8 rounded-3xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">manage_accounts</span>
                            Informasi Pribadi
                        </h2>
                        <livewire:profile.update-profile-information-form />
                    </div>

                    <div id="update-password" class="glass-card p-6 sm:p-8 rounded-3xl">
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">password</span>
                            Ubah Password
                        </h2>
                        <livewire:profile.update-password-form />
                    </div>

                    <div id="delete-account" class="glass-card p-6 sm:p-8 rounded-3xl border border-risk-200 dark:border-risk-900/50 relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-risk-500/10 rounded-full blur-3xl pointer-events-none"></div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-risk-600 dark:text-risk-400 flex items-center gap-2">
                            <span class="material-symbols-rounded">delete_forever</span>
                            Hapus Akun
                        </h2>
                        <livewire:profile.delete-user-form />
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
