<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Siswa - SMKN 2 Langsa</title>
  <style>
    body  { font-family: Arial, sans-serif; margin: 2rem auto; max-width: 760px; padding: 0 1rem; }
    h2    { margin-bottom: .25rem; }
    table { border-collapse: collapse; width: 100%; margin: 1rem 0; }
    th, td { border: 1px solid #888; padding: .4rem .6rem; text-align: left; }
    th    { background: #eee; }
    a.btn { display: inline-block; padding: .5rem 1rem; background: #0b5ed7; color: #fff;
            text-decoration: none; border-radius: 4px; }
  </style>
</head>
<body>
  <h2>Daftar Siswa Kelas IX Jurusan Rekayasa Perangkat Lunak</h2>
  <p>SMK Negeri 2 Langsa</p>

  <a class="btn" href="laporan_pdf.php" target="_blank">Cetak Laporan PDF</a>

  <table>
    <tr>
      <th>NIM</th>
      <th>Nama Mahasiswa</th>
      <th>No HP</th>
      <th>Tanggal Lahir</th>
    </tr>
    <?php
    $mahasiswa = mysqli_query($connect, "select * from mahasiswa");
    while ($row = mysqli_fetch_array($mahasiswa)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['nim']) . '</td>';
        echo '<td>' . htmlspecialchars($row['nama_lengkap']) . '</td>';
        echo '<td>' . htmlspecialchars($row['no_hp']) . '</td>';
        echo '<td>' . htmlspecialchars($row['tanggal_lahir']) . '</td>';
        echo '</tr>';
    }
    ?>
  </table>
</body>
</html>
