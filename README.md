# CuanCerdas - Robo-Advisor & Simulasi Edukasi Finansial Gen-Z

CuanCerdas adalah platform terpadu yang dirancang khusus untuk generasi Z di Indonesia, bertujuan untuk meningkatkan literasi keuangan lewat modul edukasi yang engaging, penilaian profil risiko yang dinamis, rekomendasi alokasi aset ala robo-advisor, dan simulasi investasi virtual yang realistis tanpa menggunakan uang nyata.

Dibangun dengan antarmuka **Premium Glassmorphism** bergaya modern, CuanCerdas tidak hanya berfokus pada fitur yang kaya, tapi juga pengalaman pengguna yang sangat *smooth* dan _aesthetic_.

---

## 🚀 Fitur Utama

- **Dashboard Portofolio Virtual**: Lacak "uang virtual" yang dialokasikan di berbagai instrumen (Pasar Uang, Obligasi, Saham) berdasarkan data pertumbuhan NAV (Net Asset Value) historis.
- **Modul Edukasi Terstruktur**: Belajar dari dasar-dasar keuangan hingga strategi lanjutan. Mendukung *progress tracking* (progres pengguna) secara individual.
- **Kuis Profil Risiko**: Sistem tanya jawab interaktif untuk menentukan profil investor (Konservatif, Moderat, atau Agresif) dengan algoritma penilaian otomatis.
- **Rekomendasi Robo-Advisor (Alokasi Aset)**: Dapatkan rekomendasi pembagian investasi (Saham vs Obligasi vs Pasar Uang) yang paling pas dengan toleransi risikomu, disajikan lewat _Doughnut chart_ interaktif.
- **Desain UI/UX Premium Gen-Z**: Mengadopsi _dark mode/light mode_ native, Tailwind CSS v4, efek *glassmorphism* (`backdrop-blur`), dan micro-interactions modern.
- **Sistem Pengaturan Profil (Settings)**: Manajemen akun, pembaruan kata sandi, dan penghapusan akun menggunakan integrasi komponen profil Laravel Breeze yang sudah dirombak desainnya.

---

## 🛠 Teknologi yang Digunakan

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend / Fullstack**: Laravel Livewire v3 & Volt (Kombinasi SPA-like behavior via `wire:navigate`)
- **Styling**: Tailwind CSS v4 (Sistem utility murni tanpa plugin eksternal berlebihan, fully custom variables di `app.css` & `tokens.css`)
- **Database**: SQLite (Default, sangat mudah untuk setup lokal)
- **Data Visualization**: Chart.js (Untuk grafik performa portofolio dan grafik alokasi aset)
- **Dev Tools**: Vite (Hot Module Replacement)

---

## 💻 Cara Menjalankan Project (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi secara lokal di komputermu:

### 1. Kebutuhan Sistem
- PHP >= 8.3
- Composer
- Node.js (direkomendasikan v18+ atau v20/v22)
- Ekstensi PHP SQLite (jika menggunakan database bawaan)

### 2. Instalasi
1. Clone repositori ini:
   ```bash
   git clone https://github.com/MasRizqi07/CuanCerdas.git cuancerdas
   cd cuancerdas
   ```

2. Salin file environment dan generate *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Instal dependencies Composer dan NPM:
   ```bash
   composer install
   npm install
   ```

### 3. Migrasi & Data Seeder
Aplikasi ini sudah dilengkapi dengan _seeder_ lengkap yang berisi data historis *NAV* untuk simulasi, soal kuis profil risiko, dan materi modul edukasi.
Jalankan perintah ini:
```bash
php artisan migrate:fresh --seed
```

---

## 📊 Sumber Data Historis NAV

Data historis NAV yang digunakan untuk simulasi portofolio investasi merupakan data historis riil dari instrumen & indikator pasar keuangan Indonesia:
- **Pasar Uang (`pasar_uang`)**: Berbasis tingkat suku bunga acuan Bank Indonesia (BI Rate 6.00% p.a.) yang di-compound secara harian pada hari kerja bursa.
- **Obligasi (`obligasi`)**: Berbasis data historis harga pasar harian Premier ETF Indonesia Sovereign Bond (`XISI.JK`) dari Bursa Efek Indonesia (IDX) via Yahoo Finance, dinormalisasi ke basis awal 1000.00.
- **Saham & Campuran (`saham_campuran`)**: Berbasis data historis harian Indeks Harga Saham Gabungan (`^JKSE` / IHSG) dari Bursa Efek Indonesia (IDX) via Yahoo Finance, dinormalisasi ke basis awal 1000.00.

### Reproduksi & Pembaruan Data
Script transformasi data tersedia di repository untuk memastikan proses pengumpulan data bersifat *reproducible*:
```bash
# Mengunduh & mentransformasi data publik terbaru menjadi historical_navs.csv
python database/seeders/data/transform_historical_data.py

# Re-seed database dengan data baru
php artisan migrate:fresh --seed
```

### 4. Menjalankan Server
Buka dua instance terminal secara bersamaan.

**Terminal 1 (Backend - PHP Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Frontend - Vite Tailwind):**
```bash
npm run dev
```

Sekarang kamu bisa mengakses aplikasinya melalui peramban (browser) di **`http://localhost:8000`** atau **`http://127.0.0.1:8000`**.

---

## 🎨 Tentang Pembaruan UI/UX (Redesign & Refactoring)

Seluruh halaman _blade views_ telah di-_refactor_ penuh dari _layout_ standar menjadi **Gen-Z Premium Design System**:
1. **Sistem Warna Baru (Vibrant Indigo & Neon Green)**: Diinisialisasi di root file `resources/css/app.css` dengan Tailwind v4 custom utilities (`.glass`, `.glass-card`, `.shadow-glow-primary`).
2. **Dark Mode Flawless**: Tombol interaktif yang menyuntikkan kelas `.dark` langsung ke root `<html>` (disinkronisasi dengan preferensi sistem/OS `window.matchMedia` dan `localStorage`).
3. **Komponen Navigasi Mengambang (Floating/Sticky Glass Nav)**.
4. **Halaman Otentikasi dan Dasbor Penuh Animasi**: Menambahkan transisi masuk secara _lazy-load_ dengan alpine.js (`x-data="{ show: false }"`).
5. **Form Elements**: Input, textarea, error messages telah dirombak penuh ke Tailwind classes baru tanpa menimpa logika validasi backend Livewire Volt.

---
**Happy Coding & Keep Investing! 💸📈**
