# PPDB Online SMK Nusantara

Aplikasi Penerimaan Peserta Didik Baru (PPDB) berbasis **PHP Native, MySQL, HTML, dan CSS**. Project ini menggabungkan fitur CRUD data pendaftar dengan autentikasi dua peran, yaitu **admin** dan **calon siswa**.

## 1. Fitur aplikasi

### Halaman umum
- Homepage yang menampilkan informasi PPDB dan daftar jurusan aktif.
- Registrasi akun calon siswa.
- Login dan logout.

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/b04b4ee2-2b75-4438-b5cf-619a36659b63" />

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/12d4e4d7-6135-4cea-bedd-29ae2e46066c" />


### Autentikasi dan keamanan akun
- Registrasi akun calon siswa dengan email unik.
- Login menggunakan email dan kata sandi.
- Password disimpan sebagai hash menggunakan `password_hash()` dan diperiksa dengan `password_verify()`; password asli tidak disimpan di database.
- Role-based access control: halaman admin hanya bisa diakses admin, sedangkan halaman siswa hanya bisa diakses siswa.
- Pembuatan akun admin dilakukan melalui script CLI, bukan melalui form registrasi publik.
- Ganti kata sandi untuk pengguna yang sedang login.
- Session ID diperbarui setelah login dan registrasi untuk mengurangi risiko session fixation.
- Cookie sesi menggunakan `HttpOnly`, `SameSite=Lax`, dan `Secure` saat aplikasi berjalan melalui HTTPS.
- Sesi berakhir setelah 30 menit tanpa aktivitas.
- Form penting menggunakan token CSRF.
- Query database menggunakan PDO prepared statements.

> Catatan: fitur lupa kata sandi melalui email, verifikasi email, dan pembatasan login berbasis IP belum disediakan karena project ini ditujukan untuk latihan lokal dan belum memakai layanan email.

### Fitur calon siswa
- Dashboard status pendaftaran.
- Melihat dan memperbarui biodata.
- Memilih jurusan yang masih aktif.
- Mengunggah dan mengganti berkas persyaratan.
- Mengirim pendaftaran setelah persyaratan terpenuhi.
- Mengunduh berkas milik akun sendiri.
- Mengganti kata sandi akun.

### Fitur admin
- Dashboard ringkasan pendaftar.
- Melihat, mencari, dan memfilter data pendaftar.
- Melihat detail biodata dan dokumen calon siswa.
- Mengubah status pendaftaran menjadi menunggu verifikasi, terverifikasi, atau perlu diperbaiki.
- Mengelola data jurusan (tambah, ubah, aktif/nonaktif).
- Melihat laporan dan mengekspor data ke CSV.
- Menghapus data pendaftar.
- Mengganti kata sandi akun admin.

## 2. Kesesuaian dengan studi kasus

Aplikasi ini disusun mengikuti cakupan halaman latihan **“Pemrograman Web - Studi Kasus SMK Nusantara”**.

| Kebutuhan | Implementasi |
|---|---|
| Homepage PPDB Online | `index.php` |
| Registrasi, login, logout | `register.php`, `login.php`, `logout.php` |
| Proteksi halaman berdasarkan role | `includes/bootstrap.php`, seluruh folder `admin/` dan `student/` |
| Ganti kata sandi | `change_password.php` |
| Formulir biodata siswa | `student/profile.php` |
| Pemilihan dan pengelolaan jurusan | `student/profile.php`, `admin/majors.php` |
| Upload dan download berkas | `student/documents.php`, `student/upload.php`, `download.php` |
| Dashboard dan status siswa | `student/dashboard.php` |
| Dashboard dan data pendaftar admin | `admin/dashboard.php`, `admin/applicants.php`, `admin/applicant.php` |
| Verifikasi pendaftaran | `admin/applicant.php` |
| Laporan pendaftar | `admin/reports.php` |

Halaman blog menjelaskan fitur secara ringkas. Rincian teknis yang tidak dijelaskan secara eksplisit pada halaman tersebut merupakan keputusan implementasi project latihan ini.

## 3. Teknologi dan kebutuhan sistem

- Windows dengan XAMPP (disarankan) atau server lokal sejenis.
- Apache.
- PHP 8.1 atau lebih baru.
- MySQL atau MariaDB.
- Ekstensi PHP: `pdo_mysql` dan `fileinfo`.
- Browser modern.

