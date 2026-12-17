# Praktikum Pemrograman Web 4 — Bootstrap

## Identitas
- **Nama:** [Nama Lengkap]
- **NRP:** [NRP]
- **Kelas:** [Kelas]

## 1. Deskripsi Praktikum

Praktikum ini bertujuan untuk mempelajari penggunaan Bootstrap dalam membangun tampilan website. Bootstrap merupakan framework CSS yang menyediakan berbagai class dan komponen siap pakai untuk mempermudah pembuatan layout, navigasi, tombol, form, serta tampilan website yang responsif.

Pada praktikum ini, dibuat tiga halaman website menggunakan HTML dan Bootstrap 5.3.3, yaitu halaman konten, login, dan register.

## 2. Teknologi yang Digunakan

- **HTML5:** Digunakan untuk membuat struktur halaman website.
- **Bootstrap 5.3.3:** Digunakan untuk mengatur layout, warna, komponen, form, dan responsivitas halaman.
- **Visual Studio Code:** Digunakan sebagai code editor.
- **Web Browser:** Digunakan untuk menjalankan dan melihat hasil website.

Bootstrap ditambahkan menggunakan CDN sehingga tidak perlu mengunduh file Bootstrap secara manual.

## 3. Struktur File

```text
bootstrap-task/
│
├── index.html
├── login.html
└── register.html
```

Keterangan:
- `index.html` : Halaman utama yang berisi layout konten website.
- `login.html` : Halaman untuk menampilkan form login.
- `register.html` : Halaman untuk menampilkan form registrasi pengguna.

## 4. Implementasi

### A. Halaman Konten (`index.html`)

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/ab39555a-545c-4339-aa86-97b02946e7db" />

Halaman ini dibuat mengikuti contoh layout yang tersedia pada materi praktikum. Terdapat beberapa bagian utama:

1. **Header:** Menampilkan judul halaman dan navigasi Home, About, serta Contact.
2. **Sidebar:** Berisi tiga menu item sebagai navigasi tambahan.
3. **Konten:** Berisi dua feature card, yaitu Feature 1 dan Feature 2, serta Main Article sebagai konten utama.
4. **Footer:** Menampilkan informasi hak cipta dan tautan Privacy, Terms, serta Support.

Beberapa class Bootstrap yang digunakan:
- `container` dan `container-fluid` untuk mengatur area halaman.
- `row` dan `col-md-*` untuk membagi layout menjadi beberapa kolom.
- `card` dan `card-body` untuk membuat komponen kartu.
- `btn` untuk membuat tombol.
- `bg-primary`, `bg-dark`, dan `text-white` untuk mengatur warna.
- `mb-*`, `mt-*`, dan `p-*` untuk mengatur margin dan padding.

### B. Halaman Login (`login.html`)

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/77acb3b0-0376-41ea-bb78-795771c2869a" />

Halaman login dibuat menggunakan konsep split layout, yaitu membagi halaman menjadi dua bagian.

Komponen yang digunakan:
1. Bagian kiri menampilkan tulisan Welcome Back dan deskripsi singkat.
2. Bagian kanan menampilkan card login.
3. Form login terdiri dari Email Address dan Password.
4. Checkbox Remember Me.
5. Link Forgot Password.
6. Tombol Login dan link Sign Up untuk menuju halaman registrasi.

Class Bootstrap yang digunakan antara lain:
- `col-lg-6` untuk membagi halaman menjadi dua kolom.
- `d-flex`, `justify-content-center`, dan `align-items-center` untuk mengatur posisi elemen.
- `form-label` dan `form-control` untuk membuat form input.
- `form-check` untuk membuat checkbox.
- `btn btn-primary` untuk tombol login.
- `card` dan `shadow` untuk tampilan kotak login.

### C. Halaman Register (`register.html`)

<img width="1920" height="1080" alt="image" src="https://github.com/user-attachments/assets/a7da2cc5-9b1f-4bfb-b379-8cf131ff6989" />

Halaman register dibuat dengan desain yang konsisten dengan halaman login.

Komponen yang digunakan:
1. Bagian kiri menampilkan tulisan Join Us dan deskripsi singkat.
2. Bagian kanan berisi form registrasi.
3. Input Full Name, Email Address, Password, dan Confirm Password.
4. Checkbox persetujuan Terms and Conditions.
5. Tombol Register.
6. Link Login untuk kembali ke halaman login.

Beberapa class Bootstrap yang digunakan:
- `container-fluid` dan `row` untuk struktur layout.
- `col-lg-6` untuk membagi halaman menjadi dua bagian.
- `card` dan `card-body` untuk membentuk kartu form.
- `form-control` untuk styling input.
- `form-check` untuk checkbox.
- `btn btn-primary w-100` untuk tombol registrasi.

## 5. Responsivitas Website

Bootstrap Grid digunakan agar tampilan dapat menyesuaikan ukuran layar perangkat.

Pada halaman konten, penggunaan `col-md-3` dan `col-md-9` membagi area sidebar dan konten utama. Pada layar yang lebih kecil, kedua bagian akan tersusun secara vertikal.

Sementara itu, halaman login dan register menggunakan `col-lg-6` sehingga kedua bagian ditampilkan berdampingan pada layar besar dan tersusun ke bawah pada layar yang lebih kecil.

## 6. Cara Menjalankan Website

1. Clone atau download repository praktikum.
2. Buka folder project menggunakan Visual Studio Code.
3. Pastikan terdapat file `index.html`, `login.html`, dan `register.html`.
4. Buka file `index.html` menggunakan browser atau extension Live Server.
5. Untuk melihat halaman login dan register, buka masing-masing file melalui browser.
6. Pastikan koneksi internet tersedia agar Bootstrap CDN dapat dimuat dengan baik.

## 7. Hasil Praktikum

Hasil dari praktikum ini adalah tiga halaman website yang dibuat menggunakan HTML dan Bootstrap 5.3.3.

- Halaman konten berhasil dibuat dengan struktur header, sidebar, konten utama, dan footer.
- Halaman login berhasil dibuat dengan form input email dan password.
- Halaman register berhasil dibuat dengan form pendaftaran pengguna.
- Halaman login dan register saling terhubung melalui link navigasi.
- Tampilan halaman menggunakan Bootstrap Grid dan utility classes agar responsif terhadap ukuran layar.

Form login dan register masih berupa tampilan frontend dan belum terhubung dengan database atau sistem autentikasi.

## 8. Kesimpulan

Melalui praktikum ini, saya mempelajari cara menggunakan Bootstrap untuk membuat tampilan website dengan lebih mudah. Penggunaan Bootstrap membantu dalam mengatur layout, membuat komponen form, tombol, card, serta mengatur responsivitas halaman tanpa harus menulis seluruh styling CSS secara manual.

Selain itu, praktikum ini juga membantu memahami penggunaan sistem grid dan berbagai utility classes Bootstrap dalam membangun tampilan website.

## Referensi

1. [Materi Praktikum PWeb 4 - Bootstrap](https://fajarbaskoro.blogspot.com/2017/03/pweb-4-bootstrap.html)
2. [Contoh Bootstrap Layout](https://smadt.net/pweb1/boot1b.html)
3. [Bootstrap Documentation](https://getbootstrap.com/docs/5.3/)
