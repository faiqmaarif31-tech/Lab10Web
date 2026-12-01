
<?php
$db = new Database('latihan_oop');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$row = $id ? $db->fetchOne('artikel', 'id', $id) : null;

if (!$row) {
    http_response_code(404);
    echo '<h2>Artikel tidak ditemukan.</h2>';
    return;
}

$cats = $db->fetchAll('kategori', 'nama');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim((string)($_POST['judul'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));

    if ($judul !== '' && $isi !== '') {
        $db->update('artikel', 'id', $id, [
            'judul' => $judul,
            'kategori_id' => (int)($_POST['kategori_id'] ?? 0) ?: null,
            'status' => (string)($_POST['status'] ?? 'Draft'),
            'tag' => trim((string)($_POST['tag'] ?? '')),
            'isi' => $isi
        ]);

        header('Location: ' . $baseUrl . '/index.php?page=artikel/index');
        exit;
    } else {
        $error = 'Judul dan isi wajib diisi.';
    }
}
?>

<section>
    <h2>Ubah Artikel</h2>

    <?php if ($error): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= $baseUrl ?>/index.php?page=artikel/ubah&id=<?= (int)$id ?>">
        <label>Judul</label>
        <input name="judul" required value="<?= e($_POST['judul'] ?? $row['judul']) ?>">

        <label>Kategori</label>
        <select name="kategori_id">
            <?php foreach ($cats as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"
                    <?= ((int)($row['kategori_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '') ?>>
                    <?= e($cat['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="status">
            <option <?= ($row['status'] === 'Draft' ? 'selected' : '') ?>>Draft</option>
            <option <?= ($row['status'] === 'Publikasi' ? 'selected' : '') ?>>Publikasi</option>
        </select>

        <label>Tag</label>
        <input name="tag" value="<?= e($_POST['tag'] ?? $row['tag'] ?? '') ?>">

        <label>Isi</label>
        <textarea name="isi" required rows="6"><?= e($_POST['isi'] ?? $row['isi']) ?></textarea>

        <button type="submit">Simpan Perubahan</button>
        <a href="<?= $baseUrl ?>/index.php?page=artikel/index">Kembali</a>
    </form>
</section>
