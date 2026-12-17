
<?php include("config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
</head>
<body>

    <h3>Siswa yang sudah mendaftar</h3>

    <a href="form-daftar.php">[+] Tambah Baru</a>

    <br><br>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Sekolah Asal</th>
            <th>Tindakan</th>
        </tr>

        <?php
        $sql = "SELECT * FROM calon_siswa";
        $query = mysqli_query($db, $sql);

        while ($siswa = mysqli_fetch_array($query)) {
        ?>

        <tr>
            <td><?php echo $siswa['id']; ?></td>
            <td><?php echo $siswa['nama']; ?></td>
            <td><?php echo $siswa['alamat']; ?></td>
            <td><?php echo $siswa['jenis_kelamin']; ?></td>
            <td><?php echo $siswa['agama']; ?></td>
            <td><?php echo $siswa['sekolah_asal']; ?></td>

            <td>
                <a href="form-edit.php?id=<?php echo $siswa['id']; ?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $siswa['id']; ?>">Hapus</a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <p>Total: <?php echo mysqli_num_rows($query); ?></p>

</body>
</html>