Ekstensi `mbstring` disarankan untuk perhitungan panjang nama berbasis karakter Unicode. Kode registrasi memiliki fallback bila ekstensi tersebut tidak tersedia.

## 4. Struktur folder

```text
Week_10/
├── admin/
│   ├── applicant.php
│   ├── applicants.php
│   ├── dashboard.php
│   ├── delete_applicant.php
│   ├── majors.php
│   └── reports.php
├── assets/
│   └── style.css
├── config/
│   ├── .htaccess
│   ├── app.php
│   └── database.php
├── includes/
│   ├── bootstrap.php
│   ├── footer.php
│   └── header.php
├── storage/
│   └── uploads/
│       └── .htaccess
├── student/
│   ├── dashboard.php
│   ├── documents.php
│   ├── profile.php
│   ├── submit.php
│   └── upload.php
├── .htaccess
├── change_password.php
├── database.sql
├── download.php
├── index.php
├── login.php
├── logout.php
├── PANDUAN_TUGAS.md
├── README.md
├── register.php
└── seed_admin.php
```

## 5. Instalasi dan konfigurasi XAMPP

### Langkah 1 — Ekstrak project

1. Ekstrak ZIP project.
2. Salin folder `Week_10` ke direktori `C:\xampp\htdocs\`.
3. Pastikan struktur akhirnya seperti berikut:

   ```text
   C:\xampp\htdocs\Week_10\index.php
   C:\xampp\htdocs\Week_10\database.sql
   ```

Nama folder boleh diganti, tetapi URL aplikasi harus mengikuti nama folder tersebut karena `BASE_URL` ditentukan otomatis dari nama folder project.

### Langkah 2 — Jalankan server lokal

1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada Apache.
3. Klik **Start** pada MySQL.
4. Pastikan keduanya berjalan tanpa error.

### Langkah 3 — Buat database

1. Buka `http://localhost/phpmyadmin`.
2. Pilih menu **Import**.
3. Pilih file `database.sql` dari folder project.
4. Klik **Import** atau **Go**.
5. Script akan membuat database `ppdb_smknusantara`, tabel, dan data jurusan awal.

Tabel yang dibuat:

- `users`: akun, password hash, dan role pengguna.
- `majors`: daftar jurusan.
- `applicants`: biodata, pilihan jurusan, dan status pendaftaran.
- `documents`: metadata berkas yang diunggah.

Tidak perlu membuat tabel tambahan untuk autentikasi; struktur tabel `users` yang sudah ada digunakan untuk login dan otorisasi role.

### Langkah 4 — Periksa koneksi database

Buka `config/database.php`. Konfigurasi default untuk instalasi XAMPP umum:

```php
$host = '127.0.0.1';
$dbname = 'ppdb_smknusantara';
$username = 'root';
$password = '';
$charset = 'utf8mb4';
```

Sesuaikan `$username`, `$password`, host, atau port jika konfigurasi MySQL di komputermu berbeda. Jangan mengubah `$dbname` kecuali nama database yang dibuat juga diubah.

### Langkah 5 — Buat akun admin

Akun admin dibuat dari terminal/Command Prompt, bukan dari halaman registrasi publik.

Buka Command Prompt, lalu jalankan:

```bat
cd C:\xampp\htdocs\Week_10
C:\xampp\php\php.exe seed_admin.php
```

Bila perintah `php` sudah dikenali di PATH, dapat menggunakan:

```bat
php seed_admin.php
```

Akun awal yang dibuat:

| Kolom | Nilai |
|---|---|
| Email | `admin@smknusantara.sch.id` |
| Password awal | `Admin123!` |
| Role | `admin` |

Script tidak membuat akun duplikat jika email admin tersebut sudah terdaftar. **Segera login dan ganti password awal melalui menu “Ganti Kata Sandi”.** Jika script menyatakan akun sudah tersedia, gunakan password akun yang sudah tersimpan.

### Langkah 6 — Buka aplikasi

Buka alamat berikut di browser:

`http://localhost/ppdb-smknusantara/`.

## 6. Cara menggunakan aplikasi

### A. Calon siswa

