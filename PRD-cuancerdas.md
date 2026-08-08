# PRD — CuanCerdas (Robo-Advisor & Edukasi Finansial Gen Z)

> **Status:** Draft v1.0 — hasil brainstorming, siap jadi input build prompt Antigravity
> **Nama produk:** "CuanCerdas" adalah working title placeholder. Ganti sesuai selera sebelum dipakai publik.
> **Tujuan dokumen:** Portofolio/showcase project. Bukan produk finansial nyata — tidak menyentuh uang riil, broker, atau data pasar live.

---

## 1. Problem

Mayoritas Gen Z Indonesia melek soal cara *dapat* uang (side hustle, freelance, konten) tapi minim paparan ke cara *mengelola* uang — khususnya alokasi aset dan diversifikasi risiko. Produk investasi yang ada kebanyakan berasumsi user sudah paham profil risiko sendiri, padahal justru itu yang belum mereka punya. Akibatnya: uang nganggur di tabungan (tergerus inflasi) atau nekat all-in ke instrumen berisiko tinggi tanpa paham konsekuensinya.

CuanCerdas menjawab gap ini dengan pendekatan "kenali dulu, simulasikan dulu, baru paham" — bukan "sini kami investasikan uang lo".

## 2. Target User

**Persona utama:** Mahasiswa atau fresh graduate (20–26 tahun), penghasilan pertama dari kerja/freelance, belum pernah investasi selain nabung, familiar dengan app berbasis gamifikasi (Duolingo-style), skeptis terhadap "influencer investasi" tapi mau belajar kalau dikasih ruang aman buat coba-coba tanpa risiko uang beneran.

**Bukan target:** investor aktif yang sudah pegang portofolio riil, institusi, atau siapa pun yang mencari rekomendasi investasi berlisensi (produk ini eksplisit bukan itu).

## 3. Scope MVP

| Modul | Status |
|---|---|
| Auth (register/login) | MVP |
| Kuis Profil Risiko | MVP |
| Robo-Advisor Recommendation Engine (rule-based) | MVP |
| Virtual Portfolio / Paper Trading (nilai bergerak ngikutin data historis) | MVP |
| Edukasi Finansial (modul artikel + kuis literasi terpisah) | MVP |
| Gamifikasi (badge, streak) | MVP |
| Level sistem (leveling numerik di luar badge) | Out of scope — badge + streak sudah cukup untuk MVP |
| Rebalancing portofolio otomatis | Out of scope |
| Live market data / integrasi broker riil | Out of scope — keputusan eksplisit, lihat §9 |
| Multi-currency / instrumen luar reksadana (saham individual, crypto) | Out of scope |
| Notifikasi push/email | Out of scope |
| Admin panel CMS untuk kelola modul edukasi | Out of scope fase 1 — konten edukasi di-seed manual via seeder |

## 4. User Stories & Acceptance Criteria

### Epic A — Auth

**US-A1**: Sebagai pengunjung baru, saya ingin mendaftar dengan email & password, supaya progres kuis dan portofolio saya tersimpan.

- Given pengunjung berada di `/register`, When mengisi nama, email, password (min. 8 karakter) + konfirmasi password yang valid, Then akun `User` dibuat, sesi login otomatis dimulai, dan user diarahkan ke halaman Kuis Profil Risiko.
- Given email sudah terdaftar, When submit form register, Then muncul error validasi "Email sudah terdaftar" dan tidak ada record baru dibuat.

**US-A2**: Sebagai user terdaftar, saya ingin login, supaya saya bisa lanjut ke progres saya sebelumnya.

- Given kredensial valid, When submit `/login`, Then user diarahkan ke Dashboard jika sudah punya `RiskProfile`, atau ke Kuis Profil Risiko jika belum.
- Given kredensial salah, When submit `/login`, Then muncul pesan generik "Email atau password salah" (tidak membocorkan mana yang salah).

### Epic B — Kuis Profil Risiko

