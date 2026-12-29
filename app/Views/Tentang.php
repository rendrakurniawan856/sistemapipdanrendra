<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang - Jastip-in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .toko { flex: 1; width: 100%; padding-top: 48px; padding-bottom: 48px; }
    </style>
</head>
<body>

<header class="navbar">
    <div class="container navbar__inner">
        <a href="<?= site_url('/') ?>" class="brand" aria-label="SakuJaja Beranda">
            <svg class="brand__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V7a5 5 0 0 1 10 0v1h2.2a1 1 0 0 1 1 1.1l-1.1 11a1 1 0 0 1-1 .9H5.9a1 1 0 0 1-1-.9l-1.1-11a1 1 0 0 1 1-1.1H7Zm2 0h6V7a3 3 0 0 0-6 0v1Z"/></svg>
            <span>SakuJajan</span>
        </a>

        <nav class="menu" aria-label="Menu utama">
            <a href="<?= site_url('/') ?>" class="menu__link">Beranda</a>
            <a href="<?= site_url('toko') ?>" class="menu__link">Toko</a>
            <a href="<?= site_url('riwayat') ?>" class="menu__link">Riwayat</a>
            <a href="<?= site_url('tentang') ?>" class="menu__link is-active">Tentang</a>
        </nav>

        <div class="auth">
            <a href="<?= site_url('login') ?>" class="btn btn--outline">Login</a>
            <a href="<?= site_url('register') ?>" class="btn btn--solid">Daftar</a>
        </div>
    </div>
</header>

<main class="toko container">
    <h1>Tentang Jastip-in</h1>
    <p>Jastip-in memudahkan warga sekolah memesan makanan dan barang di kantin.</p>
    <ul>
        <li><b>Beli Sekarang</b> hanya saat jam istirahat. Di luar itu, pilih <b>Pre-order</b>.</li>
        <li>Pesanan bisa dibatalkan dalam <b>30 detik</b> setelah dibuat.</li>
        <li>Pesanan diambil di kantin, atau diantar kurir ke kelas.</li>
    </ul>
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