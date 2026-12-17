
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran</title>
</head>
<body>

    <h3>Formulir Pendaftaran Siswa Baru</h3>

    <form action="proses-pendaftaran.php" method="POST">

        <p>
            <label>Nama:</label>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Alamat:</label>
            <textarea name="alamat" required></textarea>
        </p>

        <p>
            <label>Jenis Kelamin:</label>
            <input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki
            <input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan
        </p>

        <p>
            <label>Agama:</label>
            <select name="agama">
                <option>Islam</option>
                <option>Kristen</option>
                <option>Hindu</option>
                <option>Budha</option>
                <option>Atheis</option>
            </select>
        </p>

        <p>
            <label>Sekolah Asal:</label>
            <input type="text" name="sekolah_asal" required>
        </p>

        <p>
            <input type="submit" value="Daftar" name="daftar">
        </p>

    </form>

    <a href="index.php">Kembali</a>

</body>
</html>
