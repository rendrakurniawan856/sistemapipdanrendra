<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Jastip-in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .login { flex: 1; display: grid; place-items: center; padding: 48px 16px; }
        .login__box { width: 100%; max-width: 400px; box-sizing: border-box; padding: 32px; border: 1px solid rgba(128,128,128,.25); border-radius: 16px; }
        .login__box h1 { margin: 0 0 4px; font-size: 1.75rem; }
        .login__box label { display: block; margin: 16px 0 6px; font-weight: 500; }
        .login__box input { width: 100%; box-sizing: border-box; padding: 12px; font: inherit; border: 1px solid rgba(128,128,128,.4); border-radius: 8px; }
        .login__box button { width: 100%; margin-top: 24px; font-family: inherit; cursor: pointer; }
        .login__msg { margin: 12px 0 0; font-weight: 500; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container navbar__inner">
        <a href="<?= site_url('/') ?>" class="brand" aria-label="Jastip-in Beranda">
            <svg class="brand__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V7a5 5 0 0 1 10 0v1h2.2a1 1 0 0 1 1 1.1l-1.1 11a1 1 0 0 1-1 .9H5.9a1 1 0 0 1-1-.9l-1.1-11a1 1 0 0 1 1-1.1H7Zm2 0h6V7a3 3 0 0 0-6 0v1Z"/></svg>
            <span>Jastip-in</span>
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="<?= site_url('/') ?>" class="menu__link">Beranda</a>
            <a href="<?= site_url('/') ?>#toko" class="menu__link">Toko</a>
            <a href="<?= site_url('/') ?>#riwayat" class="menu__link">Riwayat</a>
            <a href="<?= site_url('/') ?>#tentang" class="menu__link">Tentang</a>
        </nav>

        <div class="auth">
            <a href="<?= site_url('login') ?>" class="btn btn--outline">Login</a>
            <a href="<?= site_url('register') ?>" class="btn btn--solid">Daftar</a>
        </div>
    </div>
</header>

<main class="login">
    <div class="login__box">
        <h1>Daftar</h1>
        <p>Buat akun untuk memesan di kantin sekolah.</p>

        <?php foreach ((array) (session('errors') ?? session('error') ?? []) as $error) : ?>
            <p class="login__msg" style="color:#b91c1c" role="alert"><?= esc($error) ?></p>
        <?php endforeach; ?>

        <form action="<?= site_url('register/process') ?>" method="post">
            <?= csrf_field() ?>
            <label for="nama_lengkap">Nama lengkap</label>
            <input id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= esc(old('nama_lengkap'), 'attr') ?>" required>
            <label for="username">Username</label>
            <input id="username" name="username" minlength="4" maxlength="50" value="<?= esc(old('username'), 'attr') ?>" required>
            <label for="password">Password (minimal 8 karakter)</label>
            <input id="password" type="password" name="password" minlength="8" maxlength="72" required>
            <label for="password_confirm">Ulangi password</label>
            <input id="password_confirm" type="password" name="password_confirm" required>
            <button type="submit" class="btn btn--solid btn--lg">Daftar</button>
            <button type="button" class="btn btn--solid btn--lg btn--back"
                onclick="window.location.href='<?= base_url('/') ?>'">
                    Kembali
             </button>
        </form>

        <p>Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></p>
    </div>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <strong>Jastip-in</strong>
        <span class="footer__tag">Bersama Jastip-in, kantin sekolah jadi lebih praktis!</span>
        <span class="footer__copy">&copy; <?= date('Y') ?> Jastip-in. All rights reserved.</span>
    </div>
</footer>

</body>
</html>