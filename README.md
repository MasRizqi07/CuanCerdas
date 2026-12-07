# CuanCerdas — Robo-Advisor Simulasi & Edukasi Finansial Gen-Z

CuanCerdas adalah platform web full-stack terpadu untuk generasi Z Indonesia dalam mempelajari manajemen risiko, diversifikasi aset ala robo-advisor, dan simulasi investasi virtual berbasis data historis pasar keuangan Indonesia — 100% bebas risiko uang nyata.

---

## Fitur Utama

- **Kuis Profil Risiko & Rekomendasi Robo-Advisor**: Pemetaan toleransi risiko (Konservatif, Moderat, Agresif) dengan visualisasi Doughnut Chart & target alokasi aset.
- **Dashboard Portofolio Virtual**: Pelacakan valuasi harian portofolio berdasarkan replay data historis NAV (Pasar Uang BI Rate, Obligasi `XISI.JK`, dan Saham `^JKSE`), filter rentang `7 Hari / 30 Hari / Semua`, serta ekspor laporan CSV.
- **Arus Kas & Transaksi Virtual (`/simulation/transactions`)**: Simulasi top-up modal (DCA) dan penarikan dana virtual dengan pencatatan buku besar transaksi (`portfolio_transactions`), filter riwayat, serta ekspor CSV transaksi.
- **Akademi Cuan (`/learn`)**: 6 modul edukasi finansial terstruktur lengkap dengan kuis literasi dan pelacakan progres.
- **Gamifikasi & Papan Peringkat (`/achievements` & `/leaderboard`)**: 6 pencapaian badge, streak harian & rekor terbaik, daftar misi investasi, dan papan peringkat simulasi yang menyamarkan nama demi privasi.
- **Pusat Bantuan & Halaman Legal (`/help`, `/terms`, `/privacy`)**: FAQ interaktif dengan pencarian & filter kategori, ketentuan penggunaan simulasi, dan kebijakan privasi.
- **Production Readiness**: Security headers middleware, rate limiting, custom error pages (`403/404/419/429/500/503`), health endpoint (`/health`), sitemap XML (`/sitemap.xml`), dan konfigurasi container Docker.

---

## Tech Stack

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: Livewire 3 & Volt (`wire:navigate`), Alpine.js, Chart.js
- **Styling**: Tailwind CSS v4 + Design Tokens (`Plus Jakarta Sans` & `Inter`, Light/Dark Mode)
- **Database**: SQLite (default lokal) atau PostgreSQL/MySQL untuk deployment cloud
- **Quality & Build**: PHPUnit 12, Laravel Pint, Vite 8

---

## Menjalankan Secara Lokal

1. Salin environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

2. Instal dependensi & bangun aset frontend:
   ```bash
   composer install
   npm install
   npm run build
   ```

3. Jalankan migrasi dan seeder (idempoten):
   ```bash
   php artisan migrate --seed
   ```

4. Jalankan server pengembangan:
   ```bash
   composer run dev
   ```
   Akses di `http://127.0.0.1:8000`.

---

## Menjalankan Quality Assurance

```bash
./vendor/bin/pint --test
php artisan test
npm run build
```

---

## Production Deploy (Docker)

Proyek sudah dilengkapi `Dockerfile` multi-stage (`node:22-alpine` + `php:8.3-apache`) dan `docker/entrypoint.sh` yang otomatis menjalankan migrasi, seeding idempoten, serta cache konfigurasi/rute/view saat boot:

```bash
docker build -t cuancerdas:latest .
docker run -d -p 8080:80 \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e APP_KEY="base64:YOUR_GENERATED_KEY" \
  -e APP_URL="https://domainkamu.com" \
  cuancerdas:latest
```

Endpoint kesiapan produksi tersedia di `/health` dan `/up`.
