<?php
$nama = (string) (session('nama_lengkap') ?: 'Pengguna');
$pesanan = [];
$produkTersedia = $produkTersedia ?? [];
$menu = [['dashboard', '🏠', 'Dashboard'], ['toko', '🏪', 'Toko'], ['keranjang', '🛒', 'Keranjang'],
         ['riwayat', '🕒', 'Riwayat Pesanan'], ['profil', '👤', 'Profil'], ['tentang', '❓', 'Bantuan']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - SakuJajan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,sans-serif;color:#0d2a6e;background:#fafbff;display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}
aside{width:260px;flex:none;background:#fff;border-right:1px solid #e8ebf2;padding:36px 22px;position:sticky;top:0;height:100vh}
.logo{font-size:1.7rem;font-weight:700;display:block;margin-bottom:36px}
aside nav a{display:flex;gap:16px;padding:14px 18px;border-radius:18px;margin-bottom:6px;font-weight:500}
aside nav a.aktif{background:#dbe8fd;font-weight:600}
.keluar{display:block;text-align:center;border:2px solid #0d2a6e;border-radius:30px;padding:12px;margin-top:28px;font-weight:600}
main{flex:1;min-width:0;max-width:1500px;margin:0 auto;padding:28px 30px}
.atas{display:flex;justify-content:space-between;align-items:center;gap:12px}
h1{margin:0;font-size:2.3rem}
.atas p{margin:6px 0 0;color:#59688f}
.atas>div:last-child{display:flex;align-items:center;white-space:nowrap}
.avatar{display:inline-grid;place-items:center;width:46px;height:46px;border-radius:50%;background:#0d2a6e;color:#fff;margin-right:10px;flex:none}
.hero{display:flex;background:#d6e4fd;border-radius:20px;overflow:hidden;min-height:260px}
.hero div{padding:34px;flex:1;align-self:center;min-width:0}
.hero h2{margin:0;font-size:clamp(1.3rem,2.4vw,2.4rem);line-height:1.35}
.hero h2 small{display:block;font-size:.7em}
.hero img{width:45%;object-fit:cover}
.btn{display:inline-block;background:#0d2a6e;color:#fff;border-radius:30px;padding:10px 24px;font-weight:600}
.kotak{background:#fff;border:1px solid #e8ebf2;border-radius:16px}
.produk-terbaru{margin:0 0 24px;overflow:hidden}
.produk-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;padding:18px}
.produk-item{min-width:0;overflow:hidden;border:1px solid #e8ebf2;border-radius:14px;background:#fff}
.produk-item img{display:block;width:100%;height:150px;object-fit:cover;background:#eef4ff}
.produk-item__isi{padding:12px}
.produk-item__kategori{color:#59688f;font-size:.75rem;font-weight:600}
.produk-item h3{margin:5px 0;color:#0d2a6e;font-size:1rem}
.produk-item p{margin:0 0 8px;color:#59688f;font-size:.8rem}
.produk-item__bawah{display:flex;justify-content:space-between;gap:8px;color:#16449e;font-weight:700}
.produk-item__stok{color:#59688f;font-size:.75rem;font-weight:500}
.produk-belum-ada{padding:28px 20px;text-align:center;color:#59688f;border-top:1px solid #e8ebf2}
.bawah{display:grid;grid-template-columns:minmax(0,1.7fr) minmax(260px,1fr);gap:20px}
.judul{display:flex;justify-content:space-between;padding:18px 24px;font-weight:600}
.baris{display:grid;grid-template-columns:80px 1fr auto 100px;gap:18px;align-items:center;padding:10px 24px;border-top:1px solid #e8ebf2;font-size:.9rem}
.baris img{width:80px;border-radius:10px}
.pesanan-kosong{min-height:180px;padding:32px 24px;display:grid;place-items:center;text-align:center;color:#59688f;border-top:1px solid #e8ebf2}
.status{border-radius:20px;padding:6px 16px;font-weight:600;font-size:.8rem}
.selesai{background:#dcf5e6;color:#087a3d}.proses{background:#dbe8fd}.tunggu{background:#ffeadf;color:#d9560b}
.promo{min-height:230px;background:#0d2f7a url('<?= base_url('assets/dashboard/tas.jpg') ?>') right bottom/auto 100% no-repeat;border-radius:16px;color:#fff;padding:36px 30px}
.promo h2{margin:0;max-width:60%}
.promo p{max-width:55%}
.promo .btn{background:#fff;color:#0d2a6e}
.buka{display:none}
@media(max-width:1200px){.produk-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.bawah{grid-template-columns:1fr}.promo{min-height:260px}}
@media(max-width:800px){
  body{display:block}
  .buka{display:block;background:none;border:0;font-size:1.8rem;color:#0d2a6e;padding:10px 16px}
  aside{display:none;width:100%;height:auto;position:static}aside.tampil{display:block}
  main{padding:16px}.atas{align-items:flex-start}.atas>div:last-child b{display:none}
  h1{font-size:1.8rem}.hero{min-height:220px}.hero div{padding:24px}.hero img{display:none}
  .produk-grid{grid-template-columns:repeat(2,minmax(0,1fr));padding:12px;gap:10px}
  .produk-item img{height:130px}
  .judul{padding:16px}.judul a{font-size:.82rem}
  .promo{min-height:220px;padding:28px 24px}
  .baris{grid-template-columns:60px 1fr auto;padding:10px}.baris img{width:60px}.baris .waktu{display:none}
}
@media(max-width:520px){
  .promo{background-size:auto 85%}
  .promo h2,.promo p{max-width:70%}
}
</style>
</head>
<body>
<button type="button" class="buka" aria-label="Buka menu" onclick="document.querySelector('aside').classList.toggle('tampil')">☰</button>
<aside>
    <a class="logo" href="<?= site_url('/') ?>">🛍️ SakuJajan</a>
    <nav>
        <?php foreach ($menu as [$url, $ikon, $label]) : ?>
            <a href="<?= site_url($url) ?>" class="<?= $label === 'Dashboard' ? 'aktif' : '' ?>"><span><?= $ikon ?></span><?= $label ?></a>
        <?php endforeach ?>
    </nav>
    <a class="keluar" href="<?= site_url('logout') ?>">Keluar</a>
</aside>
<main>
    <div class="atas">
        <div><h1>Dashboard</h1><p>Selamat datang kembali, <?= esc(explode(' ', $nama)[0]) ?>! 👋</p></div>
        <div><span class="avatar"><?= esc(mb_strtoupper(mb_substr($nama, 0, 1))) ?></span><b><?= esc($nama) ?></b></div>
    </div>
    <section class="hero">
        <div>
            <h2><small>Belanja Jajan Favoritmu</small>Lebih Mudah di SakuJajan!</h2>
            <p>Pesan sekarang, nikmati kepraktisannya ✨</p>
            <a class="btn" href="<?= site_url('toko') ?>">Mulai Belanja →</a>
        </div>
        <img src="<?= base_url('assets/dashboard/hero.jpg') ?>" alt="Minuman, burger, dan keripik">
    </section>
        <section class="kotak produk-terbaru" aria-labelledby="produk-terbaru-title">
            <div class="judul">
                <span id="produk-terbaru-title">🍽️ Produk Terbaru</span>
                <a href="<?= site_url('toko') ?>">Lihat Semua →</a>
            </div>
            <?php if ($produkTersedia !== []) : ?>
                <div class="produk-grid">
                    <?php foreach ($produkTersedia as $produk) : ?>
                        <article class="produk-item">
                            <img src="<?= esc(base_url($produk['image']), 'attr') ?>" alt="<?= esc($produk['name'], 'attr') ?>">
                            <div class="produk-item__isi">
                                <span class="produk-item__kategori"><?= esc($produk['category']) ?></span>
                                <h3><?= esc($produk['name']) ?></h3>
                                <p><?= esc((string) ($produk['description'] ?? '')) ?></p>
                                <div class="produk-item__bawah">
                                    <span>Rp<?= number_format((float) $produk['price'], 0, ',', '.') ?></span>
                                    <span class="produk-item__stok">Stok <?= number_format((int) $produk['stock'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach ?>
                </div>
            <?php else : ?>
                <div class="produk-belum-ada">Belum ada produk yang tersedia. Produk akan tampil setelah produk dan toko penjual disetujui admin.</div>
            <?php endif ?>
        </section>
    <section class="bawah">
        <div class="kotak">
            <div class="judul"><span>🛒 Pesanan Terbaru</span><a href="<?= site_url('riwayat') ?>">Lihat Semua →</a></div>
            <?php if ($pesanan === []) : ?>
                <div class="pesanan-kosong">Belum ada pesanan terbaru.</div>
            <?php endif ?>
            <?php foreach ($pesanan as $pesananItem) : ?>
                <?php $namaProduk = implode(', ', array_column($pesananItem['items'], 'name')); ?>
                <div class="baris">
                    <img src="<?= esc(base_url('assets/dashboard/hero.jpg'), 'attr') ?>" alt="">
                    <div><b><?= esc($namaProduk) ?></b><br>Pesanan #<?= (int) $pesananItem['id'] ?></div>
                    <span class="status <?= $pesananItem['status'] === 'dibatalkan' ? 'tunggu' : 'proses' ?>"><?= esc(ucfirst($pesananItem['status'])) ?></span>
                    <div class="waktu"><?= date('d-m-Y', strtotime($pesananItem['created_at'])) ?><br><?= date('H:i', strtotime($pesananItem['created_at'])) ?></div>
                </div>
            <?php endforeach ?>
        </div>
        <div class="promo">
            <h2>Terus Belanja di SakuJajan!</h2>
            <p>Dapatkan pengalaman belanja yang lebih seru bersama kami.</p>
            <a class="btn" href="<?= site_url('toko') ?>">Ke Toko →</a>
        </div>
    </section>
</main>
</body>
</html>
