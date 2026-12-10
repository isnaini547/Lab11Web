# Lab11Web
# LAPORAN PRAKTIKUM 11
# AUTENTIKASI DAN MANAJEMEN SESI PHP

## 1. Identitas Praktikum

- Mata Kuliah: Pemrograman Web
- Program Studi: Teknik Informatika
- Praktikum: 11
- Judul: Autentikasi dan Manajemen Sesi PHP
- Project: Lab10 PHP OOP

## 2. Tujuan Praktikum

1. Memahami konsep autentikasi dan manajemen sesi pada PHP.
2. Membuat fitur registrasi dan login pengguna.
3. Menerapkan password hashing untuk keamanan akun.
4. Mengelola session pengguna.
5. Membuat fitur logout.
6. Membatasi akses halaman dashboard.
7. Mengintegrasikan fitur autentikasi dengan project Praktikum 10.

## 3. Alat dan Bahan

- XAMPP
- Visual Studio Code
- Google Chrome
- PHP
- MySQL/MariaDB
- phpMyAdmin

## 4. Langkah-Langkah Praktikum

### 4.1 Menjalankan XAMPP

Langkah pertama adalah membuka aplikasi XAMPP Control Panel. Selanjutnya menjalankan Apache dan MySQL sebagai layanan untuk menjalankan aplikasi PHP dan database.

**Hasil Praktikum:**

![XAMPP Control Panel](ss2/1foto.png)

### 4.2 Membuka Project di Visual Studio Code

Project Praktikum 10 yang sebelumnya telah dibuat digunakan kembali untuk melanjutkan Praktikum 11.

Folder project yang digunakan adalah `lab10_php_oop` yang berada di dalam folder `htdocs`.

**Hasil Praktikum:**

![Project di Visual Studio Code](ss2/2foto.png)
![Project di Visual Studio Code](ss2/21foto.png)


### 4.3 Membuka Database melalui phpMyAdmin

Database yang digunakan adalah `latihan_oop`. Database dibuka melalui phpMyAdmin untuk melakukan perubahan pada tabel pengguna.

Alamat phpMyAdmin:

`http://localhost/phpmyadmin`

**Hasil Praktikum:**

![Database phpMyAdmin](screenshots/03_database_phpmyadmin.png)

### 4.4 Menambahkan Kolom pada Tabel Users

Pada tabel `users` ditambahkan dua kolom baru, yaitu `password_hash` dan `role`.

Perintah SQL yang digunakan:

```sql
ALTER TABLE users
ADD COLUMN password_hash VARCHAR(255) NOT NULL,
ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Kolom `password_hash` digunakan untuk menyimpan password dalam bentuk hash, sedangkan kolom `role` digunakan untuk menyimpan jenis pengguna.

**Hasil Praktikum:**

![Struktur Tabel Users](screenshots/04_struktur_tabel_users.png)

### 4.5 Membuat Class Auth.php

File `Auth.php` dibuat di dalam folder `class`.

File ini digunakan untuk menangani proses registrasi dan login pengguna.

Pada proses registrasi digunakan fungsi `password_hash()`, sedangkan pada proses login digunakan fungsi `password_verify()`.

**Hasil Praktikum:**

![Kode Auth PHP](screenshots/05_auth_php.png)

### 4.6 Membuat Halaman Registrasi

File `register.php` dibuat di dalam folder `module/auth`.

Halaman registrasi digunakan untuk membuat akun baru dengan mengisi nama, email, dan password.

**Hasil Praktikum:**

![Halaman Registrasi](screenshots/06_register.png)

Setelah mengisi seluruh data, pengguna menekan tombol Daftar. Jika registrasi berhasil, sistem menampilkan pesan bahwa akun berhasil dibuat.

**Hasil Registrasi:**

![Registrasi Berhasil](screenshots/07_register_berhasil.png)

### 4.7 Memeriksa Password Hash

Setelah registrasi berhasil, data pengguna diperiksa melalui tabel `users` di phpMyAdmin.

Password tidak disimpan dalam bentuk teks biasa, melainkan dalam bentuk hash.

**Hasil Praktikum:**

![Password Hash](screenshots/08_password_hash.png)

### 4.8 Membuat Halaman Login

File `login.php` dibuat di dalam folder `module/auth`.

Halaman login digunakan oleh pengguna untuk masuk ke aplikasi menggunakan email dan password yang telah didaftarkan.

Jika data benar, sistem akan membuat session dan mengarahkan pengguna ke dashboard. Jika data salah, sistem menampilkan pesan kesalahan.

**Hasil Praktikum:**

![Halaman Login](screenshots/09_login.png)

### 4.9 Membuat Dashboard Pengguna

File dashboard dibuat di dalam folder `module/dashboard`.

Dashboard menampilkan informasi pengguna yang sedang login, yaitu nama, email, dan role. Pada halaman ini juga tersedia tombol Logout.

**Hasil Praktikum:**

![Dashboard Pengguna](screenshots/10_dashboard.png)

### 4.10 Membuat Fitur Logout

File `logout.php` dibuat di dalam folder `module/auth`.

Fitur logout digunakan untuk mengakhiri session pengguna sehingga pengguna keluar dari akun yang sedang digunakan.

Setelah tombol Logout ditekan, pengguna diarahkan kembali ke halaman Login.

**Hasil Praktikum:**

![Hasil Logout](screenshots/11_logout.png)

### 4.11 Pengujian Akses Dashboard Tanpa Login

Pengujian dilakukan dengan mencoba membuka halaman dashboard secara langsung setelah logout.

Jika pengguna belum login, sistem seharusnya mengarahkan pengguna kembali ke halaman Login.

Alamat pengujian:

`http://localhost/lab10_php_oop/dashboard/index`

