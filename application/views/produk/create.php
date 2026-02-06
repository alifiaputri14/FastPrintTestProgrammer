<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/form.css') ?>">
</head>
<body>

<div class="card">
    <h2>Tambah Produk</h2>

    <form method="post" action="<?= site_url('produk/store') ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Kategori</label>
        <select name="kategori_id" required>
            <option value="">-- Pilih Kategori --</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k->id_kategori ?>">
                    <?= $k->nama_kategori ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="status_id" required>
            <option value="">-- Pilih Status --</option>
            <?php foreach ($status as $s): ?>
                <option value="<?= $s->id_status ?>">
                    <?= $s->nama_status ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="<?= site_url('produk') ?>" class="btn btn-back">Kembali</a>
    </form>
</div>

</body>
</html>
