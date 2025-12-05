<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Register - Tumbly.co</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
</head>
<body>
    <div class="page-bg">
        <div class="card login-card">
            <h1>Tumbly.co</h1>
            <p class="sub">Ayoo daftar dulu biar bisa lihat rekomendasi tumbler</p>

            <?php if (!empty($error)): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('register/proses_register'); ?>">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn">Daftar</button>
            </form>

            <p class="sub" style="margin-top:16px;">
                Sudah punya akun?
                <a href="<?= site_url('login'); ?>" class="link" style="text-decoration:none;">Login di sini</a>
            </p>
        </div>
    </div>
</body>
</html>
