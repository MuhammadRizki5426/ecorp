# E-Corp — Employee Management Pentest Lab

Aplikasi **PHP native + MySQL** yang sengaja dibuat vulnerable untuk latihan penetration testing dan security training internal. E-Corp menyediakan autentikasi, dashboard berbasis role, pengelolaan data employee, profile avatar, upload file, dan file viewer.

> ⚠️ **PERINGATAN:** Aplikasi ini hanya untuk `localhost` atau lab tertutup. Jangan deploy ke internet publik, shared hosting, atau production. Gunakan data dummy selama latihan.

## Fitur

- **Autentikasi:** Register, login, dan logout
- **Dua role:** `admin` dan `user`
- **Dashboard:** Ringkasan employee untuk user dan dashboard operasional untuk admin
- **CRUD Employee:** Tambah, edit, dan hapus data employee
- **Profil:** Melihat username, email, role, memperbarui email/avatar, dan mengganti password
- **Dokumen Pribadi:** Mengunggah dan membuka dokumen milik user
- **Slip Gaji:** Melihat dan mengunduh ringkasan slip gaji
- **Pengumuman:** Melihat pengumuman perusahaan
- **Kelola Pengumuman:** Admin dapat menambah, melihat, mengedit, dan menghapus pengumuman
- **Pengajuan Data:** Mengajukan perubahan data employee untuk ditinjau admin
- **Upload File:** Mengunggah file ke folder `uploads/`
- **File Viewer:** Menampilkan daftar file dan membuka file yang tersimpan di server
- **Routing bersih:** Endpoint aplikasi dapat diakses melalui URL yang lebih mudah dibaca

## Tech Stack

- PHP Native 7.4+ / 8.x
- MySQL atau MariaDB dengan extension `mysqli`
- Apache / XAMPP
- Bootstrap 5 melalui CDN
- HTML + CSS custom
- PHP Session

## Instalasi & Menjalankan Aplikasi

### 1. Requirement

- PHP 7.4 atau lebih baru
- Apache dan MySQL/MariaDB
- XAMPP, Laragon, atau web server lokal lain
- Extension PHP `mysqli` aktif

### 2. Letakkan project

Untuk XAMPP di macOS:

```text
/Applications/XAMPP/xamppfiles/htdocs/ecorp/
```

Untuk XAMPP Windows, gunakan folder `htdocs/ecorp/`.

### 3. Jalankan service

Nyalakan **Apache** dan **MySQL** melalui XAMPP Control Panel.

### 4. Setup database

Buka phpMyAdmin, buat/import database menggunakan file berikut:

```text
sql/dump.sql
```

Script tersebut membuat database `ecorp_db`, tabel `users`, `employees`, `announcements`, dan `change_requests`, serta data awal untuk lab.

Data awal berisi tiga akun (`admin`, `budi`, dan `siti`), dua employee (Budi dan Siti), serta satu pengumuman perusahaan.

### 5. Konfigurasi koneksi

Konfigurasi default tersedia di `config/db.php`:

```php
$conn = mysqli_connect("localhost", "root", "", "ecorp_db");
```

Sesuaikan host, username, password, atau nama database jika konfigurasi lokal Anda berbeda.

### 6. Akses aplikasi

Buka:

```text
http://localhost/ecorp/
```

Pastikan folder `uploads/` dapat ditulis oleh Apache saat menguji fitur upload.

## Default Credentials

| Username | Password | Role |
| --- | --- | --- |
| `admin` | `admin123` | `admin` |
| `budi` | `budi123` | `user` |
| `siti` | `siti123` | `user` |

## Endpoint Utama

| Endpoint | Keterangan |
| --- | --- |
| `/login` | Login pengguna |
| `/register` | Membuat akun baru |
| `/logout` | Mengakhiri session |
| `/dashboard` | Dashboard user |
| `/profile` | Profile dan avatar |
| `/documents` | Dokumen pribadi user |
| `/payslip` | Slip gaji user |
| `/announcements` | Pengumuman perusahaan |
| `/admin-announcements` | CRUD pengumuman oleh admin |
| `/change-request` | Pengajuan perubahan data employee |
| `/upload` | Upload dan daftar file |
| `/file-viewer?file=...` | File viewer |
| `/admin-dashboard` | Dashboard admin |
| `/employees/` | Tambah dan daftar employee |
| `/employees/edit.php?id=...` | Edit employee |
| `/employees/delete.php?id=...` | Hapus employee |

## Area Latihan Pentest

Gunakan aplikasi ini untuk mengeksplorasi:

- SQL Injection pada input login, register, profile, dan employee
- Plaintext password dan default credentials
- Broken access control dan privilege escalation
- IDOR pada parameter employee dan slip gaji
- CSRF pada form dan endpoint perubahan data
- Unrestricted file upload
- Path traversal dan akses file pada file viewer
- Session fixation dan konfigurasi cookie
- Information disclosure melalui pesan error database

Dokumentasikan request, response, dampak, dan langkah reproduksi setiap temuan. Lakukan pengujian hanya terhadap instance lokal yang Anda miliki izin untuk uji.

## Screenshots

| Halaman | Preview |
| --- | --- |
| Halaman Utama | ![Halaman Utama](screenshots/home.png) |
| Login | ![Login](screenshots/login.png) |
| Register | ![Register](screenshots/register.png) |
| Dashboard User | ![Dashboard User](screenshots/dashboard-user.png) |
| Profile User | ![Profile User](screenshots/profile-user.png) |
| Dokumen User | ![Dokumen User](screenshots/documents.png) |
| Slip Gaji User | ![Slip Gaji User](screenshots/payslip.png) |
| Pengumuman User | ![Pengumuman User](screenshots/announcements.png) |
| Pengajuan Perubahan User | ![Pengajuan Perubahan User](screenshots/change-request.png) |
| Dashboard Admin | ![Dashboard Admin](screenshots/dashboard-admin.png) |
| Profile Admin | ![Profile Admin](screenshots/profile-admin.png) |
| Employee Management | ![Employee Management](screenshots/employees.png) |
| Upload File Admin | ![Upload File Admin](screenshots/upload.png) |
| Kelola Pengumuman Admin | ![Kelola Pengumuman Admin](screenshots/admin-announcements.png) |
| File Viewer | ![File Viewer](screenshots/file-viewer.png) |

Screenshot yang ada disimpan di folder `screenshots/` dengan nama file sesuai tabel. Jangan gunakan screenshot yang menampilkan password, cookie session, atau data pribadi.

## Struktur Folder

```text
ecorp/
├── admin/                  # Dashboard dan CRUD pengumuman admin
├── assets/                 # Logo dan asset tampilan
├── config/                 # Konfigurasi koneksi database
├── employees/              # CRUD employee
├── includes/               # Header dan footer bersama
├── logs/                   # Direktori log lokal
├── pages/                  # Login, register, profile, dokumen, slip gaji, dan viewer
├── sql/                    # Dump/schema database
├── screenshots/            # Screenshot tampilan aplikasi
├── uploads/                # File upload dan avatar
├── .htaccess               # Routing URL aplikasi
├── index.php               # Halaman utama
└── README.md
```

## Catatan Keamanan

Aplikasi ini **sengaja tidak aman** dan bukan contoh implementasi production. Jangan memasukkan password pribadi, API key, data pelanggan, atau file sensitif. Untuk membagikan project, gunakan repository private atau pastikan repository publik tidak berisi data rahasia.

## Disclaimer

Penulis tidak bertanggung jawab atas penyalahgunaan aplikasi ini. Project ini ditujukan untuk pembelajaran keamanan pada environment yang sah, terisolasi, dan terkontrol.
