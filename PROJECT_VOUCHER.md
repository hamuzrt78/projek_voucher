# PROJECT

Nama Project:
Sistem Informasi Pengajuan Voucher Keuangan

Framework:
Laravel 12

Database:
MySQL (XAMPP)

Frontend:
Blade + Bootstrap 5 + AdminLTE

Backend:
Laravel MVC

Authentication:
Laravel Breeze

Authorization:
Spatie Laravel Permission

PDF:
barryvdh/laravel-dompdf

Database Migration:
Laravel Migration

ORM:
Eloquent

===================================================

# DESKRIPSI PROJECT

Membangun aplikasi pengajuan Voucher Keuangan yang memiliki 3 role utama yaitu

1. Super Admin
2. Admin
3. User

Sistem ini digunakan untuk membuat Voucher Pengeluaran perusahaan.

Setiap Voucher akan memiliki Nomor Surat (NO NS) yang dibuat otomatis berdasarkan divisi user.

===================================================

# ROLE

## SUPER ADMIN

PIC:
IT

Hak Akses

- Login
- Dashboard
- CRUD User
- CRUD Role
- CRUD Bagian
- CRUD Divisi
- Assign User ke Bagian
- Assign User ke Role
- Melihat seluruh Voucher
- Mengubah Status Voucher
- Reset Password User
- Melihat Log Aktivitas

===================================================

## ADMIN

PIC:
Keuangan & Akuntansi

Hak Akses

- Login
- Dashboard
- CRUD Data Anggaran
- CRUD Pos Biaya
- CRUD Target Anggaran
- Melihat Pengajuan Voucher
- Menyetujui Voucher
- Menolak Voucher
- Export PDF
- Export Excel

===================================================

## USER

Hak Akses

- Login
- Dashboard
- Mengisi Form Pengajuan Voucher
- Melihat Status Voucher
- Download Voucher PDF
- Edit Voucher sebelum disetujui

===================================================

# STRUKTUR BAGIAN

Master Bagian

- IT
- SEKRETARIAT
- OPERASIONAL
- SDM
- PEMASARAN
- LOGISTIK
- PRODUKSI
- KEUANGAN
- AKUNTANSI

Setiap bagian memiliki kode.

Contoh

IT = IT

SEKRETARIAT = SEK

OPERASIONAL = OPS

SDM = SDM

PEMASARAN = PMS

LOGISTIK = LOG

PRODUKSI = PRD

KEUANGAN = KEU

AKUNTANSI = AKT

===================================================

# FORMAT NOMOR SURAT

Nomor Surat dibuat otomatis.

Format

KODEBAGIAN-NS-000001-DDMMYYYY

Contoh

SEK-NS-000001-02072026

OPS-NS-000002-02072026

IT-NS-000003-02072026

Nomor urut menggunakan Auto Increment berdasarkan masing-masing bagian.

Contoh

SEK

SEK-NS-000001
SEK-NS-000002
SEK-NS-000003

OPS

OPS-NS-000001
OPS-NS-000002

Tidak boleh tercampur.

===================================================

# STATUS VOUCHER

Draft

Submitted

Approved

Rejected

Finished

===================================================

# DATABASE

users

id

role_id

bagian_id

name

username

email

password

status

timestamps

===================================================

roles

id

nama_role

timestamps

===================================================

bagians

id

nama_bagian

kode_bagian

timestamps

===================================================

anggarans

id

kode_anggaran

nama_anggaran

target

realisasi

sisa

tahun

timestamps

===================================================

pos_biayas

id

nama_biaya

anggaran

timestamps

===================================================

vouchers

id

nomor_surat

user_id

bagian_id

anggaran_id

pos_biaya_id

tanggal

nilai

terbilang

keterangan

status

approved_by

approved_at

timestamps

===================================================

approval_logs

id

voucher_id

user_id

status

catatan

created_at

===================================================

activity_logs

id

user_id

aktivitas

ip_address

browser

created_at

===================================================

# DASHBOARD SUPER ADMIN

Card

Total User

Total Bagian

Total Voucher

Voucher Hari Ini

Voucher Approved

Voucher Pending

Grafik Voucher Bulanan

Grafik Pengeluaran

===================================================

# DASHBOARD ADMIN

Card

Total Anggaran

Total Pengajuan

Total Approved

Total Rejected

Sisa Anggaran

===================================================

# DASHBOARD USER

Card

Jumlah Pengajuan

Pending

Approved

Rejected

===================================================

# FORM PENGAJUAN VOUCHER

Field

Tanggal

Nomor Surat (otomatis)

Nama Pemohon

Bagian

Pos Biaya

Anggaran

Nilai

Terbilang (otomatis)

Keterangan

Upload Lampiran

Submit

===================================================

# GENERATE PDF

Saat Voucher disetujui

Generate Voucher PDF.

Layout mengikuti contoh Voucher perusahaan.

Isi PDF

Logo

Nama Perusahaan

Tanggal

NO NS

Nilai

Terbilang

Keterangan

Cash Flow

Alokasi Target

Pos Biaya

Tanda tangan

Yang Meminta

Menyetujui

QR Code Validasi

===================================================

# VALIDASI

Nomor Surat tidak boleh duplikat.

Anggaran tidak boleh minus.

Nilai harus numeric.

Tanggal wajib diisi.

===================================================

# FITUR TAMBAHAN

Search

Filter

Sorting

Pagination

Export Excel

Export PDF

Print Voucher

Dark Mode

Activity Log

Notification

===================================================

# UI

Gunakan AdminLTE.

Responsive.

Sidebar.

Navbar.

Breadcrumb.

DataTable.

SweetAlert.

Toast Notification.

===================================================

# STRUKTUR FOLDER

Gunakan Laravel Best Practice.

Controller

Service

Repository

Request Validation

Policy

Middleware

Helper

Trait

Seeder

Factory

===================================================

# SEEDER

Buat Seeder otomatis.

Role

Super Admin

Admin

User

Bagian

IT

SEKRETARIAT

OPERASIONAL

SDM

PEMASARAN

LOGISTIK

PRODUKSI

KEUANGAN

AKUNTANSI

===================================================

# LOGIN

Gunakan Laravel Breeze.

Password Hash.

Remember Me.

Forgot Password.

===================================================

# SECURITY

CSRF

Validation

Gate

Policy

Role Permission

Middleware

===================================================

# OUTPUT

Generate seluruh project Laravel lengkap mulai dari:

Migration

Model

Seeder

Factory

Middleware

Policy

Controller

Route

Blade

Bootstrap

CRUD

Authentication

Authorization

Generate Nomor Surat

Generate PDF

Approval Workflow

Export

Dashboard

Siapkan project agar dapat langsung dijalankan menggunakan:

php artisan migrate --seed

php artisan serve