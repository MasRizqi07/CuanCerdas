<x-public-layout>
    <x-slot:title>Syarat &amp; Ketentuan — CuanCerdas</x-slot:title>
    <div class="max-w-3xl mx-auto glass-card p-6 sm:p-10 rounded-3xl space-y-6">
        <div class="border-b border-slate-200 dark:border-white/10 pb-5">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 mb-3">Legal &amp; Edukasi</span>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Syarat &amp; Ketentuan Penggunaan</h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-2">Terakhir diperbarui: {{ date('d M Y') }}</p>
        </div>

        <div class="prose prose-slate dark:prose-invert max-w-none text-sm sm:text-base leading-relaxed space-y-4">
            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">1. Tujuan Edukasi &amp; Simulasi</h2>
            <p class="text-slate-600 dark:text-slate-300">
                CuanCerdas adalah aplikasi web simulasi portofolio dan literasi finansial. Seluruh angka saldo, transaksi top-up, penarikan dana, rekomendasi alokasi, dan peringkat merupakan <strong>simulasi virtual</strong> dan tidak melibatkan uang nyata, layanan broker, atau transaksi keuangan riil.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">2. Bukan Nasihat Investasi Berlisensi</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Konten edukasi, hasil kuis profil risiko, serta preset alokasi robo-advisor bersifat informatif untuk membantu pemahaman konsep diversifikasi dan manajemen risiko, bukan rekomendasi jual-beli produk keuangan berlisensi.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">3. Data Historis Pasar</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Simulasi nilai portofolio menggunakan dataset historis statis berbasis suku bunga acuan dan indeks pasar Indonesia. Kinerja historis tidak menjamin kinerja pasar di masa mendatang.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">4. Akun Pengguna</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Pengguna bertanggung jawab menjaga kerahasiaan kata sandi akunnya dan dapat menghapus akun serta seluruh data simulasinya kapan saja melalui halaman Pengaturan Akun.
            </p>
        </div>
    </div>
</x-public-layout>
