
<?php

include("config.php");

if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
    exit;
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);

$siswa = mysqli_fetch_assoc($query);

if (!$siswa) {
    die("Data tidak ditemukan...");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
</head>
<body>

    <h3>Formulir Edit Siswa</h3>

    <form action="proses-edit.php" method="POST">

        <input type="hidden" name="id"
        value="<?php echo $siswa['id']; ?>">

        <p>
            <label>Nama:</label>
            <input type="text" name="nama"
            value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
        </p>

        <p>
            <label>Alamat:</label>
            <textarea name="alamat" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
        </p>

        <p>
            <label>Jenis Kelamin:</label>

            <input type="radio" name="jenis_kelamin"
            value="laki-laki"
            <?php echo ($siswa['jenis_kelamin'] == 'laki-laki') ? 'checked' : ''; ?>>
            Laki-laki

            <input type="radio" name="jenis_kelamin"
            value="perempuan"
            <?php echo ($siswa['jenis_kelamin'] == 'perempuan') ? 'checked' : ''; ?>>
            Perempuan
        </p>

        <p>
            <label>Agama:</label>

            <select name="agama">
                <option <?php echo ($siswa['agama'] == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                <option <?php echo ($siswa['agama'] == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                <option <?php echo ($siswa['agama'] == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                <option <?php echo ($siswa['agama'] == 'Budha') ? 'selected' : ''; ?>>Budha</option>
                <option <?php echo ($siswa['agama'] == 'Atheis') ? 'selected' : ''; ?>>Atheis</option>
            </select>
        </p>

        <p>
            <label>Sekolah Asal:</label>
            <input type="text" name="sekolah_asal"
            value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required>
        </p>

        <p>
            <input type="submit" value="Simpan" name="simpan">
        </p>

    </form>

    <a href="list-siswa.php">Kembali</a>

</body>
</html>
