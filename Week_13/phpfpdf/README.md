# Laporan PDF Data Siswa Kelas IX RPL

Proyek latihan Pemrograman Web untuk membuat laporan PDF dari database MySQL menggunakan PHP dan library FPDF. Struktur dan alur dasarnya mengikuti materi pada blog Fajar Baskoro: database `tutorial`, tabel `mahasiswa`, koneksi database, lalu mengambil data dan menampilkannya ke PDF.

## 1. Fitur

- Menampilkan daftar siswa dari tabel `mahasiswa`.
- Menampilkan jumlah total data siswa.
- Menghasilkan PDF berisi NIM, nama lengkap, nomor HP, dan tanggal lahir.
- PDF menggunakan orientasi landscape dan ukuran kertas A5 seperti contoh materi.
- Header laporan, tanggal cetak, garis tabel, baris selang-seling, serta nomor halaman.
- Mendukung data banyak halaman dan nama siswa yang panjang.

## 2. Teknologi

- PHP 7.4+ (disarankan PHP 8.x)
- MySQL / MariaDB
- Apache melalui XAMPP
- Library FPDF 1.81

## 3. Struktur folder

```text
phpfpdf/
├── assets/
│   └── style.css
├── config/
│   └── koneksi.php
├── lib/
│   └── fpdf/
│       ├── fpdf.php       <- salin dari arsip FPDF resmi
│       └── font/          <- salin folder font dari arsip FPDF
├── cetak_pdf.php
├── database.sql
├── index.php
└── README.md
```

## 4. Cara menjalankan di XAMPP

1. Ekstrak folder `phpfpdf` ke `C:\xampp\htdocs\phpfpdf`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu klik **Import** atau **Go**.
5. Pastikan database `tutorial` dan tabel `mahasiswa` sudah terbentuk. File SQL menyediakan delapan baris data contoh fiktif.
6. Unduh FPDF 1.81 dari situs resmi: <https://www.fpdf.org/en/download/fpdf181.zip>.
7. Ekstrak ZIP FPDF. Salin file `fpdf.php` dan seluruh folder `font` ke `C:\xampp\htdocs\phpfpdf\lib\fpdf\`.
8. Pastikan file ini tersedia: `C:\xampp\htdocs\phpfpdf\lib\fpdf\fpdf.php`.
9. Bila username/password MySQL XAMPP kamu berbeda dari default, sesuaikan variabel di `config/koneksi.php`.
10. Buka `http://localhost/phpfpdf/`.
11. Daftar siswa akan tampil. Klik **Cetak / Unduh PDF** untuk mengunduh laporan.

> Catatan: FPDF tidak disertakan di ZIP proyek ini karena arsip library eksternal tidak dapat diunduh dari lingkungan pembuat file. Unduh dari situs resmi dan salin ke folder yang telah disediakan pada langkah 6–8. Aplikasi akan menampilkan petunjuk apabila `fpdf.php` belum ditemukan.

## 5. Struktur database

Database: `tutorial`

Tabel: `mahasiswa`

| Kolom | Tipe data | Keterangan |
|---|---|---|
| `nim` | `VARCHAR(20)` | Primary key / nomor induk |
| `nama_lengkap` | `VARCHAR(100)` | Nama lengkap siswa |
| `no_hp` | `VARCHAR(20)` | Nomor telepon seluler |
| `tanggal_lahir` | `DATE` | Tanggal lahir siswa |

## 6. Penjelasan alur program

1. `database.sql` membuat database `tutorial`, tabel `mahasiswa`, dan data contoh.
2. `config/koneksi.php` membuat koneksi MySQL menggunakan MySQLi.
3. `index.php` menjalankan query `SELECT` untuk membaca seluruh data siswa, kemudian menampilkan data dalam tabel HTML.
4. Tombol **Cetak / Unduh PDF** membuka `cetak_pdf.php`.
5. `cetak_pdf.php` memanggil `lib/fpdf/fpdf.php`, mengambil data yang sama dari MySQL, lalu menuliskannya ke PDF melalui objek FPDF.
6. PDF dikirim sebagai file unduhan bernama `daftar-siswa-kelas-ix-rpl.pdf`.

## 7. Penyesuaian data

Data pada `database.sql` hanya contoh fiktif untuk pengujian. Untuk memakai data sendiri, tambahkan atau ubah baris pada tabel `mahasiswa` melalui phpMyAdmin. Jangan gunakan data pribadi siswa tanpa izin.

## 8. Troubleshooting

- **Koneksi database gagal**: pastikan MySQL aktif, database `tutorial` sudah diimpor, dan konfigurasi di `config/koneksi.php` benar.
- **Unknown database `tutorial`**: import ulang `database.sql` melalui phpMyAdmin.
- **Table `mahasiswa` doesn't exist**: pastikan proses import SQL berhasil dan tabel dibuat di database `tutorial`.
- **Library FPDF belum ditemukan**: pastikan `fpdf.php` berada tepat di `lib/fpdf/fpdf.php`, bukan di subfolder tambahan seperti `lib/fpdf/fpdf181/fpdf.php`.
- **PDF kosong**: cek apakah tabel `mahasiswa` memiliki data. Halaman web menampilkan jumlah data yang terbaca.
- **Karakter tertentu tidak tampil sempurna**: font bawaan FPDF mendukung cakupan karakter terbatas; skrip mengonversi teks ke Windows-1252. Untuk aksara di luar cakupan tersebut diperlukan font Unicode dan konfigurasi font FPDF tambahan.