1. Buka homepage.
2. Klik **Daftar Sekarang**.
3. Isi nama, email, dan kata sandi. Email harus belum pernah digunakan.
4. Setelah registrasi berhasil, akun otomatis login dan diarahkan ke halaman biodata.
5. Lengkapi biodata dan pilih jurusan.
6. Buka menu **Berkas** dan unggah dokumen persyaratan.
7. Kembali ke dashboard, lalu kirim pendaftaran.
8. Pantau status pendaftaran melalui dashboard.
9. Gunakan menu **Ganti Kata Sandi** untuk memperbarui password akun.
10. Klik **Keluar** untuk logout.

### B. Admin

1. Login dengan akun admin yang dibuat melalui `seed_admin.php`.
2. Buka **Dashboard Admin**.
3. Buka **Data Pendaftar** untuk melihat data calon siswa.
4. Pilih pendaftar untuk melihat biodata dan dokumen.
5. Perbarui status dan catatan verifikasi.
6. Buka **Jurusan** untuk menambah, mengubah, atau mengaktifkan/nonaktifkan jurusan.
7. Buka **Laporan** untuk melihat ringkasan dan mengunduh CSV.
8. Gunakan menu **Ganti Kata Sandi** untuk mengubah password admin.
9. Klik **Keluar** setelah selesai.

## 7. Sistem autentikasi dan otorisasi

### Alur registrasi

1. Pengunjung mengisi nama, email, password, dan konfirmasi password.
2. Sistem memvalidasi nama, format email, panjang password, dan kesesuaian konfirmasi.
3. Sistem memeriksa apakah email sudah digunakan.
4. Password diubah menjadi hash dengan `password_hash()`.
5. Sistem menyimpan akun baru dengan role tetap `student`.
6. Sistem membuat satu baris data awal pada tabel `applicants`.
7. Akun langsung login dan diarahkan ke form biodata.

### Alur login

1. Pengguna memasukkan email dan password.
2. Sistem mencari akun berdasarkan email dengan prepared statement.
3. Sistem memeriksa password menggunakan `password_verify()`.
4. Jika benar, session ID diperbarui dan data pengguna disimpan di session.
5. Admin diarahkan ke `admin/dashboard.php`; calon siswa diarahkan ke `student/dashboard.php`.
6. Jika salah, sistem menampilkan pesan umum “Email atau kata sandi salah.”

### Role dan hak akses

| Role | Hak akses |
|---|---|
| Pengunjung | Homepage, registrasi, dan login |
| `student` | Dashboard siswa, biodata sendiri, berkas sendiri, pengiriman pendaftaran, dan ganti password |
| `admin` | Dashboard admin, data semua pendaftar, verifikasi, jurusan, laporan, dan ganti password |

Proteksi dilakukan di sisi server menggunakan `require_login()` dan `require_role()` dari `includes/bootstrap.php`. Menyembunyikan menu di navigasi saja tidak cukup; setiap halaman privat tetap memeriksa role sebelum menampilkan atau memproses data.

### Logout dan pengelolaan sesi

- Logout hanya diproses melalui form POST dengan token CSRF.
- Session ID diregenerasi setelah login dan registrasi.
- Cookie sesi memakai `HttpOnly` dan `SameSite=Lax`; atribut `Secure` aktif ketika HTTPS terdeteksi.
- Sesi login berakhir setelah 30 menit tidak aktif.
- Token CSRF diganti setelah autentikasi berhasil.

## 8. Pengujian web

| No. | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Registrasi dengan email baru | Akun role `student` dibuat dan data awal `applicants` terbentuk |
| 2 | Registrasi dengan email yang sama | Registrasi ditolak |
| 3 | Password registrasi kurang dari 8 karakter | Validasi menolak data |
| 4 | Konfirmasi password berbeda | Validasi menolak data |
| 5 | Login dengan data benar | Pengguna diarahkan ke dashboard sesuai role |
| 6 | Login dengan password salah | Pesan kesalahan ditampilkan |
| 7 | Buka halaman siswa tanpa login | Pengguna diarahkan ke halaman login |
| 8 | Siswa membuka URL admin secara langsung | Server menolak dengan HTTP 403 |
| 9 | Admin membuka URL khusus siswa | Server menolak dengan HTTP 403 |
| 10 | Ganti password dengan password saat ini yang salah | Perubahan ditolak |
| 11 | Ganti password dengan data benar | Password hash diperbarui dan akun tetap login |
| 12 | Logout | Session dihapus dan pengguna kembali menjadi pengunjung |
| 13 | Diam lebih dari 30 menit lalu membuka halaman | Pengguna diminta login kembali |

