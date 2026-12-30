# SkillBridge SMK (Laravel + MySQL)

Platform persiapan karier berbahasa Indonesia untuk siswa SMK, sekolah, mitra industri (perusahaan), dan administrator.

Alur utama platform:
`Asesmen Kompetensi → Identifikasi Skill Gap → Akademi Belajar & Gamifikasi → Simulasi Interview → Portofolio → CV ATS-Friendly → Lamaran Kerja → Tracer Study Alumni`

---

## Tech Stack Aktual

- **Backend**: PHP `^8.3`, Laravel `^13.17`, MySQL 8 (default `.env.example`), SQLite `:memory:` (PHPUnit default)
- **Authorization**: `spatie/laravel-permission` (`^8.6`) + custom middleware (`ensure.role`, `profile.completed`, `activity.log`)
- **Frontend**: Blade Templates, **Bootstrap `5.3.9`**, Sass, Vite `8.0.0`, **Chart.js `4.6.3`**
- **Testing**: PHPUnit `12.5` (140 automated tests / 851 assertions)

---

## Ringkasan Fitur (Phase 1–5)

### Phase 1 — Fondasi & Autentikasi
- Landing page responsif, layout konsisten (`layouts/app.blade.php`), flash messages, dan modal konfirmasi global (`#confirmModal`).
- Registrasi dengan pemilihan peran (`student`, `school`, `company`), login, logout, hashing kata sandi (`Hash::make`), validasi unik `email` & `username`.

### Phase 2 — Basis Data & Arsitektur Backend
- 26 migrasi database (profil, asesmen, modul & misi belajar, badge, aktivitas, interview, portofolio, CV, lowongan, lamaran, tracer study, notifikasi, serta tabel Spatie Permission).
- 20 model Eloquent lengkap dengan relasi dan casts.
- Seeder komprehensif (role/permission, akun dummy 4 role, 2 paket asesmen, 10 modul belajar, 4 badge, lowongan, lamaran, portofolio, CV, dan tracer study).
- Custom middleware: `EnsureRole` (`ensure.role`), `EnsureProfileCompleted` (`profile.completed`), dan `LogUserActivity` (`activity.log`).

### Phase 3 — Fitur Utama Siswa
- **Asesmen Kompetensi (RPL & TKJ)**: timer 20 menit, penilaian di server, deteksi gap kompetensi (`< 70%`), laporan + grafik Chart.js + rekomendasi modul.
- **Akademi Belajar & Gamifikasi**: 10 modul (5 RPL, 5 TKJ), misi & kuis (HTML Markdown disanitasi dengan `html_input => strip`), XP, level (per 500 XP), 4 badge, dan riwayat aktivitas.
- **Simulasi Interview**: 3 pertanyaan per jurusan dengan evaluasi berbasis aturan (*rule-based*, bukan model AI eksternal) dan reward 150 XP.
- **Portofolio Kerja**: CRUD lengkap dengan upload gambar via Laravel `Storage` (`public` disk).
- **CV ATS Generator**: editor dua panel + pratinjau langsung + export cetak/PDF (`@media print`).

### Phase 4 — Bursa Kerja, Tracer Study & Pencarian
- **Lowongan Perusahaan**: CRUD lowongan, aktif/nonaktif, tinjau pelamar dengan filter tanggal/status dan pagination.
- **Portal Kerja Siswa**: filter jurusan, alur lamaran transaksional (`DB::transaction()`), cek kelengkapan CV & duplikasi, riwayat lamaran, dan pembatalan (`withdraw`).
- **Tracer Study Alumni & Dashboard Sekolah**: formulir tracer study siswa serta dashboard analitik sekolah dengan grafik Chart.js (latest submission per alumni unik).
- **Global Search**: pencarian lintas lowongan, modul belajar, dan portofolio dengan pagination Bootstrap 5.

### Phase 5 — Admin Dashboard, Export, Notifikasi & Finalisasi
- **P5-F1 — Admin Dashboard & Chart.js (`/admin/dashboard`)**: metrik real dari database melalui `AdminAnalyticsService` (total user per role, statistik asesmen & rata-rata readiness score per jurusan, lowongan aktif/nonaktif, distribusi status lamaran, hasil tracer study alumni unik, dan aktivitas terbaru platform).
- **P5-F2 — Admin CRUD & Spatie Permission (`/admin/users`, `/admin/roles`, `/admin/master`)**: manajemen pengguna (proteksi anti self-delete & anti self-demote), sinkronisasi permission per role Spatie (proteksi permission inti role `admin`), serta CRUD data master Modul Belajar & Badge dengan `FormRequest`, pagination, dan `#confirmModal`.
- **P5-F3 — Export Data CSV/PDF (`/exports/*`)**: export Tracer Study, Lowongan Kerja, Lamaran Kerja (dengan filter `vacancy_id`, `status`, `from`, `to`), dan Admin Report dalam format CSV (UTF-8 BOM + mitigasi CSV formula injection) dan PDF/Cetak A4 (`@media print`), lengkap dengan otorisasi per role dan proteksi anti-IDOR.
- **P5-F4 — Laravel Notifications (`mail` + `database`)**:
  - `NewJobApplicationNotification` dikirim ke akun perusahaan pemilik lowongan setelah siswa berhasil melamar.
  - `ApplicationStatusChangedNotification` dikirim ke akun siswa pelamar setelah perusahaan memperbarui status lamaran.
  - Keduanya dikirim setelah `DB::transaction()` berhasil commit.
