<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - Tumbly.co</title>
    <link rel="stylesheet" href="<?= base_url('assets/style.css'); ?>">
</head>
<body>
    <div class="page-bg">
        <div class="card login-card">
            <h1>Tumbly.co</h1>
            <p class="sub">Masuk untuk melihat rekomendasi tumbler :D</p>

            <?php if (!empty($error)): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('login/proses_login'); ?>">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn">Masuk</button>
            </form>

            <p class="sub" style="margin-top:16px;">
                Belum punya akun?
                <a href="<?= site_url('register'); ?>" class="link" style="text-decoration:none;">Daftar di sini</a>
            </p>
        </div>
    </div>
</body>
</html>