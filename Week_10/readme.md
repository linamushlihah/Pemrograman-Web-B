# PPDB Online SMK Nusantara

Aplikasi latihan Pemrograman Web berbasis **PHP native + MySQL** dengan fitur CRUD untuk proses Penerimaan Peserta Didik Baru (PPDB).

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/d6fb53d7-2907-4684-a190-9d0a30c17ec1" />

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/49b16e71-ef5a-4210-9bc0-f888fed82590" />

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/b3b62b64-b733-483d-8298-53958e465ac6" />


## 1. Kesesuaian dengan studi kasus blog

Aplikasi ini dibuat mengikuti cakupan yang terlihat pada halaman **“Pemrograman Web - Studi Kasus SMK Nusantara”**:

| Kebutuhan studi kasus | Implementasi |
|---|---|
| Homepage PPDB Online | `index.php` |
| Registrasi dan login calon siswa | `register.php`, `login.php`, `logout.php` |
| Formulir biodata siswa | `student/profile.php` |
| Pemilihan jurusan | Pilihan jurusan pada biodata; pengelolaan jurusan oleh admin |
| Upload berkas persyaratan | `student/documents.php`, `student/upload.php`, `download.php` |
| Dashboard dan hasil seleksi siswa | `student/dashboard.php` |
| Dashboard admin dan data pendaftar | `admin/dashboard.php`, `admin/applicants.php`, `admin/applicant.php` |
| Verifikasi pendaftaran | Admin mengubah status menjadi terverifikasi atau perlu diperbaiki |
| Laporan | `admin/reports.php`, ekspor CSV |
| Tema biru dan putih, responsif | `assets/style.css` |

Catatan: halaman blog menampilkan daftar fitur secara ringkas. Dokumen PRD yang ditautkan blog tidak dapat dibaca melalui tampilan web yang tersedia, sehingga jenis dokumen dan rincian validasi di aplikasi ini dibuat sebagai implementasi latihan yang wajar, bukan klaim bahwa semua detailnya sama persis dengan PRD.

## 2. Teknologi

- PHP 8.1 atau lebih baru
- MySQL / MariaDB
- HTML dan CSS
- PDO untuk koneksi dan query database
- XAMPP untuk server lokal

Ekstensi PHP yang diperlukan: `pdo_mysql` dan `fileinfo`.

## 3. Struktur folder

```text
ppdb-smknusantara/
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
│   ├── app.php
│   └── database.php
├── includes/
│   ├── bootstrap.php
│   ├── footer.php
│   └── header.php
├── storage/uploads/
├── student/
│   ├── dashboard.php
│   ├── documents.php
│   ├── profile.php
│   ├── submit.php
│   └── upload.php
├── database.sql
├── download.php
├── index.php
├── login.php
├── logout.php
├── register.php
└── seed_admin.php
```

## 4. Cara menjalankan di XAMPP

1. Ekstrak folder project ke `C:\xampp\htdocs\ppdb-smknusantara`.
2. Buka XAMPP Control Panel, lalu aktifkan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, masukkan file `database.sql`, lalu klik **Import / Go**. Script akan membuat database `ppdb_smknusantara`, tabel, dan data awal jurusan.
5. Periksa `config/database.php`. Konfigurasi default XAMPP adalah host `127.0.0.1`, username `root`, password kosong. Sesuaikan bila MySQL milikmu memakai password atau port berbeda.
6. Buat akun admin melalui XAMPP Shell / Command Prompt:

   ```bat
   cd C:\xampp\htdocs\ppdb-smknusantara
   php seed_admin.php
   ```

7. Buka aplikasi di `http://localhost/ppdb-smknusantara/`.

### Akun admin awal

- Email: `admin@smknusantara.sch.id`
- Password: `Admin123!`

Akun dibuat hanya saat `seed_admin.php` dijalankan dan email tersebut belum ada. Ganti password setelah penggunaan pertama. Untuk keamanan, jangan biarkan kredensial contoh ini digunakan pada server publik.

## 5. Alur pengujian

### Sebagai calon siswa

1. Buka halaman utama dan klik **Daftar Sekarang**.
2. Buat akun menggunakan nama, email, dan kata sandi.
3. Login, kemudian lengkapi biodata dan pilih jurusan.
4. Buka menu **Berkas**, lalu unggah minimal satu dokumen. Format yang diterima PDF, JPG/JPEG, dan PNG; maksimal 2 MB per file.
5. Kembali ke dashboard dan klik **Kirim Pendaftaran**.
6. Logout.

### Sebagai admin

1. Login dengan akun admin awal.
2. Buka **Data Pendaftar**.
3. Pilih salah satu pendaftar, periksa biodata, dan unduh berkas bila diperlukan.
4. Ubah status menjadi **Terverifikasi** atau **Perlu diperbaiki**, lalu isi catatan bila diperlukan.
5. Buka **Laporan** untuk melihat rekap dan mengunduh CSV.
6. Buka **Jurusan** untuk menambah, mengubah, atau menonaktifkan pilihan jurusan.

### Cakupan CRUD

- **Create:** registrasi akun/calon siswa, upload berkas, tambah jurusan.
- **Read:** homepage, dashboard, detail dan daftar pendaftar, daftar jurusan, laporan.
- **Update:** edit biodata, ganti berkas, ubah status verifikasi, edit/aktif-nonaktifkan jurusan.
- **Delete:** admin dapat menghapus akun pendaftar beserta biodata dan berkasnya melalui halaman detail pendaftar.

## 6. Struktur database

- `users`: akun login dan role (`student` / `admin`).
- `majors`: daftar program keahlian.
- `applicants`: biodata calon siswa, jurusan, dan status pendaftaran.
- `documents`: metadata file persyaratan yang diunggah.

Relasi utama: satu akun siswa memiliki satu data pendaftar; satu jurusan dapat dipilih banyak pendaftar; satu pendaftar dapat memiliki beberapa jenis dokumen.

## 7. Catatan implementasi

- Query menggunakan PDO prepared statements.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Halaman admin dan siswa dilindungi pemeriksaan role.
- Form POST menggunakan token CSRF.
- File upload divalidasi berdasarkan MIME, tipe file, dan ukuran; file tidak dapat diakses langsung melalui URL dan harus diunduh melalui `download.php`.
- Ini adalah project latihan lokal. Sebelum dipasang di server publik, tambahkan konfigurasi HTTPS, penggantian password admin, backup database, pembatasan percobaan login, dan kebijakan privasi data.
