# Sistem Manajemen & Presensi Kepegawaian/Mahasiswa

Aplikasi web berbasis Laravel untuk pengelolaan data personal (mahasiswa & pegawai), penjadwalan QR Code, pencatatan presensi, pengajuan izin/sakit (leave requests), serta rekapitulasi laporan.

## Persyaratan Sistem
- **PHP** >= 8.2
- **Composer**
- **Node.js & NPM**
- Ekstensi PHP: `Ctype`, `DOM`, `Fileinfo`, `Filter`, `Hash`, `Mbstring`, `OpenSSL`, `Pcre`, `PDO`, `Session`, `Tokenizer`, `XML`, `PDO_SQLite` (untuk SQLite) atau `PDO_MySQL` (untuk MySQL).

---

## Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di komputer manapun (Windows / Linux / macOS) tanpa bergantung pada lokasi folder tertentu:

### 1. Clone atau Salin Projek
Pastikan projek berada di direktori kerja Anda (misal: `C:\projects\kepegawaian` di Windows atau `/var/www/html/kepegawaian` di Linux).

### 2. Install Dependensi PHP
Buka terminal pada root direktori projek, lalu jalankan:
```bash
composer install
```

### 3. Konfigurasi Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
- **Windows (Command Prompt / PowerShell):**
  ```cmd
  copy .env.example .env
  ```
- **Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Database
Aplikasi mendukung **SQLite** (default) maupun **MySQL / MariaDB**.
- **Menggunakan SQLite (Default / Tanpa Setup MySQL):**
  Pastikan file database SQLite kosong tersedia di `database/database.sqlite`. Di `.env`:
  ```env
  DB_CONNECTION=sqlite
  # DB_DATABASE=database/database.sqlite
  ```
- **Menggunakan MySQL / MariaDB:**
  Buat database baru di MySQL, lalu sesuaikan parameter berikut di `.env`:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=nama_database_anda
  DB_USERNAME=root
  DB_PASSWORD=password_anda
  ```

### 6. Konfigurasi Akun Administrator (Opsional untuk Seeder)
Pada file `.env`, Anda dapat menentukan kredensial admin awal yang akan dibuat secara otomatis saat seeding:
```env
ADMIN_NAME=Administrator
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password_rahasia_anda
```

### 7. Jalankan Migrasi dan Seeder
Jalankan perintah berikut untuk membuat tabel database dan mengisi data awal:
```bash
php artisan migrate --seed
```

### 8. Hubungkan Storage (Storage Link)
Untuk memastikan file yang diunggah dapat diakses publik melalui web:
```bash
php artisan storage:link
```

### 9. Install & Build Frontend Assets (Node.js)
```bash
npm install
npm run build
```

### 10. Jalankan Server Lokal
```bash
php artisan serve
```
Akses aplikasi melalui browser di `http://127.0.0.1:8000`.
