<?php
$nama = (string) (session('nama_lengkap') ?: 'Pengguna');
// Data contoh: ganti dengan data pesanan dari database.
$statistik = [
    ['🛒', '#dbe8fd', 'Pesanan Aktif', '0', 'Pesanan sedang diproses'],
    ['✅', '#d8f3e3', 'Total Pesanan', '0', 'Sejak bergabung'],
    ['👛', '#e8e0fb', 'Total Pengeluaran', 'Rp 0', 'Belanjaan kamu'],
    ['⭐', '#fdf0d5', 'Saldo', 'Rp 0', 'Top Up Saldo →'],
];
$pesanan = [];
$menu = [['dashboard', '🏠', 'Dashboard'], ['toko', '🏪', 'Toko'], ['toko', '🛒', 'Keranjang'],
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
.stat{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px;margin:24px 0}
.kotak{background:#fff;border:1px solid #e8ebf2;border-radius:16px}
.stat .kotak{display:flex;gap:16px;align-items:center;min-height:112px;padding:20px}
.stat .kotak>div{min-width:0}
.stat .kotak label,.stat .kotak small{display:block}
.ikon{width:72px;height:72px;flex:none;border-radius:50%;display:grid;place-items:center;font-size:2rem}
.stat b{display:block;font-size:1.6rem}
.stat small{color:#59688f;line-height:1.4}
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
@media(max-width:1200px){.stat{grid-template-columns:repeat(2,minmax(0,1fr))}.bawah{grid-template-columns:1fr}.promo{min-height:260px}}
@media(max-width:800px){
  body{display:block}
  .buka{display:block;background:none;border:0;font-size:1.8rem;color:#0d2a6e;padding:10px 16px}
  aside{display:none;width:100%;height:auto;position:static}aside.tampil{display:block}
  main{padding:16px}.atas{align-items:flex-start}.atas>div:last-child b{display:none}
  h1{font-size:1.8rem}.hero{min-height:220px}.hero div{padding:24px}.hero img{display:none}
  .stat{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:16px 0}
  .stat .kotak{gap:10px;padding:14px}.ikon{width:58px;height:58px;font-size:1.5rem}.stat b{font-size:1.35rem}
  .judul{padding:16px}.judul a{font-size:.82rem}
  .promo{min-height:220px;padding:28px 24px}
  .baris{grid-template-columns:60px 1fr auto;padding:10px}.baris img{width:60px}.baris .waktu{display:none}
}
@media(max-width:520px){
  .stat{grid-template-columns:1fr}
  .stat .kotak{min-height:96px}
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
    <section class="stat">
        <?php foreach ($statistik as [$ikon, $warna, $label, $nilai, $ket]) : ?>
            <div class="kotak"><span class="ikon" style="background:<?= $warna ?>"><?= $ikon ?></span><div><?= $label ?><b><?= $nilai ?></b><small><?= $ket ?></small></div></div>
        <?php endforeach ?>
    </section>
    <section class="bawah">
        <div class="kotak">
            <div class="judul"><span>🛒 Pesanan Terbaru</span><a href="<?= site_url('riwayat') ?>">Lihat Semua →</a></div>
            <?php if ($pesanan === []) : ?>
                <div class="pesanan-kosong">Belum ada pesanan terbaru.</div>
            <?php endif ?>
            <?php foreach ($pesanan as [$img, $produk, $info, $kelas, $status, $tgl, $jam]) : ?>
                <div class="baris">
                    <img src="<?= base_url("assets/dashboard/$img.jpg") ?>" alt="">
                    <div><b><?= $produk ?></b><br><?= $info ?></div>
                    <span class="status <?= $kelas ?>"><?= $status ?></span>
                    <div class="waktu"><?= $tgl ?><br><?= $jam ?></div>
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
