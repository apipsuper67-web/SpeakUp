<p align="center">
  <img src="public/images/logo.jpg" width="110" alt="SpeakUp Logo" style="border-radius: 20px;">
</p>

<h1 align="center">SpeakUp — Platform Latihan Public Speaking & Mentoring Berbasis AI</h1>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Livewire-4.x-FB70A9?style=flat-square&logo=livewire&logoColor=white" alt="Livewire 4">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Google-Gemini_AI-4285F4?style=flat-square&logo=google&logoColor=white" alt="Gemini AI">
</p>

---

## Deskripsi Singkat Aplikasi

**SpeakUp** adalah aplikasi web interaktif untuk latihan *public speaking* yang menggabungkan **evaluasi otomatis berbasis kecerdasan buatan (Google Gemini AI)** dengan **bimbingan langsung dari mentor ahli**.

Melalui SpeakUp, peserta dapat memilih mentor sesuai bidang keahlian, mengakses materi latihan eksklusif, berlatih berbicara menggunakan rekaman suara (*Web Speech API & MediaRecorder*) maupun transkrip teks lengkap dengan *timer*, menerima skor dan saran perbaikan instan dari AI, memantau grafik perkembangan skor, menjadwalkan sesi mentoring privat tatap muka (VIP Zoom/Google Meet) via pembayaran QRIS, hingga memperoleh **Sertifikat Kelulusan** resmi setelah menyelesaikan program bimbingan.

---

## Fitur Utama

### 1. Portal Peserta
- **Beranda & Target Mingguan:** Ringkasan progres latihan mingguan, pengaturan target jumlah sesi per minggu (1–14 sesi), daftar mentor aktif, dan riwayat latihan terbaru.
- ** Eksplorasi & Pengajuan Mentor:** Pencarian mentor berdasarkan bidang keahlian, pengurutan berdasarkan rating/popularitas/sisa kuota, pengajuan bimbingan reguler, serta pembatalan pengajuan berstatus *pending*.
- **Sesi Mentoring VIP & Pembayaran QRIS:** Pemesanan jadwal sesi tatap muka privat (Zoom/Google Meet/Teams) dengan pemindaian QRIS mentor dan unggah bukti pembayaran privat.
- **Ruang Latihan Suara & Teks + Timer:** Latihan *public speaking* berdasarkan panduan materi mentor menggunakan mikrofon (*speech-to-text* & rekaman audio `.webm`) atau input transkrip teks dengan penghitung durasi waktu nyata.
- **Evaluasi Otomatis Gemini AI & Feedback Mentor:** Penilaian skor (0–100), analisis kelebihan, dan 3 saran konkret dari Gemini AI (dilengkapi fitur *Analisis Ulang*), pemutar rekaman audio privat, serta catatan evaluasi langsung dari mentor.
- **Riwayat & Grafik Progres:** Filter riwayat latihan berdasarkan rentang tanggal serta visualisasi grafik perkembangan skor AI pada 15 sesi latihan terbaru.
- **Ulasan Mentor & Sertifikat Kelulusan:** Pemberian rating bintang (1–5) dan ulasan untuk mentor, serta penerbitan otomatis sertifikat kelulusan siap cetak saat bimbingan dinyatakan selesai.
- **Manajemen Profil Peserta:** Statistik keseluruhan latihan, pembaruan nama lengkap & email, penggantian kata sandi dengan *rate limiter*, dan daftar sertifikat kelulusan.

### 2. Portal Mentor
- **Dashboard Analitik Mentor:** Statistik jumlah murid aktif terhadap kuota maksimal, pengajuan bimbingan baru, total materi, serta daftar latihan murid terbaru yang membutuhkan *feedback*.
- **Manajemen Pengajuan & Murid Aktif:** Penerimaan atau penolakan pengajuan bimbingan dengan proteksi batas kuota otomatis (*database transaction & row locking*), pemantauan murid aktif, dan penyelesaian program bimbingan untuk menerbitkan sertifikat murid.
- **Kelola Materi Latihan (CRUD):** Pembuatan, penyuntingan, dan penghapusan (*soft delete* aman tanpa merusak riwayat latihan murid) materi latihan beserta target durasi bicara.
- **Evaluasi & Feedback Rekaman Murid:** Mendengarkan rekaman audio latihan murid, membaca transkrip serta hasil analisis AI, dan memberikan catatan *feedback* pembinaan.
- **Kelola Sesi VIP & Verifikasi QRIS:** Verifikasi bukti transfer QRIS peserta untuk mengaktifkan tautan ruang meeting VIP atau menolak bukti yang tidak valid.
- **Pengaturan Profil, Kuota & QRIS Mentor:** Pengaturan biodata, bidang keahlian, pengalaman, kuota maksimal murid, nomor WhatsApp konsultasi, unggah foto profil & barcode QRIS, serta tarif dan jadwal VIP.

### 3. Keamanan & Kualitas Kode
- **Role-Based Access Control (RBAC):** Pemisahan hak akses ketat antara `peserta` dan `mentor` menggunakan middleware khusus (`role:peserta` & `role:mentor`).
- **Isolasi Data Privat (Anti-IDOR):** Rekaman suara latihan dan bukti pembayaran QRIS disimpan di penyimpanan privat (`storage/app/private`) dan hanya dapat diakses oleh pemilik data atau mentor terkait melalui *authorized controller*.
- **Security Headers & Rate Limiting:** Dilengkapi *HTTP Security Headers* (`X-Frame-Options`, `X-Content-Type-Options`, `Content-Security-Policy`, `Cache-Control: no-store` untuk halaman terautentikasi) serta *rate limiting* pada login, registrasi, ganti kata sandi, dan analisis AI.

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.3+) |
| **Full-Stack Reactive UI** | Laravel Livewire 4 & Alpine.js |
| **Frontend & Styling** | Tailwind CSS 4 (Desain *Claymorphism* Responsif) & Vite 8 |
| **Kecerdasan Buatan (AI)** | Google Gemini API (`gemini-2.5-flash` / `gemini-2.0-flash`) |
| **Browser Web API** | Web Speech API (*SpeechRecognition*) & MediaRecorder API |
| **Database** | MySQL / MariaDB / SQLite |
| **Testing** | PHPUnit 12 (Feature & Security Isolation Tests) |

