<?php
// memanggil library FPDF
require('fpdf.php');

// instance object dan memberikan pengaturan halaman PDF
// 'l' = landscape, 'mm' = satuan milimeter, 'A5' = ukuran kertas
$pdf = new FPDF('l', 'mm', 'A5');

// membuat halaman baru
$pdf->AddPage();

// setting jenis font yang akan digunakan
$pdf->SetFont('Arial', 'B', 16);

// mencetak string (judul laporan)
$pdf->Cell(190, 7, 'SEKOLAH MENENGAH KEJURUAN NEGERI 2 LANGSA', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK', 0, 1, 'C');

// Memberikan space ke bawah agar tidak terlalu rapat
$pdf->Cell(10, 7, '', 0, 1);

// header tabel
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(20, 6, 'NIM', 1, 0);
$pdf->Cell(85, 6, 'NAMA MAHASISWA', 1, 0);
$pdf->Cell(27, 6, 'NO HP', 1, 0);
$pdf->Cell(30, 6, 'TANGGAL LHR', 1, 1);

// isi tabel
$pdf->SetFont('Arial', '', 10);

include 'koneksi.php';
$mahasiswa = mysqli_query($connect, "select * from mahasiswa");
while ($row = mysqli_fetch_array($mahasiswa)) {
    $pdf->Cell(20, 6, $row['nim'], 1, 0);
    $pdf->Cell(85, 6, $row['nama_lengkap'], 1, 0);
    $pdf->Cell(27, 6, $row['no_hp'], 1, 0);
    $pdf->Cell(30, 6, $row['tanggal_lahir'], 1, 1);
}

// menampilkan PDF di browser
$pdf->Output();
