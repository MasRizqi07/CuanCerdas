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
## Reksadana: Investasi Bareng-bareng 🤝

Bayangin lo mau investasi, tapi duitnya belum cukup buat beli saham satu-satu atau obligasi sendiri. Nah, reksadana itu solusinya.

### Gimana Cara Kerjanya?

Reksadana itu kayak **patungan investasi**. Lo dan banyak investor lain kumpulin duit bareng, terus diserahin ke **Manajer Investasi** (MI) yang profesional buat dikelola. MI ini yang nentuin beli saham apa, obligasi mana, atau instrumen apa yang cocok.

### Jenis-jenis Reksadana

1. **Pasar Uang** — Paling aman, return-nya stabil tapi kecil. Cocok buat dana darurat atau duit yang butuh dipakai dalam waktu dekat.
2. **Obligasi (Pendapatan Tetap)** — Mayoritas duitnya ditaruh di surat utang. Risiko menengah, return lebih tinggi dari pasar uang.
3. **Saham & Campuran** — Return paling tinggi, tapi risikonya juga paling besar. Cocok buat investasi jangka panjang (3+ tahun).

### Kenapa Cocok buat Pemula?

- **Modal kecil** — bisa mulai dari Rp10.000
- **Dikelola profesional** — lo nggak perlu jadi analis saham sendiri
- **Diversifikasi otomatis** — duit lo disebar ke banyak instrumen, jadi risikonya lebih terkontrol

### Yang Perlu Lo Inget ⚠️

Reksadana bukan deposito — nilainya bisa naik-turun. Tapi selama lo paham tujuan dan jangka waktunya, fluktuasi itu normal dan bukan alasan panik.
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
## Diversifikasi: Jangan Taruh Semua Telur di Satu Keranjang 🥚🧺

Pernah denger pepatah itu? Di dunia investasi, ini bukan cuma pepatah — ini strategi yang serius.

### Apa itu Diversifikasi?

Diversifikasi artinya **menyebar investasi lo ke berbagai jenis aset** supaya risiko nggak menumpuk di satu tempat. Kalau satu investasi turun, yang lain bisa bantu "menahan" kerugian.

### Contoh Sederhana

Bayangin lo punya Rp10 juta:
- ❌ **Tanpa diversifikasi:** Taruh semua Rp10 juta di saham satu perusahaan. Kalau perusahaan itu bangkrut? Habis.
- ✅ **Dengan diversifikasi:** Rp4 juta di pasar uang, Rp3 juta di obligasi, Rp3 juta di reksadana saham. Kalau saham turun 20%, kerugian lo "cuma" Rp600.000 — bukan Rp2 juta.

### Diversifikasi ≠ Jaminan Untung

Penting banget: diversifikasi **bukan berarti lo pasti untung**. Tujuannya adalah **mengurangi dampak kerugian** dari satu aset terhadap keseluruhan portofolio lo.

### Tipe Diversifikasi

1. **Antar kelas aset** — campurin saham, obligasi, pasar uang
2. **Dalam satu kelas aset** — beli reksadana yang isinya banyak saham, bukan cuma satu
3. **Berdasarkan waktu** — investasi rutin tiap bulan (dollar cost averaging), bukan lump sum sekali

### Takeaway 💡

Diversifikasi itu bukan soal "takut rugi" — tapi soal **mengelola risiko secara cerdas**. Lo tetap bisa ambil risiko, tapi dengan cara yang terukur.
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
## Risiko vs Return: Nggak Ada Makan Siang Gratis 🎯

Ini mungkin konsep paling fundamental di dunia investasi — dan yang paling sering disalahpahami.

### Aturan Dasarnya

**Semakin tinggi potensi return, semakin tinggi risikonya.** Titik. Nggak ada pengecualian.

- **Deposito**: Return ~3-5% per tahun. Risiko? Hampir nol (dijamin LPS sampai Rp2 miliar).
- **Obligasi/Surat Utang**: Return ~6-9% per tahun. Risiko menengah — bisa turun kalau suku bunga naik.
- **Saham**: Return historis ~10-15% per tahun (rata-rata jangka panjang). Tapi bisa turun 30-50% dalam setahun di tahun buruk.

### "Risiko" Itu Apa Sih Sebenarnya?

Risiko di investasi bukan cuma "rugi". Ada beberapa jenis:

1. **Risiko pasar** — nilai investasi turun karena kondisi pasar secara umum
2. **Risiko inflasi** — return lo lebih kecil dari inflasi, jadi duit lo sebenarnya "menyusut"
3. **Risiko likuiditas** — susah jual investasi lo saat butuh uang cepat

### Kenapa Ini Penting buat Lo?

Karena **profil risiko lo menentukan alokasi aset yang tepat**. Kalau lo nggak siap lihat portofolio turun 20%, jangan taruh mayoritas duit di saham — sesederhana itu.

