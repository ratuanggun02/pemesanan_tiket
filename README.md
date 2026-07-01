# 🏛️ Museum Ticket Booking System

**UAS Pemrograman Web — PHP Native OOP (MVC)**
Nama: **Ratu Anggun**
NIM: **251011700044**

Aplikasi web untuk mengelola data **pemesanan tiket kunjungan museum**, dibangun dengan PHP native menggunakan konsep **Object Oriented Programming (OOP)** dan pola folder bergaya MVC (Model–View–Controller).

---

## 1. Struktur Folder

```
UAS_251011700044_DATAPEMESANANTIKET/
├── config/
│   ├── Database.php        # Koneksi PDO ke MySQL (class Database)
│   └── Session.php         # Session management & auth guard (class Session)
├── controller/
│   ├── AuthController.php      # Login, registrasi, logout
│   ├── PemesananController.php # CRUD data pemesanan + dashboard
│   └── LaporanController.php   # Laporan + export PDF & Excel
├── model/
│   ├── User.php             # Query tabel users
│   └── Pemesanan.php        # Query tabel pemesanan (CRUD, search, filter)
├── lib/
│   ├── Validator.php        # Validasi input form & upload file
│   ├── SimplePDF.php        # Generator PDF tanpa dependency
│   └── SimpleExcel.php      # Generator Excel (.xls) tanpa dependency
├── view/
│   ├── auth/                # login.php, register.php
│   ├── layout/              # header.php (sidebar), footer.php
│   ├── dashboard/           # index.php
│   ├── pemesanan/           # list.php (CRUD+search), form.php (tambah/ubah)
│   └── laporan/             # index.php (filter + export)
├── assets/css/style.css     # Tema Navy - Gold - White
├── uploads/                 # Folder upload bukti pembayaran
├── database/
│   ├── database.sql         # Struktur tabel + 5 data sample
│   └── seed_user.php        # Reset hash password akun admin default
└── index.php                # Front Controller (router seluruh halaman)
```

## 2. Alur Kerja Aplikasi (Workflow)

1. **Registrasi** — pengguna baru mengisi NIM, nama lengkap, username, dan password di `index.php?page=register`. Data divalidasi (`Validator.php`) lalu disimpan ke tabel `users` dengan password di-hash menggunakan `password_hash()` (bcrypt).
2. **Login** — pengguna login dengan username & password di `index.php?page=login`. `AuthController::login()` memverifikasi password dengan `password_verify()`, lalu `Session::login()` menyimpan data user ke `$_SESSION`.
3. **Session Guard** — setiap controller yang butuh login (`PemesananController`, `LaporanController`) memanggil `Session::requireLogin()` di constructor-nya. Jika belum login, otomatis redirect ke halaman login.
4. **Dashboard** — menampilkan ringkasan statistik (total pemesanan, sudah/belum bayar, pemesanan bulan ini) dan 5 data terbaru.
5. **CRUD Data Pemesanan**:
   - **Create**: form tambah data (`pemesanan/form.php`) — ID diisi manual (gunakan NIM mahasiswa untuk baris pertama), upload bukti pembayaran opsional.
   - **Read**: list data (`pemesanan/list.php`) dengan fitur **pencarian** (`?q=keyword`) berdasarkan ID, nama, email, atau nama museum.
   - **Update**: form ubah data, ID terkunci (tidak bisa diubah), file lama tetap dipakai jika tidak upload file baru.
   - **Delete**: konfirmasi JS `confirm()` sebelum data (dan file bukti pembayaran terkait) dihapus.
6. **Laporan**: filter berdasarkan status pembayaran, bulan, dan tahun kunjungan, lalu data dapat diekspor ke:
   - **PDF** — dibuat oleh `lib/SimplePDF.php` (generator PDF mandiri tanpa composer/library eksternal).
   - **Excel (.xls)** — dibuat oleh `lib/SimpleExcel.php` (format tabel HTML yang dikenali Microsoft Excel).
7. **Logout** — `Session::logout()` menghapus seluruh data session.

## 3. Validasi Data & Upload File

- Semua input wajib (`required`), format email (`email`), format angka (`numeric`), panjang digit NIM (`digits`), dan panjang minimal password (`min`) divalidasi lewat class `Validator`.
- Upload bukti pembayaran divalidasi: hanya **JPG/PNG**, ukuran maksimal **2MB**, dicek menggunakan `finfo` (MIME type asli file, bukan hanya ekstensi).
- Pesan error ditampilkan langsung di bawah masing-masing field form (`field-error`).

## 4. Instalasi & Menjalankan Project

1. Salin folder `UAS_251011700044_DATAPEMESANANTIKET` ke folder web server (misalnya `htdocs` pada XAMPP).
2. Buat database dengan menjalankan `database/database.sql` melalui phpMyAdmin atau CLI MySQL.
3. Sesuaikan kredensial database di `config/Database.php` jika berbeda dari default XAMPP (`root` tanpa password).
4. Akses `http://localhost/UAS_251011700044_DATAPEMESANANTIKET/database/seed_user.php` **satu kali** di browser untuk memperbaiki hash password akun admin default.
5. Login dengan:
   - Username: `ratuanggun`
   - Password: `admin123`
6. Mulai kelola data pemesanan tiket museum melalui menu **Data Pemesanan** dan **Laporan**.

## 5. Akun & Data Default

| Username   | Password | Role  |
|------------|----------|-------|
| ratuanggun | admin123 | admin |

5 data sample pemesanan sudah tersedia di `database.sql`, baris pertama menggunakan ID = NIM mahasiswa (**251011700044**).

## 6. Tema Desain

Tema warna **Navy (#0A1F44) — Gold (#D4AF37) — White**, dengan layout split-panel pada halaman login/registrasi dan layout sidebar + dashboard card pada halaman utama, didesain berbeda dari contoh tampilan pada soal sesuai kreativitas masing-masing mahasiswa.

---
*Dokumentasi ini dibuat sebagai bagian dari pemenuhan poin "Dokumentasi, Validasi Data, dan Upload File" pada ketentuan tugas UAS.*
