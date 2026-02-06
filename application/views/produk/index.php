<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/index.css') ?>">
</head>
<body>

<h2>Data Produk FastPrint</h2>

<?php if ($this->session->flashdata('success')) : ?>
    <div class="alert-success">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

<div class="toolbar">
    <div>
        <strong>Filter Status:</strong>
        <select id="filterStatus" onchange="filterTable()">
            <option value="all">Semua</option>
            <option value="bisa">Bisa Dijual</option>
            <option value="tidak">Tidak Bisa Dijual</option>
        </select>
    </div>

    <a href="<?= site_url('produk/create') ?>" class="btn-add">
        ➕ Tambah Produk
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>ID Produk</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Status</th>
            <th width="160">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($produk)) : ?>
            <?php foreach ($produk as $row) : ?>
                <tr>
                    <td><?= $row->id_produk ?></td>
                    <td><?= $row->nama_produk ?></td>
                    <td><?= $row->nama_kategori ?></td>
                    <td>Rp <?= number_format($row->harga, 0, ',', '.') ?></td>
                    <td data-status="<?= ($row->nama_status == 'bisa dijual') ? 'bisa' : 'tidak' ?>">
                        <?= ($row->nama_status == 'bisa dijual')
                            ? '<span class="badge-yes">Bisa Dijual</span>'
                            : '<span class="badge-no">Tidak Bisa Dijual</span>' ?>
                    </td>
                    <td>
                        <a href="<?= site_url('produk/edit/' . $row->id_produk) ?>" class="btn-edit">
                            ✏️ Update
                        </a>
                        <a href="<?= site_url('produk/delete/' . $row->id_produk) ?>"
                           class="btn-delete"
                           onclick="return confirm('Yakin ingin menghapus produk ini?')">
                            🗑 Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="6" style="text-align:center;">Data kosong</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<script src="<?= base_url('assets/js/filter-produk.js') ?>"></script>

</body>
</html>