**US-B1**: Sebagai user baru, saya ingin menjawab kuis singkat toleransi risiko, supaya sistem tahu profil investor saya.

- Given user login tanpa `RiskProfile`, When user menjawab seluruh pertanyaan kuis (6–8 pertanyaan, tiap opsi punya bobot skor) dan submit, Then sistem menghitung skor total, memetakannya ke salah satu dari 3 tier preset (`konservatif` / `moderat` / `agresif`) berdasarkan rentang skor di `allocation_presets`, dan menyimpan `RiskProfile` baru.
- Given user login tanpa `RiskProfile` mencoba akses `/dashboard` langsung, Then di-redirect paksa ke `/quiz/risk-profile`.
- Given user submit kuis tanpa menjawab semua pertanyaan, Then muncul validation error dan tidak ada `RiskProfile` tersimpan.

**US-B2**: Sebagai user, saya ingin mengulang kuis, supaya profil saya bisa diperbarui kalau toleransi risiko saya berubah.

- Given user sudah punya `RiskProfile`, When memilih "Ulangi Kuis" dari pengaturan dan submit ulang, Then `profile_type` di-update dengan skor baru (histori skor lama tidak dihapus, disimpan sebagai log).
- Eksplisit: retake kuis **tidak** mengubah alokasi `VirtualPortfolio` yang sudah berjalan (rebalancing otomatis di luar scope — lihat §3).

### Epic C — Robo-Advisor Recommendation Engine

**US-C1**: Sebagai user dengan profil risiko, saya ingin melihat rekomendasi alokasi aset, supaya saya paham cara diversifikasi yang disarankan.

- Given `RiskProfile.profile_type` = konservatif/moderat/agresif, When user membuka `/recommendation`, Then sistem menampilkan preset split dari tabel `allocation_presets` (contoh: Konservatif 70% pasar uang / 20% obligasi / 10% saham-campuran) beserta penjelasan singkat bahasa awam kenapa split itu cocok untuk profil tersebut.
- Given tidak ada `allocation_presets` yang cocok dengan `profile_type` user (data korup/kosong), Then sistem menampilkan pesan error eksplisit "Rekomendasi belum tersedia" — bukan crash atau split kosong senyap.

### Epic D — Virtual Portfolio (Paper Trading)

**US-D1**: Sebagai user, saya ingin memulai simulasi portofolio dari rekomendasi saya, supaya saya bisa latihan investasi tanpa uang riil.

- Given user punya `RiskProfile` + rekomendasi, tanpa `VirtualPortfolio` aktif, When user klik "Mulai Simulasi" dan mengonfirmasi saldo awal virtual (default Rp1.000.000, dapat diubah dalam rentang Rp100.000–Rp100.000.000), Then sistem membuat `VirtualPortfolio` (started_at = hari ini, initial_balance = saldo yang dipilih) beserta `PortfolioAllocation` per kategori aset sesuai preset.
- Given user sudah punya `VirtualPortfolio` aktif, When mencoba akses `/simulation/start` lagi, Then di-redirect ke dashboard portofolio (satu user = satu portofolio aktif untuk MVP, tidak ada multi-portfolio).

**US-D2**: Sebagai user, saya ingin melihat nilai portofolio saya berubah dari waktu ke waktu, supaya saya paham dinamika investasi.

- Given `VirtualPortfolio` aktif, When user membuka `/dashboard`, Then sistem menghitung/mengambil nilai portofolio per hari sejak `started_at` menggunakan data `historical_navs` yang di-seed, ditampilkan sebagai line chart, plus nilai total saat ini dan return % dari saldo awal.
- Given belum ada cache nilai untuk tanggal hari ini, When dashboard diakses, Then sistem menghitung sekali dan menyimpannya ke cache (kunci: `portfolio_id + tanggal`) — bukan dihitung ulang di setiap request pada hari yang sama (lihat §8, Approach C).
- Given rentang tanggal yang dibutuhkan melebihi data historis yang tersedia (mis. portofolio sudah berjalan lebih lama dari dataset), Then sistem menampilkan data sampai tanggal terakhir yang tersedia beserta notice eksplisit "Data historis terbatas sampai [tanggal]" — bukan gagal senyap atau error 500.

