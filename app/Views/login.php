<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Jastip-in</title>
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

<?= view('navbar') ?>

<main class="login">
    <div class="login__box">
        <h1>Login</h1>
        <p>Masuk untuk memesan di kantin sekolah.</p>

        <?php if (session('success')) : ?>
            <p class="login__msg" style="color:#15803d"><?= esc(session('success')) ?></p>
        <?php endif; ?>
        <?php if (session('error')) : ?>
            <p class="login__msg" style="color:#b91c1c" role="alert"><?= esc(session('error')) ?></p>
        <?php endif; ?>

        <form action="<?= site_url('login/process') ?>" method="post">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input id="username" name="username" value="<?= esc(old('username'), 'attr') ?>" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            <p>
    <label style="display:flex;gap:8px;align-items:center;font-weight:400">
        <input type="checkbox" style="width:auto"
               onclick="this.form.querySelectorAll('[name^=password]').forEach(i => i.type = this.checked ? 'text' : 'password')">
        Tampilkan sandi
    </label>
</p>
            <button type="submit" class="btn btn--solid btn--lg">Login</button>
            <button type="button" class="btn btn--solid btn--lg btn--back"
                 onclick="window.location.href='<?= base_url('/') ?>'">
                    Kembali
             </button>
        </form>

        <p>Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a></p>
    </div>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <strong>SakuJajan</strong>
        <span class="footer__tag">Bersama SakuJajan, kantin sekolah jadi lebih praktis!</span>
        <span class="footer__copy">&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
    </div>
</footer>

</body>
</html>