## 9. Cakupan CRUD

| Operasi | Contoh |
|---|---|
| Create | Registrasi akun dan data awal calon siswa, upload berkas, tambah jurusan |
| Read | Homepage, dashboard, daftar/detail pendaftar, jurusan, laporan |
| Update | Biodata, berkas, status verifikasi, data jurusan, password akun |
| Delete | Admin menghapus data pendaftar; data terkait terhapus melalui foreign key cascade |

## 10. Validasi berkas

- Format yang diterima: PDF, JPG/JPEG, dan PNG.
- Ukuran maksimum: 2 MB per file.
- MIME file diperiksa menggunakan `fileinfo`.
- Nama file penyimpanan dibuat acak agar tidak menggunakan nama asli sebagai nama file fisik.
- Berkas disimpan di `storage/uploads/` dan tidak ditampilkan sebagai file publik.
- Download dilakukan melalui `download.php`, yang memeriksa login dan kepemilikan file. Admin dapat mengunduh berkas seluruh pendaftar.

## 11. Troubleshooting

**Apache atau MySQL tidak mau berjalan**

Periksa apakah port 80/443 (Apache) atau 3306 (MySQL) sedang digunakan aplikasi lain. Tutup service yang bentrok atau sesuaikan port XAMPP.

**Koneksi database gagal**

Pastikan MySQL aktif, database `ppdb_smknusantara` sudah di-import, dan konfigurasi di `config/database.php` sesuai dengan username/password MySQL.

**Halaman tidak ditemukan (404)**

Pastikan folder project berada di `C:\xampp\htdocs\` dan URL browser menggunakan nama folder yang benar.

**Tidak bisa membuat akun admin**

Pastikan perintah `seed_admin.php` dijalankan dari terminal, bukan browser. Script hanya membuat akun jika email admin belum ada.

**Upload berkas gagal**

Pastikan folder `storage/uploads/` dapat ditulis oleh Apache, file berukuran maksimal 2 MB, dan formatnya PDF/JPG/PNG. Periksa juga nilai `upload_max_filesize` dan `post_max_size` di `php.ini` apabila diperlukan.

## 12. Catatan keamanan dan batasan project

Project ini merupakan aplikasi pembelajaran untuk dijalankan secara lokal. Sebelum dipasang secara publik:

- Aktifkan HTTPS dan pastikan konfigurasi cookie sesi sesuai lingkungan server.
- Ganti password admin awal dengan password yang kuat.
- Tambahkan pembatasan percobaan login, verifikasi email, dan mekanisme reset password melalui email bila dibutuhkan.
- Atur backup database dan kebijakan retensi dokumen.
- Pastikan hak akses filesystem pada folder upload tidak memberi izin tulis/eksekusi yang berlebihan.
- Jangan menyimpan kredensial database di repository publik.

---

## 13. Riwayat pembaruan

### Update autentikasi dan dokumentasi

- Memperkuat konfigurasi session cookie (`HttpOnly`, `SameSite`, `Secure` pada HTTPS, dan strict mode).
- Menambahkan batas waktu sesi 30 menit tanpa aktivitas.
- Memperbarui session ID dan token CSRF setelah autentikasi.
- Menambahkan validasi input login dan registrasi di sisi server.
- Memastikan akun dari form registrasi selalu mendapat role `student`.
- Menambahkan halaman `change_password.php` untuk mengganti kata sandi akun admin maupun siswa.
- Menambahkan navigasi **Ganti Kata Sandi** untuk pengguna yang sudah login.
- Menyempurnakan proses logout dan penghapusan cookie sesi.
- Menambahkan proteksi akses langsung ke folder konfigurasi.
- Melengkapi panduan instalasi, alur autentikasi, skenario pengujian, troubleshooting, dan batasan keamanan.

### Fitur project sebelumnya

- CRUD data pendaftar dan biodata.
- Manajemen jurusan.
- Upload/download dokumen.
- Verifikasi pendaftaran dan laporan CSV.