### Epic E — Edukasi Finansial

**US-E1**: Sebagai user, saya ingin membaca modul edukasi singkat, supaya saya paham dasar-dasar investasi.

- Given daftar modul di `/learn`, When user membuka satu modul, Then konten ditampilkan dan tombol "Tandai Selesai" tersedia; klik tombol tersebut membuat/update `UserModuleProgress` dengan `completed_at`.
- Given modul sudah ditandai selesai sebelumnya, When user membukanya lagi, Then status "Selesai ✓" ditampilkan (idempotent, tidak dobel record).

**US-E2**: Sebagai user, saya ingin mengerjakan kuis literasi per modul, supaya saya bisa menguji pemahaman saya.

- Given modul dengan kuis terlampir, When user submit jawaban, Then skor dihitung dan ditampilkan langsung, hasil disimpan; skor ≥70% memicu badge terkait modul tersebut.
- Given user sudah lulus kuis modul yang sama sebelumnya, When mengerjakan ulang dan lulus lagi, Then badge tidak diberikan dua kali (idempotent, lihat US-F1).

### Epic F — Gamifikasi

**US-F1**: Sebagai user, saya ingin mendapat badge atas pencapaian tertentu, supaya saya termotivasi lanjut.

- Given kriteria badge terdefinisi (contoh: "Kuis Profil Pertama", "Modul Pertama Selesai", "Portofolio Pertama Dibuat", "Streak 7 Hari"), When aksi pemicu terjadi, Then `UserBadge` dibuat sekali — pengecekan "sudah punya badge ini?" wajib sebelum insert, supaya tidak terjadi duplikasi walau aksi pemicu terjadi berkali-kali.

**US-F2**: Sebagai user, saya ingin melihat streak harian saya, supaya saya terdorong untuk kembali tiap hari.

- Given user melakukan aktivitas yang di-track (login, selesai modul, buka dashboard portofolio) pada suatu hari, When itu aktivitas pertama di hari itu, Then: jika `last_activity_date` = kemarin → `current_streak += 1`; jika `last_activity_date` < kemarin (ada gap) → `current_streak = 1`; jika `last_activity_date` = hari ini → tidak berubah (idempotent per hari).
- Given `current_streak` baru melebihi `longest_streak`, Then `longest_streak` diperbarui mengikuti.

## 5. Data Model (ringkasan entitas)

```
users
risk_profiles        (user_id, profile_type, score, computed_at)
allocation_presets    (profile_type, asset_category, percentage)   -- seed data, bukan user-editable
asset_categories       (pasar_uang | obligasi | saham_campuran)
historical_navs        (asset_category_id, date, nav_value)        -- seed dari dataset historis riil (§9)
virtual_portfolios      (user_id, initial_balance, started_at)
portfolio_allocations   (portfolio_id, asset_category_id, percentage, amount_invested)
portfolio_value_cache   (portfolio_id, date, computed_value)        -- lazy cache, Approach C
education_modules       (title, content, category, order)
user_module_progress    (user_id, module_id, completed_at)
literacy_quizzes        (module_id)
literacy_quiz_attempts   (user_id, quiz_id, score, passed, attempted_at)
badges                  (code, name, description, icon, trigger_type)
user_badges              (user_id, badge_id, earned_at)  -- unique(user_id, badge_id)
user_streaks             (user_id, current_streak, longest_streak, last_activity_date)
```

## 6. Non-Functional Requirements

