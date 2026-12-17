# CRUD Pendaftaran Siswa Baru

## 1. Deskripsi Proyek

Proyek ini merupakan aplikasi **Pendaftaran Siswa Baru** berbasis PHP Native dan MySQL. Aplikasi dibuat untuk mempelajari penerapan operasi CRUD (*Create, Read, Update, Delete*) dalam pengelolaan data menggunakan database.

Aplikasi memungkinkan pengguna untuk menambahkan data siswa, melihat daftar siswa yang telah mendaftar, mengedit data, dan menghapus data siswa.

Pembuatan aplikasi menggunakan HTML sederhana tanpa tambahan CSS atau framework.

## 2. Tujuan

- Memahami dasar pemrograman PHP.
- Menghubungkan PHP dengan database MySQL.
- Memahami penggunaan operasi CRUD.
- Mengelola data siswa melalui formulir dan tabel.
- Memahami penggunaan perintah SQL seperti INSERT, SELECT, UPDATE, dan DELETE.

## 3. Teknologi yang Digunakan

- **PHP** – Mengolah data dan menjalankan proses CRUD.
- **MySQL** – Menyimpan data siswa.
- **HTML** – Membuat struktur halaman dan formulir.
- **XAMPP** – Menjalankan server Apache dan MySQL.
- **phpMyAdmin** – Mengelola database.

## 4. Struktur File

Proyek terdiri dari delapan file PHP sesuai dengan instruksi praktikum.

| File | Fungsi |
|---|---|
| `config.php` | Menyimpan konfigurasi dan koneksi database. |
| `index.php` | Menampilkan halaman utama aplikasi. |
| `list-siswa.php` | Menampilkan seluruh data siswa. |
| `form-daftar.php` | Menampilkan formulir pendaftaran siswa. |
| `proses-pendaftaran.php` | Memproses dan menyimpan data siswa baru. |
| `form-edit.php` | Menampilkan formulir untuk mengedit data siswa. |
| `proses-edit.php` | Memproses perubahan data siswa. |
| `hapus.php` | Menghapus data siswa dari database. |

## 5. Database

Database yang digunakan bernama `pendaftaran_siswa`, dengan satu tabel utama yaitu `calon_siswa`.

Tabel `calon_siswa` memiliki struktur sebagai berikut:

| Kolom | Tipe Data | Keterangan |
|---|---|---|
| id | INT | Primary Key, Auto Increment |
| nama | VARCHAR(64) | Nama siswa |
| alamat | VARCHAR(255) | Alamat siswa |
| jenis_kelamin | VARCHAR(16) | Jenis kelamin siswa |
| agama | VARCHAR(16) | Agama siswa |
| sekolah_asal | VARCHAR(64) | Asal sekolah siswa |

### Query Pembuatan Database

```sql
CREATE DATABASE pendaftaran_siswa;

USE pendaftaran_siswa;

CREATE TABLE calon_siswa (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(64) NOT NULL,
    alamat VARCHAR(255) NOT NULL,
    jenis_kelamin VARCHAR(16) NOT NULL,
    agama VARCHAR(16) NOT NULL,
    sekolah_asal VARCHAR(64) NOT NULL,
    PRIMARY KEY (id)
);
```

## 6. Implementasi CRUD

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/8168b9b1-7a69-4262-903a-bd6bb654b40e" />

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/81895fc6-fa38-41c6-a517-08fa46645375" />

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/397b3f40-87e6-4923-8b41-0c99deea45a1" />


### A. Create (Menambahkan Data)

Proses penambahan data dilakukan melalui halaman `form-daftar.php`. Pengguna mengisi nama, alamat, jenis kelamin, agama, dan sekolah asal.

Data kemudian dikirim menggunakan metode POST ke `proses-pendaftaran.php` dan disimpan ke database menggunakan perintah SQL `INSERT`.

### B. Read (Menampilkan Data)

Data siswa ditampilkan melalui halaman `list-siswa.php`.

Program mengambil seluruh data dari tabel `calon_siswa` menggunakan perintah SQL `SELECT`, kemudian menampilkannya dalam bentuk tabel HTML.

### C. Update (Mengubah Data)

Pengguna dapat memilih menu Edit pada data siswa yang ingin diubah.

Halaman `form-edit.php` mengambil data berdasarkan ID siswa dan menampilkannya dalam formulir. Setelah pengguna melakukan perubahan, data dikirim ke `proses-edit.php` dan diperbarui menggunakan perintah SQL `UPDATE`.

### D. Delete (Menghapus Data)

Penghapusan data dilakukan melalui menu Hapus pada halaman daftar siswa.

File `hapus.php` menerima ID siswa dan menghapus data yang sesuai menggunakan perintah SQL `DELETE`.

## 7. Cara Menjalankan Aplikasi

1. Install dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Simpan folder proyek `pendaftaran-siswa` di dalam direktori `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database `pendaftaran_siswa`.
6. Jalankan query SQL untuk membuat tabel `calon_siswa`.
7. Pastikan konfigurasi database pada `config.php` sudah sesuai.
8. Buka aplikasi melalui browser dengan alamat:

   `http://localhost/pendaftaran-siswa/`

## 8. Pengujian

Pengujian dilakukan untuk memastikan setiap fitur CRUD dapat berjalan dengan baik.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | Membuka halaman utama | Halaman utama berhasil ditampilkan. |
| 2 | Menambahkan data siswa | Data berhasil disimpan ke database. |
| 3 | Melihat daftar siswa | Data siswa tampil dalam tabel. |
| 4 | Mengedit data siswa | Perubahan data berhasil disimpan. |
| 5 | Menghapus data siswa | Data berhasil dihapus dari database. |

## 9. Kesimpulan

Berdasarkan pembuatan proyek ini, operasi CRUD dapat diterapkan menggunakan PHP dan MySQL untuk mengelola data siswa. Setiap proses memiliki file masing-masing sehingga fungsi program lebih mudah dipahami dan dikelola.
