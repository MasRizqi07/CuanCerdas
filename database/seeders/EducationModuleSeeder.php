<?php

namespace Database\Seeders;

use App\Models\EducationModule;
use App\Models\LiteracyQuiz;
use Illuminate\Database\Seeder;

class EducationModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            [
                'title' => 'Apa itu Reksadana?',
                'category' => 'investasi_dasar',
                'order' => 1,
                'content' => <<<'MD'
## Reksadana: Investasi Kolektif untuk Pemula

Bayangkan kamu ingin berinvestasi, tetapi dana belum cukup untuk membeli banyak saham atau obligasi satu per satu. Reksadana dibuat untuk menjembatani kebutuhan itu.

### Cara Kerja Reksadana

Reksadana bekerja seperti **patungan investasi**. Dana dari banyak investor dikumpulkan lalu dikelola oleh **Manajer Investasi** (MI) berlisensi. MI bertugas memilih saham, obligasi, atau instrumen pasar uang sesuai mandat produknya.

### Tiga Jenis Utama Reksadana

1. **Pasar Uang:** Risiko paling rendah dengan pergerakan stabil dan imbal hasil moderat. Cocok untuk dana darurat atau kebutuhan jangka pendek.
2. **Obligasi (Pendapatan Tetap):** Mayoritas dana ditempatkan pada surat utang negara maupun korporasi. Risiko menengah dengan imbal hasil lebih tinggi daripada pasar uang.
3. **Saham & Campuran:** Potensi imbal hasil paling tinggi sekaligus fluktuasi paling besar. Cocok untuk target jangka panjang (di atas 3 tahun).

### Kelebihan bagi Investor Pemula

- **Modal terjangkau:** Banyak produk bisa dimulai dari Rp10.000.
- **Dikelola profesional:** Kamu tidak harus menganalisis laporan keuangan tiap emiten sendiri.
- **Diversifikasi otomatis:** Dana disebar ke banyak instrumen sehingga risiko terkonsentrasi berkurang.

### Hal Penting yang Perlu Diingat

Reksadana bukan deposito; nilainya bisa naik dan turun mengikuti pasar. Selama tujuan dan jangka waktunya jelas, fluktuasi harian adalah hal wajar dan bukan alasan untuk panik.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Apa fungsi utama Manajer Investasi di reksadana?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Menjamin keuntungan investor', 'value' => 1],
                        ['label' => 'Mengelola dana investor secara profesional', 'value' => 2],
                        ['label' => 'Menjual produk asuransi', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Jenis reksadana mana yang paling cocok untuk dana darurat?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Pasar Uang', 'value' => 1],
                        ['label' => 'Saham', 'value' => 2],
                        ['label' => 'Campuran', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Apakah nilai reksadana bisa turun?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Ya, nilainya bisa naik dan turun', 'value' => 1],
                        ['label' => 'Tidak, dijamin oleh pemerintah', 'value' => 2],
                        ['label' => 'Hanya kalau Manajer Investasi melakukan kesalahan', 'value' => 3],
                    ]],
                ],
            ],
            [
                'title' => 'Kenapa Diversifikasi Penting?',
                'category' => 'strategi',
                'order' => 2,
                'content' => <<<'MD'
## Diversifikasi: Jangan Taruh Semua Telur di Satu Keranjang

Di dunia investasi, pepatah ini adalah prinsip manajemen risiko yang nyata dan langsung memengaruhi ketahanan portofoliomu.

### Apa itu Diversifikasi?

Diversifikasi berarti **menyebar dana ke beberapa kelas aset berbeda** supaya risiko tidak menumpuk di satu titik. Ketika satu aset sedang turun, aset lain yang lebih stabil membantu menahan penurunan total nilai portofolio.

### Perbandingan Sederhana

Misalnya kamu memiliki modal Rp10 juta:
- **Tanpa diversifikasi:** Seluruh Rp10 juta masuk ke saham satu perusahaan. Jika perusahaan tersebut gagal bayar atau turun tajam, dampaknya langsung mengenai seluruh modal.
- **Dengan diversifikasi:** Rp4 juta di pasar uang, Rp3 juta di obligasi, dan Rp3 juta di reksadana saham. Jika saham turun 20%, penurunan portofolio berada di kisaran Rp600.000, bukan Rp2 juta.

### Diversifikasi Bukan Jaminan Untung

Perlu dipahami bahwa diversifikasi **tidak menjamin selalu untung**. Fungsinya adalah **membatasi dampak penurunan** dari satu aset terhadap keseluruhan portofolio.

### Tiga Dimensi Diversifikasi

1. **Antar kelas aset:** Menggabungkan pasar uang, obligasi, dan saham.
2. **Di dalam satu kelas aset:** Memilih reksadana berisi banyak saham dari berbagai sektor, bukan satu emiten saja.
3. **Berdasarkan waktu:** Menyetor rutin tiap bulan (Dollar Cost Averaging) alih-alih masuk seluruhnya pada satu hari.

### Inti Pelajaran

Diversifikasi bukan tanda takut rugi, melainkan cara **mengelola risiko secara terukur**. Kamu tetap bisa mengejar pertumbuhan tanpa mempertaruhkan seluruh tabungan pada satu skenario.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Apa tujuan utama diversifikasi investasi?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Menjamin keuntungan maksimal', 'value' => 1],
                        ['label' => 'Mengurangi dampak kerugian dari satu aset', 'value' => 2],
                        ['label' => 'Menghindari pajak investasi', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Manakah contoh diversifikasi yang baik?', 'correct_option' => 3, 'options' => [
                        ['label' => 'Beli saham 5 perusahaan di sektor yang sama', 'value' => 1],
                        ['label' => 'Taruh semua dana di deposito', 'value' => 2],
                        ['label' => 'Campuran pasar uang, obligasi, dan saham', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Apa itu dollar cost averaging?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Beli instrumen yang harganya paling murah', 'value' => 1],
                        ['label' => 'Investasi rutin dengan jumlah tetap secara berkala', 'value' => 2],
                        ['label' => 'Menjual semua investasi saat harga tinggi', 'value' => 3],
                    ]],
                    ['id' => 4, 'text' => 'Apakah diversifikasi menjamin investor tidak rugi?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Ya, 100% aman', 'value' => 1],
                        ['label' => 'Tidak, tapi mengurangi dampak kerugian', 'value' => 2],
                        ['label' => 'Ya, selama pakai Manajer Investasi', 'value' => 3],
                    ]],
                ],
            ],
            [
                'title' => 'Risiko vs Return: Trade-off yang Harus Lo Paham',
                'category' => 'konsep_dasar',
                'order' => 3,
                'content' => <<<'MD'
## Risiko vs Return: Prinsip Dasar di Setiap Instrumen

Hubungan antara risiko dan imbal hasil adalah konsep paling fundamental di dunia investasi, sekaligus yang paling sering disalahpahami pemula.

### Aturan Dasarnya

**Semakin tinggi potensi imbal hasil, semakin tinggi pula risiko fluktuasinya.** Tidak ada pengecualian terhadap aturan ini.

- **Deposito:** Kisaran imbal hasil 3-5% per tahun dengan risiko sangat rendah (dijamin LPS sampai Rp2 miliar sesuai ketentuan).
- **Obligasi / Surat Utang:** Kisaran imbal hasil 6-9% per tahun dengan risiko menengah, karena harga pasarnya bisa turun saat suku bunga naik.
- **Saham:** Rata-rata historis jangka panjang sekitar 10-15% per tahun, namun dalam satu tahun buruk nilainya bisa terkoreksi 30-50%.

### Tiga Jenis Risiko yang Sering Terjadi

1. **Risiko pasar:** Nilai investasi turun karena sentimen atau kondisi ekonomi secara umum.
2. **Risiko inflasi:** Imbal hasil lebih kecil dari laju inflasi sehingga daya beli uang tetap menyusut.
3. **Risiko likuiditas:** Aset sulit dicairkan dengan cepat ketika kamu membutuhkan uang tunai.

### Kaitan dengan Profil Risiko

**Profil risikomu menentukan batas nyaman alokasi aset.** Jika kamu belum siap melihat nilai portofolio turun 20%, jangan menempatkan mayoritas dana di instrumen saham.

### Cara Pandang yang Sehat

- Imbal hasil tinggi adalah **kompensasi** atas risiko yang kamu tanggung, bukan bonus gratis.
- Tidak ada investasi yang pasti untung tinggi tanpa risiko. Tawaran seperti itu adalah tanda bahaya penipuan.
- Tujuannya bukan menghapus seluruh risiko, melainkan **memahami dan menyesuaikannya** dengan kesiapan finansialmu.

### Cek Mandiri

Tanyakan pada diri sendiri: jika besok portofoliomu turun 20%, apakah kamu tetap bisa beraktivitas dengan tenang? Jika belum, alokasi yang lebih konservatif adalah pilihan yang lebih bijak.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Manakah pernyataan yang benar tentang risiko dan return?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Semakin tinggi potensi return, semakin tinggi risikonya', 'value' => 1],
                        ['label' => 'Return tinggi selalu berarti investasi yang aman', 'value' => 2],
                        ['label' => 'Risiko dan return tidak berhubungan', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Apa itu risiko inflasi?', 'correct_option' => 3, 'options' => [
                        ['label' => 'Risiko kehilangan semua modal investasi', 'value' => 1],
                        ['label' => 'Risiko tidak bisa menjual investasi', 'value' => 2],
                        ['label' => 'Return investasi lebih kecil dari laju inflasi', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Kalau ada orang menawarkan investasi "pasti untung, risiko nol", apa yang harus lo lakukan?', 'correct_option' => 3, 'options' => [
                        ['label' => 'Langsung investasi sebanyak mungkin', 'value' => 1],
                        ['label' => 'Investasi sedikit dulu untuk coba', 'value' => 2],
                        ['label' => 'Waspada, itu tanda bahaya dan kemungkinan penipuan', 'value' => 3],
                    ]],
                    ['id' => 4, 'text' => 'Kenapa profil risiko penting dalam menentukan alokasi aset?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Supaya bisa dapat return paling tinggi', 'value' => 1],
                        ['label' => 'Supaya alokasi sesuai kemampuan menanggung risiko', 'value' => 2],
                        ['label' => 'Supaya bisa menghindari semua risiko', 'value' => 3],
                    ]],
                ],
            ],
            [
                'title' => 'Dana Darurat & Tujuan Keuangan Sebelum Investasi',
                'category' => 'perencanaan',
                'order' => 4,
                'content' => <<<'MD'
## Jangan Investasi Menggunakan Uang Kebutuhan Besok

Kesalahan paling umum pemula bukan salah memilih produk reksadana, melainkan **berinvestasi dengan uang kebutuhan harian yang seharusnya tidak boleh berkurang**.

### Urutan Fondasi Keuangan

1. **Cashflow Sehat:** Pengeluaran bulanan terkendali dan tidak melebihi pemasukan.
2. **Dana Darurat:** Idealnya 3-6 kali pengeluaran bulanan untuk lajang, disimpan pada instrumen cair seperti tabungan terpisah atau reksadana pasar uang.
3. **Mulai Investasi:** Gunakan uang dingin yang memang tidak dipakai dalam 1-5 tahun ke depan sesuai target keuangan.

### Mengapa Dana Darurat Harus Siap Lebih Dulu?

Bayangkan pasar saham sedang turun 18% bulan ini, lalu laptop kerja rusak mendadak. Tanpa dana darurat, kamu terpaksa **menjual rugi di harga bawah**. Dana darurat melindungi investasimu dari keputusan jual panik.

### Cocokkan Instrumen dengan Jangka Waktu

- **Jangka pendek (< 1 tahun):** Pasar Uang.
- **Jangka menengah (1-3 tahun):** Dominan Obligasi ditambah Pasar Uang.
- **Jangka panjang (3-5+ tahun):** Porsi Saham dan Campuran lebih besar.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Berapa idealnya besaran dana darurat dasar untuk anak muda lajang?', 'correct_option' => 2, 'options' => [
                        ['label' => '1 minggu gaji', 'value' => 1],
                        ['label' => '3-6 kali pengeluaran bulanan', 'value' => 2],
                        ['label' => 'Semua uang gaji langsung masuk saham', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Apa risiko utama berinvestasi di saham tanpa memiliki dana darurat?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Terpaksa jual rugi saat ada kebutuhan mendadak', 'value' => 1],
                        ['label' => 'Return saham otomatis menjadi nol', 'value' => 2],
                        ['label' => 'Tidak boleh membuka akun reksadana', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Instrumen mana yang cocok untuk tujuan keuangan kurang dari 1 tahun?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Pasar Uang', 'value' => 1],
                        ['label' => '100% Saham agresif', 'value' => 2],
                        ['label' => 'Aset spekulatif jangka pendek', 'value' => 3],
                    ]],
                ],
            ],
            [
                'title' => 'Strategi DCA vs Lump Sum: Mana yang Cocok?',
                'category' => 'strategi',
                'order' => 5,
                'content' => <<<'MD'
## Konsistensi Mengalahkan Tebak-Tebakan Pasar

Banyak pemula menunda investasi karena menunggu harga paling bawah. Masalahnya, tidak ada satu pun yang tahu pasti kapan titik terendah pasar terjadi.

### Apa itu DCA (Dollar Cost Averaging)?

DCA berarti menyetor **nominal yang sama secara rutin** (misalnya Rp500.000 setiap tanggal gajian), tanpa bergantung pada kondisi pasar sedang naik atau turun.

- Saat harga NAV turun, setoran yang sama otomatis membeli **unit lebih banyak**.
- Saat harga NAV naik, seluruh unit yang sudah terkumpul ikut bertumbuh nilainya.

### Kapan Memakai Lump Sum?

Lump sum (menempatkan dana sekaligus di awal) lebih cocok saat kamu sudah memiliki dana dingin menganggur untuk jangka panjang, sedangkan DCA selaras dengan arus kas gaji bulanan.

### Keunggulan Psikologis DCA

- Mengurangi beban mental menebak waktu masuk pasar (*market timing*).
- Membentuk kebiasaan menabung dan berinvestasi rutin tiap bulan.
- Bisa kamu latih langsung lewat menu **Top Up Virtual** di CuanCerdas.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Apa kelebihan utama strategi Dollar Cost Averaging (DCA) bagi pekerja/mahasiswa bergaji rutin?', 'correct_option' => 2, 'options' => [
                        ['label' => 'Menjamin tidak akan pernah minus harian', 'value' => 1],
                        ['label' => 'Melatih disiplin tanpa perlu menebak timing pasar', 'value' => 2],
                        ['label' => 'Menghilangkan seluruh risiko pasar saham', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Saat harga NAV turun dalam strategi DCA rutin, apa yang terjadi pada jumlah unit yang dibeli dengan nominal sama?', 'correct_option' => 3, 'options' => [
                        ['label' => 'Unit yang didapat lebih sedikit', 'value' => 1],
                        ['label' => 'Unit yang didapat selalu sama persis', 'value' => 2],
                        ['label' => 'Unit yang didapat lebih banyak', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Kapan strategi Lump Sum lebih masuk akal dilakukan?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Saat sudah punya dana dingin siap pakai untuk jangka panjang', 'value' => 1],
                        ['label' => 'Saat memakai uang pinjaman berbunga tinggi', 'value' => 2],
                        ['label' => 'Saat dana akan dipakai minggu depan', 'value' => 3],
                    ]],
                ],
            ],
            [
                'title' => 'Membaca Kinerja NAV, Inflasi & Jebakan Investasi Bodong',
                'category' => 'konsep_dasar',
                'order' => 6,
                'content' => <<<'MD'
## Cara Membaca NAV dan Mendeteksi Tanda Penipuan

Agar tidak mudah tergiur tawaran untung 10% seminggu tanpa risiko, kamu perlu memahami cara kerja nilai aset bersih (NAV) dan perbandingan imbal hasil riil terhadap inflasi.

### Apa itu NAV (Net Asset Value)?

**NAV/NAB** adalah harga per unit penyertaan reksadana yang mencerminkan total nilai aset bersih portofolio dibagi jumlah unit beredar.

- Jika NAV bergerak dari `1.000` ke `1.080`, artinya nilai aset tumbuh **+8%** sebelum memperhitungkan inflasi.
- Di CuanCerdas, simulasi menggunakan data NAV historis pasar Indonesia (BI Rate untuk Pasar Uang, indeks Obligasi pemerintah, dan IHSG untuk Saham).

### Tiga Ciri Utama Investasi Bodong

1. **Menjanjikan profit tetap sangat tinggi** tanpa kemungkinan rugi.
2. **Tidak memiliki izin resmi regulator** dan memakai skema perekrutan berantai (ponzi / member-get-member).
3. **Mendesak transfer cepat** dengan dalih kuota terbatas atau testimoni gaya hidup palsu.
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Jika NAV sebuah instrumen bergerak dari 1.000 menjadi 1.150, berapa persentase pertumbuhannya?', 'correct_option' => 2, 'options' => [
                        ['label' => '1.5%', 'value' => 1],
                        ['label' => '15%', 'value' => 2],
                        ['label' => '115%', 'value' => 3],
                    ]],
                    ['id' => 2, 'text' => 'Manakah ciri utama penawaran investasi bodong yang harus dihindari?', 'correct_option' => 3, 'options' => [
                        ['label' => 'Menjelaskan risiko penurunan nilai secara transparan', 'value' => 1],
                        ['label' => 'Menunjukkan data historis naik-turun yang wajar', 'value' => 2],
                        ['label' => 'Menjanjikan profit tinggi tetap tiap minggu tanpa risiko', 'value' => 3],
                    ]],
                    ['id' => 3, 'text' => 'Mengapa imbal hasil investasi perlu dibandingkan dengan laju inflasi?', 'correct_option' => 1, 'options' => [
                        ['label' => 'Untuk mengetahui apakah daya beli uang kita benar-benar bertumbuh', 'value' => 1],
                        ['label' => 'Karena inflasi selalu menurunkan biaya administrasi bank', 'value' => 2],
                        ['label' => 'Supaya NAV tidak pernah berubah', 'value' => 3],
                    ]],
                ],
            ],
        ];

        foreach ($modules as $moduleData) {
            $quizQuestions = $moduleData['quiz'];
            unset($moduleData['quiz']);

            $module = EducationModule::updateOrCreate(
                ['title' => $moduleData['title']],
                $moduleData
            );

            LiteracyQuiz::updateOrCreate(
                ['module_id' => $module->id],
                ['questions' => $quizQuestions]
            );
        }
    }
}