- **Tech stack:** Laravel 13.x (PHP 8.3+ minimum, mengikuti requirement resmi Laravel 13), Livewire 3.x, Alpine.js, Tailwind CSS. Lihat Design System untuk detail.
- **Auth:** Laravel Breeze (Livewire stack) sebagai starter kit — bukan Jetstream, terlalu berat untuk scope MVP ini (YAGNI: tidak butuh teams/API tokens).
- **Data historis:** static seed, bukan live API (keputusan eksplisit user, lihat §9). Tidak ada job scheduler/cron wajib untuk fitur inti berjalan (lihat §8, Approach C).
- **Tidak ada transaksi uang riil** di seluruh sistem — tidak ada integrasi payment gateway, tidak ada KYC.
- **Aksesibilitas:** kontras warna WCAG AA minimum untuk seluruh komponen (dicek terpisah per light/dark mode — lihat Design System).

## 7. Success Metric

Untuk konteks portofolio/showcase (bukan produk live dengan traffic): **satu metrik yang membuktikan sistem berfungsi end-to-end** — seorang user baru bisa mendaftar → menyelesaikan kuis profil risiko → melihat rekomendasi → memulai simulasi portofolio → melihat grafik nilai portofolio bergerak berdasarkan data historis riil → menyelesaikan minimal satu modul edukasi + kuisnya → mendapat minimal satu badge, seluruhnya tanpa error, dalam satu sesi, terverifikasi dengan bukti (screen recording / test otomatis), bukan klaim "sudah jalan" tanpa bukti.

## 8. Keputusan Arsitektur: Perhitungan Nilai Portofolio (Approach C)

Nilai `VirtualPortfolio` **tidak** dihitung via scheduled job/cron (Approach A ditolak — butuh scheduler reliable yang rawan putus di hosting gratisan/showcase deployment), dan **tidak** dihitung ulang penuh di setiap request (Approach B ditolak — makin lama akun aktif makin berat).

**Dipakai:** hybrid lazy-compute + cache. Data historis NAV di-seed sekali. Nilai portofolio per hari dihitung saat pertama kali diakses untuk tanggal tersebut, hasilnya disimpan ke `portfolio_value_cache` (kunci: `portfolio_id + date`), dan tidak dihitung ulang untuk tanggal yang sama selanjutnya. Tidak butuh cron sama sekali; scaling computation cost sebanding jumlah hari unik yang benar-benar dibuka user, bukan jumlah request.

## 9. Assumptions & Open Questions

- **[ASUMSI — perlu tindakan manual dari Rizqi]** Dataset `historical_navs` adalah data historis NAV riil (disederhanakan ke 3 kategori: pasar uang, obligasi, saham/campuran) yang harus disiapkan sendiri dari sumber publik (mis. data reksadana Bareksa/OJK/Bank Indonesia), diformat sebagai CSV, dan di-seed via Laravel seeder. **Antigravity tidak bisa menghasilkan data ini sendiri** — ini bukan gap implementasi, ini kebutuhan data eksternal yang wajib dipenuhi sebelum seeder bisa dijalankan penuh. Skema CSV yang diharapkan seeder: `asset_category,date,nav_value`.
- **Belum diputuskan:** jumlah tier profil risiko — PRD ini mengasumsikan 3 tier (konservatif/moderat/agresif) berdasarkan diskusi awal yang menyebut "3–5 profil". Jika ingin 5 tier, `allocation_presets` dan mapping skor kuis di §4/US-B1 perlu direvisi sebelum build dimulai.
- **Belum diputuskan:** bahasa/nada konten edukasi (formal vs santai Gen Z) — default asumsi: santai tapi tetap akurat secara finansial, konsisten dengan target persona.

## 10. Out of Scope (restated eksplisit untuk agent build prompt)

Poin ini WAJIB dimasukkan verbatim ke build prompt Antigravity sebagai boundary, karena ini titik paling rawan over-build:

- Tidak ada integrasi broker/payment gateway riil dalam bentuk apa pun.
- Tidak ada live market data API.
- Tidak ada rebalancing otomatis portofolio.
- Tidak ada multi-portfolio per user.
- Tidak ada admin CMS untuk kelola konten edukasi (seed manual saja).
- Tidak ada sistem level numerik terpisah dari badge.
- Tidak ada notifikasi push/email.
- Tidak ada dark mode di luar apa yang didefinisikan token system (jangan invent varian tema baru).
