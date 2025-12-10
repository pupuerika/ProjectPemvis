<!DOCTYPE html>
<html>
<head>
    <title>Halaman Kelola Produk</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
    <style>
        /* CSS Tambahan Khusus Tabel */
        .admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        .admin-table th, .admin-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .admin-table th { background-color: #f8f9fa; }
        .btn-action { padding: 5px 10px; text-decoration: none; border-radius: 4px; color: white; font-size: 12px;}
        .edit { background-color: #f39c12; }
        .delete { background-color: #e74c3c; }
    </style>
</head>
<body>
<div class="container">
    <header class="header">
        <h2>Dapur Admin (Kelola Produk)</h2>
        <a href="<?= site_url('home'); ?>" class="btn small">← Kembali ke Katalog</a>
    </header>

    <div style="margin-top: 20px;">
        <a href="<?= site_url('products/create'); ?>" class="btn primary">+ Tambah Produk Baru</a>
    </div>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($products as $p): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php 
                        $img_path = 'assets/uploads/' . $p->image;
                        if (!file_exists($img_path)) $img_path = 'assets/' . $p->image;
                    ?>
                    <img src="<?= base_url($img_path) ?>" width="50" style="border-radius:5px;">
                </td>
                <td><?= $p->name ?></td>
                <td>Rp <?= number_format($p->price) ?></td>
                <td>
                    <a href="<?= site_url('products/edit/'.$p->id) ?>" class="btn-action edit">Edit</a>
                    <a href="<?= site_url('products/delete/'.$p->id) ?>" class="btn-action delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>