<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat - Jastip-in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .toko { flex: 1; width: 100%; padding-top: 48px; padding-bottom: 48px; }
    </style>
</head>
<body>

<?= view('navbar') ?>

<main class="toko container">
    <h1>Riwayat</h1>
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