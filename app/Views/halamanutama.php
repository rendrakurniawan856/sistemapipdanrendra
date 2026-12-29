<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
</head>
<body>

<header class="navbar">
    <div class="container navbar__inner">
        <a href="<?= site_url('/') ?>" class="brand" aria-label="Jastip-in Beranda">
            <svg class="brand__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V7a5 5 0 0 1 10 0v1h2.2a1 1 0 0 1 1 1.1l-1.1 11a1 1 0 0 1-1 .9H5.9a1 1 0 0 1-1-.9l-1.1-11a1 1 0 0 1 1-1.1H7Zm2 0h6V7a3 3 0 0 0-6 0v1Z"/></svg>
            <span>SakuJajan</span>
        </a>

        <nav class="menu" aria-label="Menu utama">
           <a href="<?= site_url('/') ?>" class="menu__link is-active">Beranda</a>
           <a href="<?= site_url('toko') ?>" class="menu__link">Toko</a>
           <a href="<?= site_url('riwayat') ?>" class="menu__link">Riwayat</a>
           <a href="<?= site_url('tentang') ?>" class="menu__link">Tentang</a>
        </nav>

        <div class="auth">
            <a href="<?= site_url('login') ?>" class="btn btn--outline">Login</a>
            <a href="<?= site_url('register') ?>" class="btn btn--solid">Daftar</a>
        </div>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero__inner">
            <div class="hero__text">
                <h1>SakuJajan</h1>
                <p class="hero__lead">Pesan makanan dan barang di kantin sekolah dengan mudah!</p>
                <p class="hero__sub">Praktis, cepat, dan terpercaya untuk seluruh warga sekolah.</p>
                <a href="#daftar" class="btn btn--solid btn--lg">Mulai Sekarang &rarr;</a>
            </div>
        </div>
        <div class="hero__photo" role="img" aria-label="Suasana sekolah"></div>
    </section>

    <section class="info">
        <div class="container info__inner">
            <div class="steps">
                <h2 class="pill">Langkah-langkah Menggunakan SakuJajan</h2>
                <ol class="steps__list">
                    <li class="step">
                        <span class="step__no">1</span>
                        <strong>Daftar / Login</strong>
                        <span>Masuk ke akun Anda atau buat akun baru.</span>
                    </li>
                    <li class="step">
                        <span class="step__no">2</span>
                        <strong>Pilih Menu</strong>
                        <span>Cari makanan atau barang di toko kantin.</span>
                    </li>
                    <li class="step">
                        <span class="step__no">3</span>
                        <strong>Checkout</strong>
                        <span>Konfirmasi pesanan dan lakukan pembayaran.</span>
                    </li>
                    <li class="step">
                        <span class="step__no">4</span>
                        <strong>Ambil Pesanan</strong>
                        <span>Ambil di kantin</span>
                    </li>
                </ol>
            </div>

            <aside class="notes">
                <h2 class="pill">Yang Perlu Diketahui</h2>
                <ul>
                    <li><b>Beli Sekarang</b> hanya saat jam istirahat. Di luar itu, pilih <b>Pre-order</b>.</li>
                    <li>Pesanan bisa dibatalkan dalam <b>30 detik</b> setelah dibuat.</li>
                    <li>Lokasi ambil: <b>kantin</b> atau <b>kelas</b> (diantar kurir).</li>
                </ul>
            </aside>
        </div>
    </section>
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