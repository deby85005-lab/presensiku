# Sistem Manajemen Presensi & Kepegawaian (Attendance & Personnel Management System)

**Identitas Pembuat:**
- **Nama:** Putri Deby Prashanda
- **NIM:** 231011401833
- **Kelas:** 07TPLP022

## 1. Deskripsi dan Tujuan Aplikasi
Aplikasi ini adalah sistem manajemen terpadu berbasis web yang dirancang untuk mengelola data personal (mahasiswa dan pegawai), penjadwalan presensi dengan QR Code, pencatatan absensi harian, pengajuan izin/sakit (leave requests), serta rekapitulasi laporan presensi secara akurat. Tujuan utamanya adalah mendigitalisasi proses absensi dan administrasi akademik/kepegawaian secara transparan dan efisien.

## 2. Teknologi yang Digunakan
- **Framework:** Laravel 12 (PHP >= 8.2)
- **Database:** SQLite / MySQL / MariaDB
- **Frontend:** Blade Templates, Tailwind CSS / CSS
- **Authentication:** Laravel Auth (Session-based with role checks and account activation)

## 3. Fitur Utama
- **Autentikasi & Manajemen Akun:** Login berbasis role (`admin`, `Pegawai`, `Mahasiswa`) dengan validasi status aktif (`is_active`).
- **Manajemen Data Person (People):** Pengelolaan data master pegawai dan mahasiswa (NIP/NIM, departemen, kategori).
- **Penjadwalan & QR Code:** Pembuatan jadwal presensi harian/mingguan yang dilengkapi dengan token QR Code unik.
- **Pencatatan Presensi (Attendances):** Absensi harian dengan status (Hadir, Izin, Sakit, Alpa) dan waktu check-in/check-out.
- **Pengajuan Izin/Sakit (Leave Requests):** Fitur pengajuan permohonan izin atau sakit oleh pegawai/mahasiswa beserta status persetujuan.
- **Rekapitulasi Laporan (Reports):** Rekapitulasi data kehadiran untuk keperluan evaluasi administrasi.

## 4. Persyaratan Instalasi
- **PHP** >= 8.2
- **Composer**
- **Node.js & NPM**
- Ekstensi PHP: `Ctype`, `DOM`, `Fileinfo`, `Filter`, `Hash`, `Mbstring`, `OpenSSL`, `Pcre`, `PDO`, `Session`, `Tokenizer`, `XML`.

## 5. Langkah Instalasi dari Awal
1. **Clone atau Ekstrak Projek:**
   Pastikan folder projek berada di direktori kerja lokal Anda (tanpa folder `vendor` dan file `.env`).
2. **Install Dependensi PHP:**
   ```bash
   composer install
   ```
3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env`:
   - Windows (CMD/PowerShell): `copy .env.example .env`
   - Linux/macOS: `cp .env.example .env`
4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

## 6. Konfigurasi Database (SQLite & MySQL)
Aplikasi mendukung dua jenis database yang dapat diatur pada file `.env`:
- **SQLite (Default):**
  ```env
  DB_CONNECTION=sqlite
  # DB_DATABASE=database/database.sqlite
  ```
- **MySQL / MariaDB:**
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=nama_database_anda
  DB_USERNAME=root
  DB_PASSWORD=password_anda
  ```

## 7. Migration dan Seeder
Jalankan migrasi database dan pengisian data demo (seeder) dengan perintah:
```bash
php artisan migrate --seed
```
*(Perintah ini akan membuat seluruh tabel yang diperlukan serta memasukkan akun demonstrasi secara otomatis).*

## 8. Storage Link & Frontend Build
- Hubungkan storage untuk akses file publik:
  ```bash
  php artisan storage:link
  ```
- Install dan build aset frontend:
  ```bash
  npm install
  npm run build
  ```

## 9. Informasi Akun Demonstrasi
Seeder otomatis menyediakan akun demo berikut untuk pengujian tiap role. 

> **Peringatan Akademik:** Kredensial di bawah ini khusus untuk keperluan pengujian lokal/akademik. Wajib diganti sebelum deployment ke server produksi.

| Role | Email Login | Password Demo | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@example.com` | `password123` | Akses penuh dashboard administrasi, rekap, dan manajemen data. |
| **Pegawai** | `pegawai@example.com` | `password123` | Akses dashboard pegawai, presensi, dan pengajuan izin. |
| **Mahasiswa** | `mahasiswa@example.com` | `password123` | Akses dashboard mahasiswa, presensi QR, dan pengajuan izin. |

## 10. Cara Menjalankan Aplikasi
Jalankan server pengembangan lokal menggunakan Artisan:
```bash
php artisan serve
```
Buka browser dan akses URL yang tertera (biasanya `http://127.0.0.1:8000`), lalu login menggunakan salah satu akun demonstrasi di atas.
