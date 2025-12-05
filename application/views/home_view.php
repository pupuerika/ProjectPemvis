<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekomendasi Tumbler - project.pupu</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
</head>
<body>
    <div class="container">

        <!-- HEADER -->
        <header class="header">
            <h2> Rekomendasi Tumbler </h2>
            <div class="nav-right">
                <span>Haiii, <?= $this->session->userdata('username'); ?> :D</span>
                <a href="<?= site_url('login/logout'); ?>" class="btn small">Logout</a>
            </div>
        </header>

        <!-- ISI UTAMA -->
        <main>
            <p class="lead">Klik “Beli di Shopee” untuk langsung menuju produk favoritmu :3 </p>

            <div class="cards">
                <!-- PRODUK 1 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_1.jpeg'); ?>" alt="ecentio outdoor bottle">
                </div>
                    <h3>ecentio outdoor bottle</h3>
                    <p class="price">Rp 122.598</p>
                    <a href="https://shopee.co.id/product/168272721/41160340471" target="_blank">Beli di Shopee</a>
                </div>
                 <!-- PRODUK 2 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_2.jpeg'); ?>" alt="ecentio tumbler stainless">
                </div>
                    <h3>ecentio outdoor bottle</h3>
                    <p class="price">Rp 123.627</p>
                    <a href="https://id.shp.ee/f4U6zrB" target="_blank">Beli di Shopee</a>
                </div>
                <!-- PRODUK 3 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_3.jpeg'); ?>" alt="ecentio outdoor bottle">
                </div>
                    <h3>ecentio tumbler disney</h3>
                    <p class="price">Rp 149.195</p>
                    <a href="https://id.shp.ee/ujSxi8f" target="_blank">Beli di Shopee</a>
                </div>
                <!-- PRODUK 4 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_4.jpeg'); ?>" alt="ecentio outdoor bottle">
                </div>
                    <h3>ecentio tumbler termos</h3>
                    <p class="price">Rp 125.048</p>
                    <a href="https://id.shp.ee/wY13B53" target="_blank">Beli di Shopee</a>
                </div>
                <!-- PRODUK 5 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_5.jpeg'); ?>" alt="ecentio outdoor bottle">
                </div>
                    <h3>ecentio tumbler outdoor</h3>
                    <p class="price">Rp 47.500</p>
                    <a href="https://id.shp.ee/RZT9mNR" target="_blank">Beli di Shopee</a>
                </div>
                <!-- PRODUK 6 -->
                <div class="card product">
                    <div class="thumb">
                        <img src="<?= base_url('assets/tumblerEcentio_6.jpeg'); ?>" alt="ecentio outdoor bottle">
                </div>
                    <h3>ecentio tumbler zootopia</h3>
                    <p class="price">Rp 137.121</p>
                    <a href="https://id.shp.ee/rLcPibG" target="_blank">Beli di Shopee</a>
                </div>

            <div class="center" style="margin-top:5px;">
                <a class="btn primary" href="<?= site_url('thankyou'); ?>">Selesai →</a>
            </div>
        </main>

    </div>
</body>
</html>