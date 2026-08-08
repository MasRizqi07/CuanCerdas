<x-app-layout>
    <div class="py-6 sm:py-12" x-data="{ show: false }" x-init="setTimeout(() => show = true, 50)">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-10 transition-all duration-700 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                <h1 class="font-display text-4xl sm:text-5xl font-bold mb-2 text-slate-900 dark:text-white">Pengaturan Akun</h1>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Atur profil, preferensi, dan keamanan akun simulasi investasimu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                <!-- Sidebar Navigation (Static for layout, optional interactivity) -->
                <div class="md:col-span-3 space-y-2 transition-all duration-700 delay-100 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                    <a href="#profile-info" class="flex items-center gap-3 p-4 rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-900/20 dark:text-primary-400 font-bold transition-colors shadow-sm">
                        <span class="material-symbols-rounded">person</span> Profil Saya
                    </a>
                    <a href="#update-password" class="flex items-center gap-3 p-4 rounded-2xl text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 font-semibold transition-colors">
                        <span class="material-symbols-rounded">security</span> Keamanan
                    </a>
                    <a href="#delete-account" class="flex items-center gap-3 p-4 rounded-2xl text-risk-600 dark:text-risk-400 hover:bg-risk-50 dark:hover:bg-risk-900/20 font-semibold transition-colors">
                        <span class="material-symbols-rounded">warning</span> Hapus Akun
                    </a>
                </div>

                <!-- Main Content Form -->
                <div class="md:col-span-9 space-y-8 transition-all duration-700 delay-200 transform" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-8 opacity-0'">
                    
                    <div id="profile-info" class="glass-card p-6 sm:p-8 rounded-3xl">
                        <h2 class="font-display text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">manage_accounts</span>
                            Informasi Pribadi
                        </h2>
                        <livewire:profile.update-profile-information-form />
                    </div>

                    <div id="update-password" class="glass-card p-6 sm:p-8 rounded-3xl">
                        <h2 class="font-display text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-slate-900 dark:text-white flex items-center gap-2">
                            <span class="material-symbols-rounded text-primary-500">password</span>
                            Ubah Password
                        </h2>
                        <livewire:profile.update-password-form />
                    </div>

                    <div id="delete-account" class="glass-card p-6 sm:p-8 rounded-3xl border border-risk-200 dark:border-risk-900/50 relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-risk-500/10 rounded-full blur-3xl pointer-events-none"></div>
                        <h2 class="font-display text-2xl font-bold mb-6 pb-4 border-b border-slate-200 dark:border-dark-border text-risk-600 dark:text-risk-400 flex items-center gap-2">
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
