<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
$pageTitle = 'Kelola Jurusan';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($name === '') {
            set_flash('danger', 'Nama jurusan wajib diisi.');
        } else {
            try {
                if ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE majors SET name = ?, description = ? WHERE id = ?');
                    $stmt->execute([$name, $description ?: null, $id]);
                    set_flash('success', 'Jurusan berhasil diperbarui.');
                } else {
                    $stmt = $pdo->prepare('INSERT INTO majors (name, description) VALUES (?, ?)');
                    $stmt->execute([$name, $description ?: null]);
                    set_flash('success', 'Jurusan berhasil ditambahkan.');
                }
            } catch (PDOException $exception) {
                set_flash('danger', 'Jurusan gagal disimpan. Pastikan nama jurusan belum digunakan.');
            }
        }
        redirect('admin/majors.php');
    }
    if ($action === 'toggle') {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE majors SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?');
        $stmt->execute([$id]);
        set_flash('success', 'Status jurusan berhasil diubah.');
        redirect('admin/majors.php');
    }
}
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT) ?: 0;
$edit = ['id' => 0, 'name' => '', 'description' => ''];
if ($editId) {
    $stmt = $pdo->prepare('SELECT id, name, description FROM majors WHERE id = ?');
    $stmt->execute([$editId]);
    $found = $stmt->fetch();
    if ($found) $edit = $found;
}
$majors = $pdo->query('SELECT m.*, (SELECT COUNT(*) FROM applicants a WHERE a.major_id = m.id) AS used_count FROM majors m ORDER BY m.name')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="page-head"><h1 class="page-title">Kelola Program Keahlian</h1><p>Admin dapat menambah, mengubah, dan menonaktifkan pilihan jurusan.</p></div>
<div class="split">
    <section class="card"><h2><?= $edit['id'] ? 'Edit Jurusan' : 'Tambah Jurusan' ?></h2>
        <form method="post">
            <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int) $edit['id'] ?>">
            <div class="form-group"><label for="name">Nama jurusan</label><input id="name" name="name" value="<?= e($edit['name']) ?>" required maxlength="100"></div>
            <div class="form-group"><label for="description">Deskripsi</label><textarea id="description" name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
            <button class="btn btn-primary" type="submit">Simpan Jurusan</button>
            <?php if ($edit['id']): ?><a class="btn btn-outline" href="<?= e(url('admin/majors.php')) ?>">Batal</a><?php endif; ?>
        </form>
    </section>
    <section class="card"><h2>Daftar Jurusan</h2>
        <?php foreach ($majors as $major): ?><div class="file-row"><div><b><?= e($major['name']) ?></b><div class="help"><?= e($major['description'] ?? '') ?> · <?= (int) $major['used_count'] ?> pendaftar · <?= $major['is_active'] ? 'Aktif' : 'Nonaktif' ?></div></div><div class="actions"><a class="btn btn-outline btn-small" href="<?= e(url('admin/majors.php?edit=' . (int) $major['id'])) ?>">Edit</a><form class="inline-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $major['id'] ?>"><button class="btn btn-small <?= $major['is_active'] ? 'btn-danger' : 'btn-primary' ?>" type="submit"><?= $major['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form></div></div><?php endforeach; ?>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
