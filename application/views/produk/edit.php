<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/form.css') ?>">
</head>
<body>

<div class="card">
    <h2>Edit Produk</h2>

    <form method="post" action="<?= site_url('produk/update/'.$produk->id_produk) ?>">

        <label>Nama Produk</label>
        <input type="text" name="nama_produk"
               value="<?= $produk->nama_produk ?>" required>

        <label>Harga</label>
        <input type="number" name="harga"
               value="<?= $produk->harga ?>" required>

        <label>Kategori</label>
        <select name="kategori_id" required>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k->id_kategori ?>"
                    <?= ($k->id_kategori == $produk->kategori_id) ? 'selected' : '' ?>>
                    <?= $k->nama_kategori ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Status</label>
        <select name="status_id" required>
            <?php foreach ($status as $s): ?>
                <option value="<?= $s->id_status ?>"
                    <?= ($s->id_status == $produk->status_id) ? 'selected' : '' ?>>
                    <?= $s->nama_status ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-save">Update</button>
        <a href="<?= site_url('produk') ?>" class="btn btn-back">Kembali</a>

    </form>
</div>

</body>
</html>