### Mindset yang Benar ✅

- Return tinggi itu **kompensasi** atas risiko yang lo tanggung, bukan "bonus gratis"
- Nggak ada investasi yang "pasti untung, risiko rendah" — kalau ada yang janji itu, itu red flag 🚩
- Kunci bukan menghindari risiko, tapi **memahami dan mengelolanya** sesuai kemampuan lo

### Quick Check 🤔

Tanya diri lo: "Kalau besok portofolio gue turun 20%, apakah gue bisa tidur nyenyak?" Kalau jawabannya nggak — lo mungkin perlu alokasi yang lebih konservatif.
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
                        ['label' => 'Waspada — itu red flag, kemungkinan penipuan', 'value' => 3],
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
## Jangan Investasi Pakai Uang Makan Besok 🛡️

Kesalahan paling sering pemula bukan salah pilih reksadana, tapi **investasi pakai uang dingin yang sebenarnya uang panas**.

### Urutan Fondasi Keuangan

1. **Cashflow Sehat** — pengeluaran bulanan terkontrol dan tidak lebih besar dari pemasukan.
2. **Dana Darurat** — idealnya 3–6x pengeluaran bulanan untuk single, disimpan di instrumen cair (tabungan terpisah / reksadana pasar uang).
3. **Baru Investasi** — gunakan uang dingin yang tidak dipakai dalam 1–5 tahun ke depan sesuai tujuan.

### Kenapa Dana Darurat Wajib Ada Dulu?

Bayangkan pasar saham lagi turun 18% bulan ini, lalu tiba-tiba laptop kerja rusak dan harus beli baru. Kalau nggak punya dana darurat, lo terpaksa **cut loss di harga bawah**. Dana darurat melindungi investasi lo dari panic selling.

### Petakan Tujuan Investasi

- **Jangka pendek (< 1 tahun):** Pasar Uang
- **Jangka menengah (1–3 tahun):** Dominan Obligasi + Pasar Uang
- **Jangka panjang (3–5+ tahun):** Porsi Saham/Campuran lebih besar
MD,
                'quiz' => [
                    ['id' => 1, 'text' => 'Berapa idealnya besaran dana darurat dasar untuk anak muda lajang?', 'correct_option' => 2, 'options' => [
                        ['label' => '1 minggu gaji', 'value' => 1],
                        ['label' => '3–6 kali pengeluaran bulanan', 'value' => 2],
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
## Konsistensi Mengalahkan Tebak-Tebakan Market 📅

Banyak pemula menunda investasi karena nunggu "harga paling bawah". Masalahnya, nggak ada yang tahu kapan titik terendah pasar terjadi.

### Apa itu DCA (Dollar Cost Averaging)?

DCA berarti lo menyetor **nominal yang sama secara rutin** (misalnya Rp500.000 tiap tanggal gajian), tanpa peduli pasar lagi naik atau turun.

- Saat harga NAV turun → lo otomatis dapat **unit lebih banyak**.
- Saat harga NAV naik → nilai portofolio lo ikut bertumbuh.

### Kapan Pakai Lump Sum?

Lump sum (investasi sekaligus di awal) cocok saat lo memang sudah punya dana dingin menganggur dengan horizon jangka panjang, sedangkan DCA ideal buat gaji bulanan.

### Keunggulan Psikologis DCA

- Mengurangi stres menebak timing pasar (*market timing*)
- Membangun kebiasaan disiplin tiap bulan
- Bisa lo latih langsung lewat fitur **Top Up Virtual** di CuanCerdas!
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
## Cara Membaca NAV & Mendeteksi Red Flag Penipuan 🔍

Supaya nggak gampang terjebak iklan "cuan 10% seminggu tanpa risiko", lo wajib paham cara kerja nilai aset bersih (NAV) dan angka riil.

### Apa itu NAV (Net Asset Value)?

**NAV/NAB** adalah harga per unit penyertaan reksadana yang mencerminkan total nilai aset bersih portofolio dibagi jumlah unit beredar.

- Kalau NAV naik dari `1.000` ke `1.080`, artinya nilai aset naik **+8%** (belum dipotong inflasi jika dibandingkan daya beli).
- Di CuanCerdas, simulasi memakai data NAV historis riil pasar Indonesia (BI Rate untuk Pasar Uang, indeks Obligasi pemerintah, dan IHSG untuk Saham).

### 3 Ciri Khas Investasi Bodong 🚩

1. **Menjanjikan profit tetap sangat tinggi** tanpa risiko rugi.
2. **Tidak ada izin resmi regulator** dan struktur bisnis tidak jelas (skema ponzi/member-get-member).
3. **Mendesak transfer cepat** lewat FOMO atau testimoni mewah palsu.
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
