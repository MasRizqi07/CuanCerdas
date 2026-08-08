# 🚀 CuanCerdas

CuanCerdas adalah aplikasi web **Robo-Advisor & Edukasi Finansial** modern yang dirancang khusus untuk Gen Z. Aplikasi ini membantu pengguna memahami profil risiko investasi mereka, memberikan rekomendasi alokasi aset yang sesuai, serta menyediakan simulasi portofolio investasi virtual tanpa risiko. Dilengkapi dengan modul edukasi, kuis interaktif, serta sistem gamifikasi (streaks & badges) untuk membuat belajar finansial menjadi lebih seru!

## ✨ Fitur Utama

- **🧠 Kuis Profil Risiko (Risk Profiling):** Mengetahui tingkat toleransi risiko pengguna (Konservatif, Moderat, Agresif) melalui kuis interaktif.
- **📊 Rekomendasi Alokasi Aset:** Memberikan komposisi portofolio (Pasar Uang, Obligasi, Saham) berdasarkan profil risiko pengguna, divisualisasikan dengan Chart.js.
- **📈 Simulasi Portofolio Virtual:** Pengguna dapat memasukkan modal awal dan melihat bagaimana nilai investasinya berkembang secara historis dengan data simulasi (NAV).
- **📚 Modul Edukasi & Kuis Literasi:** Materi belajar investasi terstruktur (Markdown) yang diakhiri dengan kuis interaktif untuk menguji pemahaman.
- **🏆 Gamifikasi (Streaks & Badges):** Mendorong kebiasaan belajar secara rutin dengan *login streaks* harian dan *badges* penghargaan saat menyelesaikan modul.
- **🎨 Modern UI/UX:** Tampilan estetik dengan *glassmorphism*, animasi *staggered* (Alpine.js), *mesh gradients*, mode Gelap/Terang (Dark/Light mode), dan UI super responsif.

## 🛠️ Tech Stack

Aplikasi ini dibangun di atas arsitektur *Monolith* dengan performa tinggi:

- **Framework:** [Laravel 13.x](https://laravel.com/)
- **Frontend / Reaktivitas:** [Livewire 3.x (Volt)](https://livewire.laravel.com/) & [Alpine.js](https://alpinejs.dev/)
- **Styling:** [Tailwind CSS v4](https://tailwindcss.com/) dengan Semantic Tokens System
- **Database:** SQLite (Default, sangat mudah untuk lokal & showcase)
- **Charts:** [Chart.js](https://www.chartjs.org/) via CDN

## ⚙️ Persyaratan Sistem

- **PHP:** >= 8.3
- **Composer:** >= 2.0
- **Node.js & NPM:** >= 18.x

## 🚀 Cara Instalasi & Menjalankan (Local Development)

Ikuti langkah-langkah berikut untuk menjalankan CuanCerdas di komputer lokal kamu:

1. **Clone Repository**
   ```bash
   git clone https://github.com/MasRizqi07/CuanCerdas.git
   cd CuanCerdas
   ```

2. **Install Dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install Dependensi Frontend (NPM)**
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**
   Gandakan file `.env.example` menjadi `.env`.
   ```bash
   cp .env.example .env
   ```
   Lalu *generate* *Application Key*:
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding**
   Aplikasi ini sudah dilengkapi dengan data dummy lengkap (Historical NAV, Modul Edukasi, Kuis, dll).
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan Server Lokal**
   Buka dua jendela terminal. Di terminal pertama, jalankan server Laravel:
   ```bash
   php artisan serve
   ```
   Di terminal kedua, jalankan Vite untuk *hot-reloading* aset CSS/JS:
   ```bash
   npm run dev
   ```

7. **Akses Aplikasi**
   Buka browser kamu dan akses: [http://localhost:8000](http://localhost:8000)

## 💡 Akun Demo / Testing

Setelah menjalankan `db:seed`, kamu dapat mendaftar dengan akun baru atau membuat akun sendiri melalui halaman `Register`. Karena ini menggunakan SQLite, *database file* akan tersimpan aman di `database/database.sqlite`.

---
*Dibuat dengan ❤️ untuk meningkatkan literasi finansial.*
