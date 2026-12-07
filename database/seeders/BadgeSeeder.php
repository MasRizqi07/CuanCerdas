<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            ['code' => 'first_quiz', 'name' => 'Kuis Profil Pertama', 'description' => 'Menyelesaikan kuis profil risiko pertama kali', 'icon' => 'quiz.svg'],
            ['code' => 'first_module', 'name' => 'Modul Pertama Selesai', 'description' => 'Menyelesaikan modul edukasi pertama', 'icon' => 'module.svg'],
            ['code' => 'first_portfolio', 'name' => 'Portofolio Pertama', 'description' => 'Memulai simulasi portofolio pertama', 'icon' => 'portfolio.svg'],
            ['code' => 'streak_7', 'name' => 'Streak 7 Hari', 'description' => 'Aktif belajar atau memantau portofolio 7 hari berturut-turut', 'icon' => 'streak.svg'],
            ['code' => 'active_investor', 'name' => 'Simulasi Aktif', 'description' => 'Melakukan transaksi top-up atau penarikan dana virtual pertama', 'icon' => 'wallet.svg'],
            ['code' => 'scholar_all', 'name' => 'Lulusan Akademi', 'description' => 'Menyelesaikan seluruh modul edukasi CuanCerdas', 'icon' => 'scholar.svg'],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['code' => $badge['code']], $badge);
        }
    }
}