---

## Struktur Folder Project

Struktur proyek disusun rapi mengikuti standar arsitektur **Laravel & Livewire**:

```text
SpeakUp/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # AuthController, AudioStreamController, BuktiVipController
│   │   └── Middleware/         # CekRole (RBAC), SecurityHeaders
│   ├── Livewire/
│   │   ├── Auth/               # Login, Register
│   │   ├── Mentor/             # Dashboard, Profil, PengajuanMasuk, MuridAktif, KelolaMateri, KelolaVip, DetailLatihan
│   │   ├── Peserta/            # Beranda, Profil, DaftarMentor, DetailMentor, MentorSaya, DaftarMateri, Latihan, HasilLatihan, Riwayat, Progres, BeriUlasan, Sertifikat
│   │   └── Landing.php         # Halaman utama publik
│   ├── Models/                 # User, ProfilMentor, Materi, PengajuanMentor, Latihan, Feedback, SesiVip, TargetMingguan, UlasanMentor
│   └── Services/               # AnalisisLatihanService (Integrasi Google Gemini AI)
├── config/                     # Konfigurasi aplikasi, database, filesystem, dan layanan API
├── database/
│   ├── factories/              # Factory model untuk pengujian
│   ├── migrations/             # Skema tabel database, indeks performa, dan soft deletes
│   └── seeders/                # DatabaseSeeder (Data awal mentor, peserta, materi, dan riwayat latihan)
├── public/                     # Entry point (index.php) & aset statis publik (logo, build Vite)
├── resources/
│   ├── css/ & js/              # Konfigurasi sumber Tailwind CSS 4 & JavaScript
│   └── views/
│       ├── layouts/            # Layout utama aplikasi (app.blade.php, guest.blade.php, clay-styles)
│       └── livewire/           # Tampilan komponen Blade Livewire (auth, mentor, peserta, landing)
├── routes/
│   └── web.php                 # Definisi seluruh rute publik, peserta, mentor, dan stream file privat
└── tests/
    ├── Feature/                # Pengujian halaman, aturan bisnis, keamanan isolasi data, dan profil peserta
    └── Unit/                   # Pengujian unit dasar
```

---

## Cara Instalasi

Pastikan perangkat Anda telah terpasang **PHP >= 8.3**, **Composer**, **Node.js & NPM**, serta **MySQL / SQLite**.

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/apipsuper67-web/SpeakUp.git
   cd SpeakUp
   ```

2. **Instal dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env` dan buat Application Key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell/CMD Anda juga dapat menggunakan `copy .env.example .env`)*

4. **Konfigurasi Database & API Key di file `.env`:**
   - **Opsi MySQL (Direkomendasikan):**
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=speakup
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - **Opsi SQLite (Tanpa setup server database tambahan):**
     Biarkan `DB_CONNECTION=sqlite` dan pastikan file `database/database.sqlite` telah dibuat.
   - **Integrasi Evaluasi AI (Opsional namun direkomendasikan):**
     Isi `GEMINI_API_KEY` dengan API key dari Google AI Studio:
     ```env
     GEMINI_API_KEY=masukkan_api_key_gemini_anda
     ```

5. **Jalankan migrasi database beserta data contoh (seeder) dan buat symbolic link storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Build aset frontend (Tailwind CSS & Vite):**
   ```bash
   npm run build
   ```

---

## Cara Menjalankan Project

### Menjalankan Server Aplikasi
Jalankan server pengembangan lokal Laravel:
```bash
php artisan serve
```
Lalu buka browser dan akses: **http://localhost:8000**

*(Untuk mode pengembangan aktif beserta hot-reload Vite dan queue/log secara bersamaan, Anda juga dapat menjalankan `composer run dev`.)*

### Menjalankan Pengujian Otomatis (Testing)
Untuk memastikan seluruh halaman, aturan bisnis, dan keamanan berjalan tanpa error:
```bash
php artisan test
```

---

## Akun Demo (Data Seeder)

Jika Anda menjalankan `php artisan migrate --seed`, Anda dapat langsung masuk menggunakan akun contoh berikut:

| Peran | Nama | Email | Kata Sandi |
| :--- | :--- | :--- | :--- |
| **Peserta** | Ahmad Fauzi | `peserta.ahmad@speakup.test` | `password` |
| **Peserta** | Siti Aisyah | `peserta.siti@speakup.test` | `password` |
| **Mentor** | Dr. Raditya Pratama, M.I.Kom | `mentor.raditya@speakup.test` | `password` |
| **Mentor** | Nadia Sarah, S.Sn | `mentor.nadia@speakup.test` | `password` |
| **Mentor** | Dimas Wicaksono, M.Pd | `mentor.dimas@speakup.test` | `password` |

---

## Lisensi

Proyek ini dikembangkan untuk tujuan pembelajaran dan pengembangan keterampilan *public speaking* berbasis teknologi web modern. Dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
