<x-public-layout>
    <x-slot:title>Kebijakan Privasi — CuanCerdas</x-slot:title>
    <div class="max-w-3xl mx-auto glass-card p-6 sm:p-10 rounded-3xl space-y-6">
        <div class="border-b border-slate-200 dark:border-white/10 pb-5">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-accent-100 dark:bg-accent-900/40 text-accent-700 dark:text-accent-300 mb-3">Privasi Pengguna</span>
            <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">Kebijakan Privasi</h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-2">Terakhir diperbarui: {{ date('d M Y') }}</p>
        </div>

        <div class="prose prose-slate dark:prose-invert max-w-none text-sm sm:text-base leading-relaxed space-y-4">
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
                Pada halaman Papan Peringkat, nama akun disamarkan (misalnya nama depan + inisial belakang) dan alamat email tidak pernah ditampilkan ke pengguna lain.
            </p>

            <h2 class="font-display font-bold text-lg text-slate-900 dark:text-white">4. Penghapusan Data Permanen</h2>
            <p class="text-slate-600 dark:text-slate-300">
                Kamu berhak menghapus akun secara permanen melalui menu Pengaturan Akun. Penghapusan akun secara otomatis menghapus profil risiko, portofolio virtual, transaksi, dan progres belajarmu dari basis data.
            </p>
        </div>
    </div>
</x-public-layout>
