# SIMAK — Sistem Informasi Manajemen Akademik (SMK Wikrama Bogor)

Aplikasi web manajemen akademik berbasis **Laravel** dengan tampilan **Blade + Tailwind CSS** bertema warna **Navy, Emas, dan Putih** khas SMK Wikrama Bogor.

## Fitur Utama per Role

1. **Admin (`admin`)**
   - Dashboard statistik (Total Siswa, Total Guru, Total Jurusan, Total Rayon, serta distribusi & ketuntasan).
   - CRUD lengkap: Data Jurusan, Data Rayon, Mata Pelajaran, Jadwal Pelajaran, Data Guru, dan Data Siswa (otomatis membuat & menyinkronkan akun login `users`).
   - Pencarian dan filter data siswa berdasarkan Jurusan dan Rayon.

2. **Guru (`guru`)**
   - Dashboard ringkasan mata pelajaran, jumlah siswa ternilai, ketuntasan, dan jadwal mengajar.
   - Input & Edit Nilai Siswa berdasarkan pilihan Mapel & Rombel (kalkulasi otomatis `nilai_akhir` = rata-rata Tugas, UTS, UAS dan status ketuntasan terhadap KKM).
   - Rekapitulasi nilai per mata pelajaran beserta fitur cetak.

3. **Siswa (`siswa`)**
   - Dashboard profil siswa (NIS, Nama, Jenis Kelamin, Rombel, Jurusan, Rayon, Pembimbing Rayon) dan jadwal pelajaran rombel.
   - Transkrip / Daftar Nilai seluruh mata pelajaran dengan badge **Tuntas** (hijau) / **Remedial** (merah).
   - Cetak Laporan Nilai print-friendly (`window.print()`) dengan kop surat resmi SMK Wikrama Bogor.

## Akun Demo (Hasil Seeder)

Seluruh akun demo menggunakan kata sandi: `password`

| Role | Email | NIS / NIP | Password |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@smkwikrama.sch.id` | `ADM-2026001` | `password` |
| **Guru** | `guru@smkwikrama.sch.id` | `198904122015031001` | `password` |
| **Siswa** | `siswa@smkwikrama.sch.id` | `12611587` (Fahira Zaskya Salsabila) | `password` |

Seeder menyediakan 34 data siswa dari daftar yang diberikan. Akun siswa lainnya menggunakan alamat email berbentuk `<NIS>@smkwikrama.sch.id` dan kata sandi `password`.

## Langkah Menjalankan Proyek

1. **Masuk ke direktori proyek dan instal dependensi PHP**
   ```bash
   composer install
   ```
2. **Salin dan sesuaikan file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan konfigurasi database MySQL di `.env` sudah sesuai (misalnya `DB_DATABASE=simak_wikrama`, `DB_USERNAME=root`, `DB_PASSWORD=`) dan database `simak_wikrama` telah dibuat di MySQL.
3. **Jalankan migrasi dan database seeder**
   ```bash
   php artisan migrate --seed
   ```
4. **Jalankan server pengembangan Laravel**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.
