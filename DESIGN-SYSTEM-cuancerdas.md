# Design System — CuanCerdas

> Companion ke `PRD-cuancerdas.md`. Dokumen ini adalah input build prompt untuk Antigravity — bukan referensi umum, jadi setiap keputusan di sini final kecuali direvisi eksplisit.

---

## 1. Tech Stack (konfirmasi versi)

- **Laravel 13.x** (stable terbaru per Agustus 2026, PHP 8.3+ wajib — ini requirement resmi Laravel 13, bukan pilihan)
- **Livewire 3.x** untuk reaktivitas server-driven
- **Alpine.js** (sudah bundled default di starter kit Livewire) untuk interaksi client-side ringan (toggle, animasi kecil) yang tidak butuh roundtrip server
- **Tailwind CSS** (v4, default starter kit Laravel terbaru) sebagai utility layer — token system di bawah dikonsumsi lewat `@theme` Tailwind, bukan file CSS terpisah
- **Starter kit:** Laravel Breeze (Livewire stack) — alasan: cukup untuk auth dasar, tidak overkill seperti Jetstream yang bawa fitur teams/API token yang di luar scope (lihat PRD §6)
- **Chart library:** Chart.js via CDN — ringan, tidak butuh build step Node tambahan, cukup untuk line chart pertumbuhan portofolio dan pie chart alokasi aset

## 2. Design Direction

**Vibe:** "Trustworthy tapi bukan bank tua" — fintech app harus kelihatan kredibel (bukan norak), tapi target Gen Z butuh energi visual, bukan tampilan korporat kaku. Gaya: **flat design dengan aksen bold color-block**, bukan glassmorphism/neumorphism (keduanya rawan bikin angka finansial susah dibaca — kontras dan legibility harus menang di atas tren visual).

## 3. Design Tokens (3-tier architecture)

Tidak ada nilai warna mentah (hex) langsung dipakai di komponen Blade/Livewire manapun — semua lewat token. Kalau ada hex code hardcoded di luar file token, itu bug.

### Tier 1 — Primitives (`resources/css/tokens.css`, dikonsumsi via Tailwind `@theme`)

```css
@theme {
  /* Brand — indigo sebagai warna kepercayaan/utama */
  --color-brand-50:  #eef2ff;
  --color-brand-100: #e0e7ff;
  --color-brand-300: #a5b4fc;
  --color-brand-500: #6366f1;
  --color-brand-600: #4f46e5;
  --color-brand-700: #4338ca;
  --color-brand-900: #312e81;

  /* Growth accent — hijau lime untuk "cuan"/pertumbuhan positif */
  --color-growth-100: #dcfce7;
  --color-growth-500: #22c55e;
  --color-growth-700: #15803d;

  /* Risk/negative accent — untuk penurunan nilai portofolio, badge risiko tinggi */
  --color-risk-100: #fee2e2;
  --color-risk-500: #ef4444;
  --color-risk-700: #b91c1c;

  /* Neutral gray ramp */
  --color-gray-50:  #f8fafc;
  --color-gray-100: #f1f5f9;
  --color-gray-200: #e2e8f0;
  --color-gray-400: #94a3b8;
  --color-gray-600: #475569;
  --color-gray-800: #1e293b;
  --color-gray-900: #0f172a;
}
```

### Tier 2 — Semantic (theme-aware)

```css
:root, [data-theme="light"] {
  --color-text-primary: var(--color-gray-900);
  --color-text-secondary: var(--color-gray-600);
  --color-bg-primary: #ffffff;
  --color-bg-secondary: var(--color-gray-50);
  --color-surface-raised: #ffffff;
  --color-border-default: var(--color-gray-200);
  --color-interactive-primary: var(--color-brand-600);
  --color-interactive-primary-hover: var(--color-brand-700);
  --color-positive: var(--color-growth-500);
  --color-negative: var(--color-risk-500);
  --shadow-md: 0 4px 6px rgba(15, 23, 42, 0.08);
}

[data-theme="dark"] {
  --color-text-primary: var(--color-gray-50);
  --color-text-secondary: var(--color-gray-400);
  --color-bg-primary: #0c1222;          /* bukan hitam murni */
  --color-bg-secondary: #10172a;
  --color-surface-raised: #151b2e;       /* lebih terang dari bg = elevasi */
  --color-border-default: rgba(255, 255, 255, 0.1);
  --color-interactive-primary: var(--color-brand-300);
  --color-interactive-primary-hover: var(--color-brand-100);
  --color-positive: #4ade80;             /* growth-500 dinaikkan lightness-nya biar tetap kontras di dark */
  --color-negative: #f87171;
  --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.5);
}
```

### Tier 3 — Component

```css
:root {
  --button-primary-bg: var(--color-interactive-primary);
  --card-bg: var(--color-surface-raised);
  --card-shadow: var(--shadow-md);
  --badge-earned-bg: var(--color-growth-100);
  --badge-locked-bg: var(--color-gray-100);
  --chart-line-portfolio: var(--color-interactive-primary);
  --chart-line-positive-fill: var(--color-positive);
  --chart-line-negative-fill: var(--color-negative);
}
```

