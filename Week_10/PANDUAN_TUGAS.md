# Panduan Penjelasan Tugas CRUD PHP

## Tujuan aplikasi

Membangun aplikasi PPDB Online SMK Nusantara yang mengelola data pendaftaran calon siswa menggunakan PHP sebagai backend dan MySQL sebagai database.

## Konsep CRUD dalam aplikasi

| Operasi | Contoh proses | Query database yang digunakan |
|---|---|---|
| Create | Siswa membuat akun dan admin menambah jurusan | `INSERT INTO users`, `INSERT INTO applicants`, `INSERT INTO majors` |
| Read | Admin melihat seluruh data siswa | `SELECT ... FROM applicants JOIN users ...` |
| Update | Siswa mengubah biodata dan admin memverifikasi pendaftaran | `UPDATE applicants SET ...` |
| Delete | Admin menghapus akun pendaftar | `DELETE FROM users WHERE id = ?` (relasi menghapus data terkait secara cascade) |

## Peran pengguna

**Calon siswa** membuat akun, melengkapi biodata, memilih jurusan, mengunggah persyaratan, mengirim pendaftaran, dan melihat status seleksi.

**Admin** melihat dan mencari daftar calon siswa, memeriksa biodata dan dokumen, memberi status verifikasi, mengelola pilihan jurusan, dan mengunduh laporan.

## Alur status pendaftaran

- `draft`: siswa masih melengkapi data.
- `submitted`: siswa sudah mengirim pendaftaran dan menunggu verifikasi.
- `verified`: admin menyetujui pendaftaran.
- `rejected`: admin meminta perbaikan; siswa dapat memperbaiki data/berkas lalu mengirim ulang.

## Hubungan tabel

`users` terhubung satu-ke-satu dengan `applicants` melalui `user_id`. `applicants` terhubung ke `majors` melalui `major_id`. `documents` terhubung ke `applicants` melalui `applicant_id`.
