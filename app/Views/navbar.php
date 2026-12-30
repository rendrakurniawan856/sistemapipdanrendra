<?php
$menu = ['/' => 'Beranda', 'toko' => 'Toko', 'riwayat' => 'Riwayat', 'tentang' => 'Tentang'];
?>
<style>
.sj-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;padding:16px max(16px,12vw);background:#fff;border-bottom:1px solid #e8ebf2;position:sticky;top:0;z-index:100;font-family:Poppins,sans-serif;box-sizing:border-box}
.sj-bar *{box-sizing:border-box}
.sj-bar a{text-decoration:none;color:#0d2a6e;font-weight:600}
.sj-bar .sj-logo{font-size:2rem;font-weight:700}
.sj-tombol-menu{display:none;background:none;border:0;font-size:1.8rem;color:#0d2a6e;cursor:pointer;padding:4px 8px}
.sj-isi{display:flex;flex:1;align-items:center;justify-content:space-between;margin-left:32px}
.sj-menu{display:flex;gap:8px;margin:0 auto}
.sj-aksi{display:flex;gap:14px;align-items:center}
.sj-menu a,.sj-aksi a,.sj-aksi span{padding:10px 22px;border-radius:30px}
.sj-bar .sj-menu a.aktif,.sj-bar .sj-aksi a.penuh{background:#0d2a6e;color:#fff}
.sj-aksi a,.sj-aksi span{border:2px solid #0d2a6e}
.sj-aksi span{color:#0d2a6e;font-weight:600}
.sj-tutup,.sj-latar{display:none}
@media (max-width:900px){
  .sj-bar{padding:12px 16px}
  .sj-bar .sj-logo{font-size:1.4rem}
  .sj-tombol-menu{display:block}
  .sj-isi{position:fixed;top:0;right:0;width:min(280px,82vw);height:100vh;height:100dvh;overflow-y:auto;z-index:102;background:#fff;flex:none;flex-direction:column;align-items:stretch;justify-content:flex-start;gap:20px;margin:0;padding:16px;box-shadow:-4px 0 20px #0003;transform:translateX(100%);visibility:hidden;transition:transform .25s,visibility .25s}
  .sj-isi.buka{transform:none;visibility:visible}
  .sj-tutup{display:block;align-self:flex-end;background:none;border:0;font-size:1.6rem;color:#0d2a6e;cursor:pointer}
  .sj-isi.buka + .sj-latar{display:block;position:fixed;inset:0;background:#0006;z-index:101}
  .sj-menu{flex-direction:column;gap:4px;margin:0}
  .sj-menu a{border-radius:12px;padding:12px 16px}
  .sj-aksi{flex-direction:column;align-items:stretch}
  .sj-aksi a,.sj-aksi span{text-align:center}
}
</style>

<div class="sj-bar" role="navigation" aria-label="Menu utama">
    <a class="sj-logo" href="<?= site_url('/') ?>">🛍️ SakuJajan</a>
    <button type="button" class="sj-tombol-menu" aria-label="Buka menu" aria-expanded="false" aria-controls="sj-isi"
        onclick="sjMenu(true)">☰</button>

    <div class="sj-isi" id="sj-isi">
        <button type="button" class="sj-tutup" aria-label="Tutup menu" onclick="sjMenu(false)">✕</button>
        <div class="sj-menu">
            <?php foreach ($menu as $url => $label) : ?>
                <a href="<?= site_url($url) ?>" class="<?= url_is($url) ? 'aktif' : '' ?>"><?= $label ?></a>
            <?php endforeach ?>
        </div>
        <div class="sj-aksi">
            <?php if (url_is('toko')) : ?>
                <span>🛒 <b id="hitung">0</b></span>
            <?php endif ?>
            <?php if (session('logged_in')) : ?>
                <a href="<?= site_url('dashboard') ?>">Profil</a>
                <a class="penuh" href="<?= site_url('logout') ?>">Logout</a>
            <?php else : ?>
                <a href="<?= site_url('login') ?>">Login</a>
                <a class="penuh" href="<?= site_url('register') ?>">Daftar</a>
            <?php endif ?>
        </div>
    </div>
    <div class="sj-latar" onclick="sjMenu(false)"></div>
</div>

<script>
function sjMenu(buka) {
    document.getElementById('sj-isi').classList.toggle('buka', buka);
    document.querySelector('.sj-tombol-menu').setAttribute('aria-expanded', buka);
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') sjMenu(false); });
</script>