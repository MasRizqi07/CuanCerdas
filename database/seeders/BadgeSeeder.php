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
            ['code' => 'streak_7', 'name' => 'Streak 7 Hari', 'description' => 'Aktif 7 hari berturut-turut', 'icon' => 'streak.svg'],
        ];

        foreach ($badges as $badge) {
            Badge::firstOrCreate(['code' => $badge['code']], $badge);
        }
    }
}
