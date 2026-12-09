<x-public-layout>
    <x-slot:title>Kebijakan Privasi | CuanCerdas</x-slot:title>
    <article class="max-w-3xl mx-auto surface-card p-6 sm:p-10 rounded-2xl space-y-6">
        <header class="border-b border-slate-200 dark:border-white/10 pb-5">
            <p class="text-xs font-bold uppercase tracking-wider text-accent-700 dark:text-accent-400 mb-2">Privasi Pengguna</p>
            <h1 class="font-display heading-page font-extrabold text-slate-900 dark:text-white">Kebijakan Privasi</h1>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2">Terakhir diperbarui: {{ date('d M Y') }}</p>
        </header>

        <div class="prose prose-slate dark:prose-invert max-w-[65ch] text-sm sm:text-base leading-relaxed space-y-4">
            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">1. Data yang Dikumpulkan</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Kami hanya menyimpan data yang diperlukan untuk menjalankan simulasi: nama, alamat email, kata sandi terenkripsi (hashed), skor profil risiko, portofolio virtual, riwayat transaksi simulasi, progres modul edukasi, streak, dan badge.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">2. Tidak Ada Data Keuangan Sensitif</h2>
            <p class="text-slate-600 dark:text-slate-300">
                CuanCerdas tidak pernah meminta nomor rekening bank asli, PIN, KTP/KYC, maupun informasi kartu pembayaran.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">3. Privasi di Papan Peringkat</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Pada halaman Papan Peringkat, nama akun disamarkan (nama depan dan inisial nama belakang) serta alamat email tidak pernah ditampilkan ke pengguna lain.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">4. Penghapusan Data Permanen</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Kamu berhak menghapus akun secara permanen melalui menu Pengaturan Akun. Penghapusan akun secara otomatis menghapus profil risiko, portofolio virtual, transaksi, dan progres belajarmu dari basis data.
            </p>
        </div>
    </article>
</x-public-layout>