**Hasil Praktikum:**

![Pengujian Dashboard Tanpa Login](screenshots/12_dashboard_tanpa_login.png)

### 4.12 Pengujian CRUD Artikel

Pengujian dilakukan untuk memastikan fitur Praktikum 10 tetap berjalan setelah penambahan autentikasi.

Pengujian meliputi menampilkan, menambahkan, mengubah, dan menghapus artikel.

**Hasil Praktikum:**

![Pengujian CRUD Artikel](screenshots/13_crud_artikel.png)

## 5. Daftar Route Aplikasi

| Route | Fungsi |
|---|---|
| `/artikel/index` | Menampilkan daftar artikel |
| `/artikel/tambah` | Menambahkan artikel |
| `/artikel/ubah` | Mengubah artikel |
| `/artikel/hapus` | Menghapus artikel |
| `/auth/register` | Registrasi pengguna |
| `/auth/login` | Login pengguna |
| `/auth/logout` | Logout pengguna |
| `/dashboard/index` | Dashboard pengguna |

## 6. Hasil Pengujian

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Registrasi akun baru | Berhasil |
| 2 | Registrasi dengan email yang sama | Ditolak |
| 3 | Login menggunakan akun terdaftar | Berhasil |
| 4 | Login dengan password salah | Ditolak |
| 5 | Password tersimpan dalam bentuk hash | Berhasil |
| 6 | Menampilkan informasi pengguna | Berhasil |
| 7 | Logout pengguna | Berhasil |
| 8 | Akses dashboard tanpa login | Perlu dipastikan route proteksinya |
| 9 | Pengujian CRUD artikel | Berhasil |

## 7. Kendala dan Solusi

### 1. Parse Error pada index.php

Terjadi kesalahan penulisan pada array route sehingga aplikasi tidak dapat dijalankan.

Solusi: Memperbaiki susunan route dan menambahkan tanda koma yang kurang.

### 2. Session Berjalan Dua Kali

Muncul pemberitahuan bahwa session sudah aktif karena `session_start()` dipanggil lebih dari satu kali.

Solusi: Menghapus pemanggilan session yang berulang pada halaman login dan dashboard.

### 3. Logout Menampilkan Halaman 404

Halaman logout tidak ditemukan karena alamat yang digunakan belum sesuai dengan sistem routing.

Solusi: Mengubah alamat logout agar menggunakan route `/auth/logout`.

### 4. Registrasi Menggunakan Email yang Sama

Registrasi gagal ketika menggunakan email yang telah terdaftar.

Solusi: Menggunakan email yang berbeda untuk membuat akun baru.

## 8. Kesimpulan

Berdasarkan praktikum yang telah dilakukan, fitur autentikasi dan manajemen sesi pada aplikasi PHP berhasil dibuat dan diuji.

Fitur yang telah dibuat meliputi registrasi, login, password hashing, dashboard pengguna, dan logout.

Selain itu, fitur CRUD artikel dari Praktikum 10 tetap dapat digunakan setelah penambahan fitur autentikasi.

Melalui praktikum ini, saya memahami cara menerapkan autentikasi dan manajemen sesi menggunakan PHP dan MySQL.

## 9. Cara Menjalankan Aplikasi

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka project melalui Visual Studio Code.
3. Pastikan database `latihan_oop` tersedia.
4. Periksa konfigurasi database pada `config.php`.
5. Buka browser Google Chrome.
6. Akses halaman registrasi:

`http://localhost/lab10_php_oop/auth/register`

7. Daftarkan akun baru.
8. Login menggunakan akun tersebut.
9. Setelah berhasil, dashboard pengguna akan ditampilkan.
