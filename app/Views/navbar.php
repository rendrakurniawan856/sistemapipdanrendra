<?php
$menu = ['/' => 'Beranda', 'toko' => 'Toko', 'riwayat' => 'Riwayat', 'tentang' => 'Tentang'];
?>
<style>
.sj-bar{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:14px max(16px,3vw);background:#fff;border-bottom:1px solid #e8ebf2;position:sticky;top:0;z-index:100;font-family:Poppins,sans-serif;box-sizing:border-box}
.sj-bar *{box-sizing:border-box}
.sj-bar a{text-decoration:none;color:#0d2a6e;font-weight:600}
.sj-kiri,.sj-aksi{display:flex;align-items:center;gap:10px}
.sj-bar .sj-logo{font-size:1.8rem;font-weight:700}
.sj-tombol{background:none;border:0;font-size:1.8rem;color:#0d2a6e;cursor:pointer;padding:4px 8px}
.sj-aksi a,.sj-aksi span{padding:9px 22px;border:2px solid #0d2a6e;border-radius:30px;color:#0d2a6e;font-weight:600}
.sj-bar .sj-aksi a.penuh{background:#0d2a6e;color:#fff}
.sj-samping{position:fixed;top:0;left:0;width:min(280px,82vw);height:100vh;height:100dvh;overflow-y:auto;z-index:102;background:#fff;display:flex;flex-direction:column;gap:6px;padding:16px;box-shadow:4px 0 20px #0003;transform:translateX(-100%);visibility:hidden;transition:transform .25s,visibility .25s}
.sj-samping.buka{transform:none;visibility:visible}
.sj-samping .sj-tombol{align-self:flex-end}
.sj-bar .sj-samping a{padding:12px 18px;border-radius:12px}
.sj-bar .sj-samping a.aktif{background:#0d2a6e;color:#fff}
.sj-latar{display:none;position:fixed;inset:0;background:#0006;z-index:101}
.sj-samping.buka + .sj-latar{display:block}
@media (max-width:600px){
  .sj-bar{padding:10px}
  .sj-bar .sj-logo{font-size:1.1rem}
  .sj-aksi{gap:6px}
  .sj-aksi a,.sj-aksi span{padding:6px 12px;font-size:.85rem}
}
</style>

<div class="sj-bar">
    <div class="sj-kiri">
        <button type="button" class="sj-tombol sj-buka" aria-label="Buka menu" aria-expanded="false" aria-controls="sj-samping" onclick="sjMenu(true)">☰</button>
        <a class="sj-logo" href="<?= site_url('/') ?>">🛍️ SakuJajan</a>
    </div>

    <div class="sj-aksi">
        <?php if (session('logged_in')) : ?>
            <a href="<?= site_url('keranjang') ?>">🛒 <b id="hitung"><?= count(session()->get('cart') ?? []) ?></b></a>
        <?php endif ?>
        <?php if (session('logged_in')) : ?>
            <a href="<?= site_url('profil') ?>">Profil</a>
            <a class="penuh" href="<?= site_url('logout') ?>">Logout</a>
        <?php else : ?>
            <a href="<?= site_url('login') ?>">Login</a>
            <a class="penuh" href="<?= site_url('register') ?>">Daftar</a>
        <?php endif ?>
    </div>

    <div class="sj-samping" id="sj-samping" role="navigation" aria-label="Menu utama">
        <button type="button" class="sj-tombol" aria-label="Tutup menu" onclick="sjMenu(false)">✕</button>
        <?php foreach ($menu as $url => $label) : ?>
            <a href="<?= site_url($url) ?>" class="<?= url_is($url) ? 'aktif' : '' ?>"><?= $label ?></a>
        <?php endforeach ?>
    </div>
    <div class="sj-latar" onclick="sjMenu(false)"></div>
</div>

<script>
function sjMenu(buka) {
    document.getElementById('sj-samping').classList.toggle('buka', buka);
    document.querySelector('.sj-buka').setAttribute('aria-expanded', buka);
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') sjMenu(false); });
</script>
