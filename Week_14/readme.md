# Latihan 1 - Laporan PDF Daftar Siswa (PHP + MySQL + FPDF)

Implementasi soal latihan "Membuat Laporan PDF" (fajarbaskoro.blogspot.com/2022/11/membuat-laporan-pdf.html).

## Isi folder
| File | Fungsi |
|---|---|
| `fpdf.php`, `font/` | Library FPDF (v1.9, dari mirror resmi Setasign) |
| `database.sql` | Membuat database `tutorial`, tabel `mahasiswa`, dan 12 data contoh |
| `koneksi.php` | Koneksi MySQL (variabel `$connect`) |
| `laporan_pdf.php` | Script pembuat laporan PDF |
| `index.php` | Halaman tabel + tombol "Cetak Laporan PDF" (tambahan) |
| `contoh_hasil_laporan.pdf` | Contoh hasil laporan |

## Cara menjalankan (XAMPP)
1. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Salin folder ini ke `C:\xampp\htdocs\phpfpdf`.
3. Buka `http://localhost/phpmyadmin` -> tab **SQL** -> tempel isi `database.sql` -> **Go**.
4. Buka `http://localhost/phpfpdf/index.php` lalu klik **Cetak Laporan PDF**,
   atau langsung `http://localhost/phpfpdf/laporan_pdf.php`.

## Catatan
- Jika password root MySQL kalian tidak kosong, ubah `$password` di `koneksi.php`.
- Data di `database.sql` hanya contoh fiktif; ganti dengan data kalian sendiri.
- Lebar kolom tanggal dibuat 30 mm (di blog 25 mm) karena judul "TANGGAL LHR" tercetak
  melewati kotaknya. Kata "NEEGRI"/"KEJURUSAN" di blog juga dibetulkan menjadi "NEGERI"/"KEJURUAN".
- Dengan kertas A5 landscape, satu halaman muat sekitar 15 baris. Jika data lebih banyak,
  baris berikutnya pindah ke halaman 2 tanpa header tabel (cukup untuk latihan ini).
