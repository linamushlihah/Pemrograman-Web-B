<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
$pageTitle = 'Biodata Calon Siswa';
$errors = [];
$majors = $pdo->query('SELECT id, name FROM majors WHERE is_active = 1 ORDER BY name')->fetchAll();
$stmt = $pdo->prepare('SELECT a.*, u.name AS full_name FROM applicants a JOIN users u ON u.id = a.user_id WHERE a.user_id = ?');
$stmt->execute([current_user()['id']]);
$data = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'nisn' => trim($_POST['nisn'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'gender' => $_POST['gender'] ?? '',
        'religion' => trim($_POST['religion'] ?? ''),
        'previous_school' => trim($_POST['previous_school'] ?? ''),
        'major_id' => (int) ($_POST['major_id'] ?? 0),
    ];
    if ($values['full_name'] === '') $errors[] = 'Nama lengkap wajib diisi.';
    if ($values['nisn'] !== '' && !preg_match('/^[0-9]{8,20}$/', $values['nisn'])) $errors[] = 'NISN harus berupa 8–20 digit angka.';
    if (!in_array($values['gender'], ['Laki-laki', 'Perempuan'], true)) $errors[] = 'Pilih jenis kelamin.';
    if ($values['major_id'] > 0) {
        $checkMajor = $pdo->prepare('SELECT id FROM majors WHERE id = ? AND is_active = 1');
        $checkMajor->execute([$values['major_id']]);
        if (!$checkMajor->fetch()) $errors[] = 'Jurusan yang dipilih tidak tersedia.';
    } else {
        $values['major_id'] = null;
    }
    if (!$errors) {
        $updateUser = $pdo->prepare('UPDATE users SET name = ? WHERE id = ?');
        $updateUser->execute([$values['full_name'], current_user()['id']]);
        $update = $pdo->prepare('UPDATE applicants SET nisn = ?, address = ?, gender = ?, religion = ?, previous_school = ?, major_id = ? WHERE user_id = ?');
        $update->execute([
            $values['nisn'] ?: null,
            $values['address'] ?: null,
            $values['gender'] ?: null,
            $values['religion'] ?: null,
            $values['previous_school'] ?: null,
            $values['major_id'],
            current_user()['id'],
        ]);
        $_SESSION['user']['name'] = $values['full_name'];
        set_flash('success', 'Biodata berhasil disimpan.');
        redirect('student/profile.php');
    }
    $data = array_merge($data, $values);
}
require __DIR__ . '/../includes/header.php';
?>
<div class="card form-card">
    <div class="page-head"><h1 class="page-title">Biodata Calon Siswa</h1><p>Lengkapi data diri dan pilih satu jurusan.</p></div>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label for="full_name">Nama lengkap</label><input id="full_name" name="full_name" value="<?= e($data['full_name'] ?? current_user()['name']) ?>" required></div>
        <div class="form-grid">
            <div class="form-group"><label for="nisn">NISN</label><input id="nisn" name="nisn" value="<?= e($data['nisn'] ?? '') ?>" inputmode="numeric" maxlength="20"><div class="help">Masukkan 8–20 digit angka.</div></div>
            <div class="form-group"><label for="gender">Jenis kelamin</label><select id="gender" name="gender" required><option value="">Pilih jenis kelamin</option><option value="Laki-laki" <?= ($data['gender'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option><option value="Perempuan" <?= ($data['gender'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option></select></div>
            <div class="form-group"><label for="religion">Agama</label><select id="religion" name="religion"><option value="">Pilih agama</option><?php foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu','Lainnya'] as $religion): ?><option value="<?= e($religion) ?>" <?= ($data['religion'] ?? '') === $religion ? 'selected' : '' ?>><?= e($religion) ?></option><?php endforeach; ?></select></div>
            <div class="form-group"><label for="previous_school">Sekolah asal</label><input id="previous_school" name="previous_school" value="<?= e($data['previous_school'] ?? '') ?>" maxlength="120"></div>
            <div class="form-group full"><label for="address">Alamat lengkap</label><textarea id="address" name="address"><?= e($data['address'] ?? '') ?></textarea></div>
            <div class="form-group full"><label for="major_id">Pilihan jurusan</label><select id="major_id" name="major_id"><option value="0">Pilih jurusan</option><?php foreach ($majors as $major): ?><option value="<?= (int) $major['id'] ?>" <?= (int) ($data['major_id'] ?? 0) === (int) $major['id'] ? 'selected' : '' ?>><?= e($major['name']) ?></option><?php endforeach; ?></select></div>
        </div>
        <button class="btn btn-primary" type="submit">Simpan Biodata</button>
        <a class="btn btn-outline" href="<?= e(url('student/dashboard.php')) ?>">Kembali</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