- **P5-F5 — QA, Audit Keamanan & Dokumentasi**: full regression test lulus, audit otorisasi/XSS/raw SQL/responsivitas, dan pembaruan `README.md`.

---

## Panduan Setup Lokal

### Prasyarat
- PHP `>= 8.3` dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `sqlite3`/`pdo_sqlite`
- Composer `>= 2.x`
- Node.js & npm
- MySQL 8 (atau MariaDB yang kompatibel)

### Langkah Instalasi
1. **Install dependency PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Siapkan environment `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database di `.env` (default `.env.example`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skillbridge_smk
   DB_USERNAME=skillbridge
   DB_PASSWORD=skillbridge_secret
   MAIL_MAILER=log
   ```
   *(Catatan: `MAIL_MAILER=log` membuat notifikasi email tercatat aman di `storage/logs/laravel.log` selama pengembangan lokal.)*

3. **Buat symlink storage (untuk upload avatar & portofolio)**
   ```bash
   php artisan storage:link
   ```

4. **Jalankan migrasi & seeder**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Build frontend asset**
   - Untuk mode produksi / sekali build:
     ```bash
     npm run build
     ```
   - Untuk mode pengembangan (hot reload):
     ```bash
     npm run dev
     ```

6. **Jalankan server aplikasi**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://localhost:8000`.

---

## Menjalankan Automated Test

PHPUnit dikonfigurasi menggunakan SQLite `:memory:` di `phpunit.xml`:

```bash
php artisan test
```

Status regresi terakhir (Phase 1–5): **140 passed / 140 tests (851 assertions)**.

---

## Akun Dummy (Hasil Seeder)

Seluruh akun hasil `UserAndProfileSeeder` menggunakan password default: **`localhost`**

| Peran | Nama | Username | Email | Keterangan |
|---|---|---|---|---|
| **Admin** | Administrator SkillBridge | `admin_sb` | `admin@skillbridge.test` | Akses penuh `/admin/*` & semua export |
| **Sekolah** | Admin SMKN 1 Bandung | `smkn1_bdg` | `smkn1bandung@skillbridge.test` | SMK Negeri 1 Bandung |
| **Sekolah** | Admin SMKN 2 Jakarta | `smkn2_jkt` | `smkn2jakarta@skillbridge.test` | SMK Negeri 2 Jakarta |
| **Perusahaan** | HR PT Nusantara Tech | `nusantara_tech` | `hr@nusantaratech.test` | PT Nusantara Tech Solutions |
| **Perusahaan** | Recruitment PT Garuda Net | `garuda_net` | `recruit@garudanet.test` | PT Garuda Net Infrastruktur |
| **Siswa** | Febry Kaisar | `Febry K` | `febry@localhost` | RPL — SMKN 1 Bandung |
| **Siswa** | Rizky Pratama | `rizky_rpl` | `rizky@student.test` | RPL — SMKN 1 Bandung |
| **Siswa** | Siti Rahma | `siti_rpl` | `siti@student.test` | RPL — SMKN 1 Bandung |
| **Siswa** | Budi Santoso | `budi_rpl` | `budi@student.test` | RPL — SMKN 1 Bandung |
| **Siswa** | Dina Lestari | `dina_tkj` | `dina@student.test` | TKJ — SMKN 2 Jakarta |
| **Siswa** | Fajar Nugroho | `fajar_tkj` | `fajar@student.test` | TKJ — SMKN 2 Jakarta |
| **Siswa** | Nabila Putri | `nabila_tkj` | `nabila@student.test` | TKJ — SMKN 2 Jakarta |

> **Catatan keamanan & batasan:** Akun dummy di atas hanya untuk pengembangan/pengujian lokal. Ganti seluruh kredensial sebelum deployment ke lingkungan publik. Fitur simulasi interview berjalan secara *rule-based* (bukan AI generatif sungguhan), dan export PDF memakai tampilan cetak browser A4 (`@media print`).
