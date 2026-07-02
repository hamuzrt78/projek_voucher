# IBP Voucher - Sistem Pengajuan Voucher

Aplikasi berbasis web untuk mengelola pengajuan voucher, persetujuan keuangan, dan master data. Dibangun menggunakan **Laravel 11**, **Bootstrap 5**, dan **AdminLTE 4**.

## 🚀 Fitur Utama
- **Autentikasi & Role**: Multi-role (Super Admin, Admin Keuangan, User) menggunakan Spatie Permission.
- **Master Data**: Pengelolaan Data User, Role, Bagian (Divisi), dan Pos Biaya.
- **Pengajuan Voucher**: Input voucher beserta *upload* file pendukung.
- **Export & Import**: Fitur ekspor/impor data menggunakan Excel.
- **Laporan & Riwayat**: Manajemen riwayat voucher untuk verifikasi dan monitoring.
- **UI Modern**: Desain rapi dan responsif dengan integrasi *SweetAlert2* untuk *pop-up* notifikasi.

---

## 🛠️ Persyaratan Sistem (Prerequisites)
Pastikan perangkat Anda sudah terinstal:
- **PHP** >= 8.2
- **Composer** (Package Manager untuk PHP)
- **Node.js & NPM** (Package Manager untuk Javascript & aset)
- **MySQL / MariaDB** (Database)

---

## 📖 Tata Cara Instalasi

Ikuti langkah-langkah di bawah ini untuk menjalankan *project* secara lokal di perangkat Anda:

### 1. Kloning Repositori (Download Project)
```bash
git clone <url_repositori_anda>
cd projek_voucher
```
*(Atau ekstrak file zip project ini lalu masuk ke folder hasil ekstraksinya melalui terminal/CMD).*

### 2. Install Dependensi PHP
Jalankan composer untuk menginstal semua library Laravel:
```bash
composer install
```

### 3. Install Dependensi Node.js (Frontend)
Instal *package* front-end dan lakukan kompilasi aset (Tailwind/CSS/JS):
```bash
npm install
npm run build
```

### 4. Konfigurasi Environment (File .env)
Duplikat file `.env.example` dan ubah namanya menjadi `.env`:
- **Windows**: `copy .env.example .env`
- **Mac/Linux**: `cp .env.example .env`

Setelah itu, jalankan perintah untuk meng-generate *App Key*:
```bash
php artisan key:generate
```

### 5. Pengaturan Database
1. Buka aplikasi manajemen *database* Anda (contoh: *phpMyAdmin* atau *HeidiSQL*).
2. Buat *database* baru dengan nama: `projek_voucher`.
3. Buka file `.env` di text editor Anda, lalu atur bagian koneksi *database* seperti ini:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projek_voucher
DB_USERNAME=root
DB_PASSWORD=
```
*(Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi lokal Anda).*

### 6. Migrasi Tabel & Data Awal (Seeding)
Jalankan perintah di bawah ini untuk membuat tabel di *database* sekaligus mengisi data bawaan (*Role*, *Bagian*, *User*, dan *Pos Biaya*):
```bash
php artisan migrate:fresh --seed
```

### 7. Buat Tautan Penyimpanan (Storage Link)
Karena sistem ini menangani *upload file/dokumen*, Anda wajib menautkan folder *storage* agar file bisa diakses melalui web:
```bash
php artisan storage:link
```

### 8. Jalankan Server Lokal
Mulai jalankan aplikasi di *localhost*:
```bash
php artisan serve
```
Aplikasi dapat diakses melalui browser di: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🔑 Akses Akun Bawaan (Default Login)
Berkat proses *seeding*, aplikasi ini sudah memiliki 3 level pengguna siap pakai. Gunakan akses berikut untuk login (semua password adalah: `password`):

| Role | Username | Email | Password |
|------|-----------|-------|----------|
| **Super Admin** | `superadmin` | superadmin@ibp.com | `password` |
| **Admin (Keuangan)** | `admin` | admin@ibp.com | `password` |
| **User (Sekretariat)** | `user` | user@ibp.com | `password` |

---

*Dikembangkan untuk kemudahan manajemen Voucher Internal.*
