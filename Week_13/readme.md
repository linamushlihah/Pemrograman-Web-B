# Aplikasi Manajemen Multi User

Aplikasi pembelajaran **Login Multi User Level** menggunakan PHP Native, MySQL/MariaDB, MySQLi, HTML, dan CSS. Satu form login digunakan oleh tiga level pengguna: Admin, Pegawai, dan Pengurus. Setelah autentikasi berhasil, pengguna diarahkan ke dashboard sesuai role.

## Fitur

- Satu halaman login untuk semua role.
- Validasi username dan password terhadap database MySQL.
- Password disimpan menggunakan hash `password_hash()` dan diverifikasi dengan `password_verify()`.
- Pengalihan ke dashboard Admin, Pegawai, atau Pengurus setelah login.
- Proteksi dashboard berdasarkan role (pengguna tidak dapat membuka dashboard role lain).
- Session login, regenerasi session ID setelah login, dan logout.
- Query login menggunakan prepared statement.
- Token CSRF pada form login dan logout.
- Dashboard Admin menampilkan ringkasan dan daftar akun terdaftar.

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/cfe5d2ef-e6d3-4ff4-9ded-b3c26e32d680" />

## Struktur folder

```text
manajemen-multi-user/
├── assets/                 # Disediakan untuk aset tambahan
├── auth.php                # Pemeriksaan status login dan role
├── cek_login.php           # Proses validasi login
├── database.sql            # Database, tabel, dan akun demo
├── halaman_admin.php       # Dashboard khusus Admin
├── halaman_pegawai.php     # Dashboard khusus Pegawai
├── halaman_pengurus.php    # Dashboard khusus Pengurus
├── helpers.php             # Fungsi bantuan, escaping, dan CSRF
├── index.php               # Form login
├── koneksi.php             # Koneksi MySQLi
├── logout.php              # Proses logout
├── README.md               # Panduan instalasi dan pengujian
└── style.css               # Tampilan aplikasi
```

## Persyaratan

- XAMPP (Apache dan MySQL aktif).
- PHP 7.4 atau lebih baru; disarankan PHP 8.x.
- Browser modern.

## Cara instalasi di XAMPP

1. Ekstrak folder `manajemen-multi-user`.
2. Salin folder tersebut ke direktori `C:\xampp\htdocs\`.
3. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih menu **Import**.
6. Pilih file `database.sql` dari folder project, lalu klik **Import** atau **Go**.
7. Pastikan database `db_manajemen_user` dan tabel `users` sudah terbentuk.
8. Buka `http://localhost/manajemen-multi-user/` di browser.

> Konfigurasi database bawaan mengikuti instalasi XAMPP standar: host `localhost`, username `root`, password kosong, dan database `db_manajemen_user`. Sesuaikan bagian konfigurasi pada `koneksi.php` bila pengaturan MySQL di komputer berbeda.

## Akun demo

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `Admin123!` |
| Pegawai | `pegawai` | `Pegawai123!` |
| Pengurus | `pengurus` | `Pengurus123!` |

Password di database tidak disimpan sebagai teks biasa, melainkan hash bcrypt.

## Skenario pengujian

1. Login menggunakan akun `admin`. Sistem harus membuka `halaman_admin.php` dan menampilkan ringkasan serta daftar pengguna.
2. Logout, lalu login menggunakan akun `pegawai`. Sistem harus membuka `halaman_pegawai.php`.
3. Logout, lalu login menggunakan akun `pengurus`. Sistem harus membuka `halaman_pengurus.php`.
4. Saat login sebagai Pegawai, coba akses `http://localhost/manajemen-multi-user/halaman_admin.php`. Sistem harus menolak akses dan mengarahkan kembali ke dashboard Pegawai.
5. Ulangi pengujian akses lintas-role untuk akun Pengurus.
6. Coba login dengan password salah. Sistem harus menampilkan pesan kesalahan dan tidak membuka dashboard.
7. Klik tombol Keluar. Session harus dihapus dan pengguna kembali ke halaman login.

## Alur aplikasi

```text
index.php (form login)
       |
       v
cek_login.php
       |
       +-- validasi akun ke tabel users
       +-- password_verify()
       +-- simpan identitas dan role ke session
       |
       +---- role admin ----> halaman_admin.php
       +---- role pegawai --> halaman_pegawai.php
       +---- role pengurus -> halaman_pengurus.php
                                  |
                                  v
                              logout.php
```

## Keterangan file penting

- `index.php`: menampilkan satu form login untuk seluruh pengguna.
- `cek_login.php`: memeriksa kredensial menggunakan prepared statement dan memverifikasi password hash.
- `auth.php`: melindungi halaman berdasarkan status login dan role.
- `halaman_admin.php`, `halaman_pegawai.php`, `halaman_pengurus.php`: dashboard terpisah untuk setiap level.
- `koneksi.php`: konfigurasi dan koneksi database.
- `logout.php`: menghapus session setelah permintaan logout yang valid.

## Catatan ruang lingkup

Implementasi ini mengikuti uraian pada artikel **PHP - Manajemen User**: satu form login, tiga role (Admin, Pegawai, Pengurus), dan dashboard masing-masing. Artikel mencantumkan file inti `index.php`, `style.css`, `cek_login.php`, `halaman_admin.php`, `halaman_pegawai.php`, `halaman_pengurus.php`, `koneksi.php`, dan `logout.php`. File `auth.php` serta `helpers.php` ditambahkan untuk merapikan pemeriksaan akses dan fungsi keamanan.

Aplikasi ini belum menambahkan fitur CRUD akun (tambah, ubah, hapus pengguna), karena uraian artikel yang terbaca berfokus pada autentikasi multi-level dan pengalihan dashboard. Apabila lembar Hands on Lab memberikan instruksi CRUD tambahan, fitur tersebut perlu disesuaikan dengan lembar tugas tersebut.

## Troubleshooting

- **Database tidak ditemukan**: pastikan file `database.sql` sudah di-import dan nama database pada `koneksi.php` sama dengan `db_manajemen_user`.
- **Access denied**: periksa username/password MySQL pada `koneksi.php`.
- **Apache tidak berjalan**: periksa apakah port 80/443 sedang digunakan aplikasi lain.
- **Login selalu gagal**: pastikan data pada tabel `users` sudah masuk dari `database.sql`; gunakan persis username dan password demo di atas.
- **Halaman tidak ditemukan**: pastikan folder project berada langsung di `htdocs` dengan nama `manajemen-multi-user`.