**Dark mode = redesain, bukan inversi.** Lima aturan wajib (lihat `design-token-system` skill untuk detail lengkap):
1. Tidak ada `#000`/`#fff` murni.
2. Elevasi di dark mode dari surface lebih terang, bukan shadow lebih tebal.
3. Warna brand/interactive di-lighten & desaturate sedikit di dark mode.
4. Border pakai `rgba(255,255,255,0.1)`, bukan border light-mode yang di-reuse.
5. Kontras dicek terpisah per tema — WCAG AA 4.5:1 teks body, 3:1 UI besar/large text.

Implementasi toggle: inline script di `<head>` sebelum CSS load (anti-flash), simpan preferensi ke `localStorage`, hormati `prefers-color-scheme` sebagai default. Pattern lengkap ada di `design-token-system` skill — jangan reinvent.

## 4. Typography

- **Font pairing:** `Plus Jakarta Sans` (heading, bold/geometris, terasa modern-Gen Z tanpa norak) + `Inter` (body, legibility tinggi untuk angka finansial). Load via Google Fonts, self-host jika showcase perlu skor Lighthouse bagus.
- **Scale:** `text-sm` (14px) body sekunder, `text-base` (16px) body utama, `text-xl`–`text-3xl` untuk angka portofolio (angka besar = hierarki visual utama di dashboard), `text-4xl`–`text-5xl` khusus hero landing page.
- **Angka finansial selalu pakai `font-variant-numeric: tabular-nums`** — supaya digit align rapi di tabel/chart, tidak "goyang" saat update reaktif Livewire.

## 5. Spacing & Layout

- Base unit 4px (Tailwind default). Card padding standar `p-6`. Gap antar card di grid `gap-4` (mobile) / `gap-6` (desktop).
- Layout dashboard: sidebar kiri collapsible (nav utama: Dashboard, Simulasi, Edukasi, Profil) di desktop, bottom nav bar di mobile — pola navigasi khas app Gen Z (Duolingo/Jenius-style), bukan navbar horizontal klasik.
- Max content width `max-w-5xl` untuk halaman non-dashboard (kuis, artikel edukasi) — teks panjang tidak boleh full-bleed di layar lebar, merusak keterbacaan.

## 6. Komponen Kunci (Livewire)

Konvensi penamaan komponen Livewire mengikuti domain, bukan halaman generik — memudahkan Antigravity membangun per-unit tanpa tabrakan tanggung jawab:

```
app/Livewire/
  Auth/                     (dari Breeze, jangan dimodifikasi strukturnya)
  Quiz/
    RiskProfileQuiz.php      # Epic B
    LiteracyQuiz.php         # Epic E — komponen terpisah, JANGAN reuse RiskProfileQuiz
  Recommendation/
    AllocationSummary.php    # Epic C — read-only, tidak ada state mutation
  Portfolio/
    StartSimulation.php      # Epic D — form konfirmasi saldo awal
    PortfolioDashboard.php   # Epic D — chart + ringkasan, computed property untuk cache lookup
  Education/
    ModuleList.php
    ModuleDetail.php         # tombol "Tandai Selesai" di sini
  Gamification/
    BadgeShelf.php            # read-only display, TIDAK menghitung logika award (itu di Service layer)
    StreakIndicator.php
```

**Aturan tegas:** logika penghitungan (scoring kuis, mapping alokasi, award badge, kalkulasi nilai portofolio + cache) **tidak boleh** hidup di dalam Livewire component. Livewire component hanya orchestrate UI + panggil Service class (`app/Services/RiskScoringService.php`, `app/Services/PortfolioValuationService.php`, `app/Services/BadgeAwardService.php`). Ini bukan preferensi gaya — ini yang bikin logika testable lewat unit test tanpa harus boot Livewire test harness tiap kali (selaras dengan kebutuhan bukti evidence-based di PRD §7).

### Pola komponen visual

- **Card metrik dashboard:** angka besar di atas (nilai portofolio saat ini), label kecil di bawah, indikator naik/turun pakai warna `--color-positive`/`--color-negative` + ikon panah — jangan cuma warna (aturan WCAG: jangan andalkan warna doang untuk makna, lihat §3 accessibility).
- **Badge card:** dua state visual jelas — earned (`--badge-earned-bg`, ikon full-color) vs locked (`--badge-locked-bg`, ikon grayscale/opacity 40%). User harus bisa lihat sekilas badge mana yang belum didapat sebagai motivasi, bukan disembunyikan.
- **Chart pertumbuhan portofolio:** line chart Chart.js, area fill di bawah garis pakai gradient dari `--chart-line-positive-fill` ke transparent kalau return positif, sebaliknya kalau negatif. Selalu sertakan tabel data alternatif tersembunyi (`sr-only` atau expandable) untuk screen reader — chart visual saja tidak cukup aksesibel.

## 7. Verification Checklist (sebelum fitur visual diklaim "selesai")

- [ ] Setiap komponen baru dirender & dicek di **kedua** tema (light & dark), bukan diasumsikan ikut karena "pakai token yang sama".
- [ ] Kontras dicek independen per tema.
- [ ] Tidak ada hex value hardcoded di luar `tokens.css` — grep cepat sebagai sanity check.
- [ ] Tidak ada flash tema salah saat reload.
- [ ] Toggle tema persisten setelah reload.
- [ ] Semua angka finansial pakai `tabular-nums`.
- [ ] Indikator naik/turun tidak hanya mengandalkan warna (ada ikon/teks pendamping).
