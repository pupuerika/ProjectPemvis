<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekomendasi Tumbler - project.pupu</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
</head>
<body>
    <div class="container">

        <header class="header">
            <h2> Rekomendasi Tumbler </h2>
            <div class="nav-right">
                <span>Hai, <?= $this->session->userdata('username'); ?> 
                      (<?= ucfirst($this->session->userdata('role')); ?>)
                </span>
                
                <?php if($this->session->userdata('role') === 'admin'): ?>
                    <a href="<?= site_url('products'); ?>" class="btn small" style="background-color: #2c3e50; color: white;">⚙️ Kelola Produk</a>
                <?php endif; ?>
                
                <a href="<?= site_url('login/logout'); ?>" class="btn small">Logout</a>
            </div>
        </header>

        <main>
            <p class="lead">Klik “Beli di Shopee” untuk langsung menuju produk favoritmu :3 </p>

            <div class="cards">
                <?php if(empty($products)): ?>
                    <p style="text-align:center; width:100%;">Belum ada produk yang tersedia.</p>
                <?php else: ?>
                    <?php foreach($products as $p): ?>
                    <div class="card product">
                        <div class="thumb">
                            <?php 
                                // Cek apakah gambar ada di uploads (baru) atau assets (lama)
                                $img_path = 'assets/uploads/' . $p->image;
                                if (!file_exists($img_path)) {
                                    $img_path = 'assets/' . $p->image;
                                }
                            ?>
                            <img src="<?= base_url($img_path); ?>" alt="<?= $p->name; ?>">
                        </div>
                        <h3><?= $p->name; ?></h3>
                        <p class="price">Rp <?= number_format($p->price, 0, ',', '.'); ?></p>
                        <a href="<?= $p->shopee_url; ?>" target="_blank">Beli di Shopee</a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="center" style="margin-top:20px;">
                <a class="btn primary" href="<?= site_url('thankyou'); ?>">Selesai →</a>
            </div>
        </main>

    </div>
</body>
</html>