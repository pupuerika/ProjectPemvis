<!DOCTYPE html>
<html>
<head>
    <title><?= isset($product) ? 'Edit' : 'Tambah' ?> Produk</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
    <style>
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container" style="max-width: 600px;">
    <h2><?= isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' ?></h2>
    
    <?= form_open_multipart(isset($product) ? 'products/update/'.$product->id : 'products/store'); ?>
        
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" value="<?= isset($product) ? $product->name : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Harga (Hanya Angka)</label>
            <input type="number" name="price" value="<?= isset($product) ? $product->price : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Link Shopee</label>
            <input type="text" name="shopee_url" value="<?= isset($product) ? $product->shopee_url : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Deskripsi (Opsional)</label>
            <textarea name="description" rows="3"><?= isset($product) ? $product->description : '' ?></textarea>
        </div>

        <div class="form-group">
            <label>Gambar Produk</label>
            <?php if(isset($product)): ?>
                <div style="margin-bottom:5px; font-size:12px; color:#666;">*Biarkan kosong jika tidak ingin mengubah gambar</div>
            <?php endif; ?>
            <input type="file" name="image">
        </div>

        <button type="submit" class="btn primary" style="width:100%; margin-top:10px;">Simpan Data</button>
        <div style="text-align:center; margin-top:10px;">
            <a href="<?= site_url('products'); ?>" style="color:#666;">Batal</a>
        </div>

    <?= form_close(); ?>
</div>
</body>
</html>