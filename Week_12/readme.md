# PPDB Online SMK Nusantara

Aplikasi Penerimaan Peserta Didik Baru (PPDB) berbasis **PHP Native, MySQL, HTML, dan CSS**. Project ini menggabungkan fitur CRUD data pendaftar dengan autentikasi dua peran, yaitu **admin** dan **calon siswa**.

## 1. Fitur aplikasi

### Halaman umum
- Homepage yang menampilkan informasi PPDB dan daftar jurusan aktif.
- Registrasi akun calon siswa.
- Login dan logout.

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/0dd96f79-fcd9-414a-badf-3a8022b0aea7" />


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
| Upload pas foto 3 × 4 dan download berkas | `student/documents.php`, `student/upload.php`, `view_document.php`, `download.php` |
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
├── images/
│   └── .htaccess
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
├── view_document.php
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

`http://localhost/Week_10/`

Jika folder project diganti menjadi `ppdb-smknusantara`, URL menjadi `http://localhost/ppdb-smknusantara/`.

## 6. Cara menggunakan aplikasi

### A. Calon siswa

1. Buka homepage.
2. Klik **Daftar Sekarang**.
3. Isi nama, email, dan kata sandi. Email harus belum pernah digunakan.
4. Setelah registrasi berhasil, akun otomatis login dan diarahkan ke halaman biodata.
5. Lengkapi biodata dan pilih jurusan.
6. Buka menu **Berkas** dan unggah **pas foto 3 × 4** berformat JPG/JPEG atau PNG (maksimal 2 MB). Unggah juga dokumen pendukung yang diperlukan.
7. Pastikan preview pas foto muncul, lalu kembali ke dashboard dan kirim pendaftaran.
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

## 8. Pengujian yang disarankan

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

## 10. Backend upload pas foto 3 × 4

Fitur upload pas foto mengikuti latihan blog **“Membuat Upload Pas Foto Pelengkap Pendaftaran”**. Pada project PPDB ini, pas foto dikelola sebagai salah satu jenis dokumen (`documents.document_type = 'photo'`) agar menyatu dengan alur pendaftaran yang sudah ada.

- Form upload berada di `student/documents.php` pada bagian **Pas Foto 3 × 4**.
- Backend pemrosesan berada di `student/upload.php`.
- Pas foto hanya menerima JPG/JPEG atau PNG; PDF ditolak khusus untuk jenis `photo`.
- Ukuran maksimum setiap file adalah 2 MB.
- Server memeriksa MIME menggunakan `fileinfo`, memeriksa validitas gambar menggunakan `getimagesize()`, dan memeriksa orientasi potret serta rasio 3:4 (dengan toleransi kecil untuk pembulatan crop).
- Nama file fisik dibuat acak; nama asli hanya disimpan sebagai metadata.
- Pas foto disimpan di folder `images/` sesuai struktur latihan blog; folder ini dilindungi `.htaccess` agar file tidak dapat diakses langsung. Dokumen pendukung lainnya tetap disimpan di `storage/uploads/`.
- Preview siswa dan admin disajikan melalui `view_document.php`, yang memeriksa login serta kepemilikan dokumen (admin dapat melihat dokumen semua pendaftar).
- Jika siswa mengunggah foto pengganti, metadata diperbarui dan file lama dihapus setelah transaksi database berhasil.
- Pas foto menjadi persyaratan wajib sebelum tombol **Kirim Pendaftaran** dapat diproses.
- Tidak perlu menambah tabel/kolom baru. Tabel `documents` sudah memiliki nilai `photo` pada ENUM `document_type`.

**Catatan folder `images/`:** nama folder mengikuti latihan blog, tetapi akses HTTP langsung diblokir oleh `images/.htaccess`. Gambar ditampilkan melalui `view_document.php` yang memeriksa login dan kepemilikan file. Dengan begitu, struktur folder latihan tetap ada tanpa membuat pas foto calon siswa menjadi file publik.

### Alur upload

1. Browser mengirim form `POST` dengan `enctype="multipart/form-data"` dan token CSRF.
2. `student/upload.php` memastikan pengguna ber-role `student`, memeriksa jenis dokumen, status upload, ukuran, MIME, dan validitas gambar.
3. Pas foto disimpan dengan nama acak ke `images/`, sedangkan dokumen pendukung disimpan ke `storage/uploads/`.
4. Path/nama file dan metadata disimpan pada tabel `documents` menggunakan PDO prepared statement.
5. `view_document.php` memeriksa hak akses sebelum mengirim gambar ke browser untuk preview.

### Pengujian upload foto

| Pengujian | Hasil yang diharapkan |
|---|---|
| Upload pas foto JPG/JPEG di bawah 2 MB | Berhasil tersimpan dan preview muncul |
| Upload pas foto PNG dengan rasio 3:4 di bawah 2 MB | Berhasil tersimpan dan preview muncul |
| Upload gambar landscape atau rasio selain 3:4 sebagai pas foto | Ditolak oleh backend |
| Upload PDF pada input pas foto | Ditolak oleh backend |
| Upload file lebih dari 2 MB | Ditolak oleh backend |
| Upload file yang bukan gambar valid tetapi berekstensi JPG | Ditolak oleh pemeriksaan MIME/validitas gambar |
| Upload pas foto pengganti | Foto baru tampil; file fisik lama dihapus setelah database berhasil diperbarui |
| Membuka URL preview tanpa login | Akses ditolak / diminta login |
| Siswa mencoba membuka foto milik siswa lain | HTTP 403 (akses ditolak) |
| Mengirim pendaftaran tanpa pas foto | Pengiriman ditolak dan siswa diarahkan ke halaman upload berkas |

**Catatan rasio 3:4:** unggah gambar yang memang sudah dipotong dengan perbandingan lebar:tinggi 3:4. Backend tidak memaksa dimensi piksel tertentu; yang diperiksa adalah proporsi 3:4 agar foto dari kamera atau hasil scan dengan resolusi berbeda tetap dapat digunakan.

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

Pastikan folder `images/` dan `storage/uploads/` dapat ditulis oleh Apache, file berukuran maksimal 2 MB, dan formatnya sesuai jenis dokumen. Pas foto hanya menerima JPG/JPEG atau PNG, sedangkan dokumen lain menerima PDF/JPG/PNG. Periksa juga nilai `upload_max_filesize` dan `post_max_size` di `php.ini` apabila diperlukan. Pastikan ekstensi PHP `fileinfo` aktif.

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

### Backend upload pas foto 3 × 4

- Menegaskan pas foto sebagai jenis dokumen wajib (`photo`) pada proses pengiriman pendaftaran.
- Membatasi upload pas foto hanya ke gambar JPG/JPEG dan PNG; PDF tetap diperbolehkan untuk dokumen pendukung lain.
- Menambahkan pemeriksaan MIME, validitas gambar, batas ukuran 2 MB, status upload, dan izin folder penyimpanan.
- Memperbaiki proses penggantian berkas agar file lama dihapus setelah transaksi database berhasil.
- Menambahkan endpoint `view_document.php` dengan pemeriksaan login dan kepemilikan file untuk preview gambar secara privat.
- Menampilkan preview foto pada halaman siswa dan detail pendaftar admin.
- Memperbarui README dengan alur upload, langkah pengujian, dan penjelasan struktur penyimpanan.
- Tidak mengubah skema database karena tabel `documents` sudah menyediakan jenis dokumen `photo`.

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
