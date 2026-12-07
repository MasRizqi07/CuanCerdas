<?php

namespace App\Livewire\Support;

use Livewire\Component;

class HelpCenter extends Component
{
    public string $search = '';

    public string $category = 'all';

    public function setCategory(string $category): void
    {
        if (in_array($category, ['all', 'akun', 'simulasi', 'robo', 'edukasi'], true)) {
            $this->category = $category;
        }
    }

    public function render()
    {
        $faqs = [
            [
                'category' => 'simulasi',
                'question' => 'Apakah uang di CuanCerdas menggunakan uang asli?',
                'answer' => 'Tidak. Seluruh saldo, top-up, penarikan, dan portofolio di CuanCerdas bersifat 100% simulasi virtual untuk tujuan edukasi. Tidak ada transaksi uang riil atau integrasi rekening bank asli.',
            ],
            [
                'category' => 'simulasi',
                'question' => 'Dari mana pergerakan nilai portofolio virtual dihitung?',
                'answer' => 'Nilai portofolio dihitung dari replay data historis Net Asset Value (NAV) nyata pasar keuangan Indonesia: suku bunga acuan BI Rate untuk Pasar Uang, indeks obligasi pemerintah (XISI.JK), dan IHSG (^JKSE) untuk Saham & Campuran.',
            ],
            [
                'category' => 'simulasi',
                'question' => 'Kenapa muncul notice "Data historis terbatas" di dashboard portofolio?',
                'answer' => 'Dataset NAV historis bersifat statis. Jika durasi simulasi sudah melampaui tanggal terakhir pada dataset CSV, sistem tetap menampilkan nilai menggunakan data NAV terbaru yang tersedia agar simulasi tetap stabil.',
            ],
            [
                'category' => 'simulasi',
                'question' => 'Bagaimana cara melakukan Top Up atau Penarikan Dana Virtual?',
                'answer' => 'Buka menu Arus Kas Virtual (/simulation/transactions) atau klik tombol "Top Up / Tarik" di Dashboard Portofolio. Kamu bisa menambah modal virtual (Rp 100rb–Rp 50jt) atau menyimulasikan penarikan sambil menyisakan minimal Rp 100.000.',
            ],
            [
                'category' => 'robo',
                'question' => 'Bagaimana Robo-Advisor menentukan pembagian aset saya?',
                'answer' => 'Skor dari 6 pertanyaan kuis profil risiko memetakan kamu ke tipe Konservatif (70% Pasar Uang / 20% Obligasi / 10% Saham), Moderat (30% / 40% / 30%), atau Agresif (10% / 20% / 70%).',
            ],
            [
                'category' => 'robo',
                'question' => 'Apakah mengulang kuis profil risiko mengubah portofolio yang sedang berjalan?',
                'answer' => 'Tidak. Mengulang kuis akan memperbarui profil risikomu untuk rekomendasi terbaru sambil menyimpan riwayat skor sebelumnya, tanpa mengubah komposisi portofolio simulasi yang sudah berjalan.',
            ],
            [
                'category' => 'edukasi',
                'question' => 'Berapa skor minimal lulus kuis modul edukasi?',
                'answer' => 'Skor minimal lulus adalah 70%. Setelah lulus, modul otomatis ditandai selesai dan badge terkait akan langsung diberikan ke akunmu.',
            ],
            [
                'category' => 'akun',
                'question' => 'Bagaimana cara menjaga streak harian tetap bertambah?',
                'answer' => 'Cukup login, buka Dashboard, buka Dashboard Portofolio, atau baca modul edukasi minimal sekali setiap hari. Streak akan reset ke 1 bila melewati 1 hari tanpa aktivitas, namun rekor terpanjang tetap tersimpan.',
            ],
            [
                'category' => 'akun',
                'question' => 'Bagaimana jika saya ingin menghapus akun dan seluruh data saya?',
                'answer' => 'Buka menu Pengaturan Akun (/profile), pilih bagian Hapus Akun, lalu konfirmasi dengan passwordmu. Seluruh data profil, riwayat kuis, portofolio, dan transaksi virtual akan dihapus permanen.',
            ],
        ];

        $query = mb_strtolower(trim($this->search));

        $filteredFaqs = array_values(array_filter($faqs, function (array $faq) use ($query): bool {
            if ($this->category !== 'all' && $faq['category'] !== $this->category) {
                return false;
            }

            if ($query !== '') {
                $haystack = mb_strtolower($faq['question'].' '.$faq['answer']);

                return str_contains($haystack, $query);
            }

            return true;
        }));

        return view('livewire.support.help-center', [
            'faqs' => $filteredFaqs,
        ])->layout(auth()->check() ? 'layouts.app' : 'layouts.public');
    }
}
