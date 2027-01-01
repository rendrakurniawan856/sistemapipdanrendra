<?php
$inisial = mb_strtoupper(mb_substr($user['nama_lengkap'], 0, 1));
$nilai = static fn ($k) => esc(old($k) ?? ($user[$k] ?? ''), 'attr');
$menu = [['dashboard', '🏠', 'Dashboard'], ['toko', '🏪', 'Toko'], ['keranjang', '🛒', 'Keranjang'],
         ['riwayat', '🕒', 'Riwayat Pesanan'], ['profil', '👤', 'Profil'], ['tentang', '❓', 'Bantuan']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Profil - SakuJajan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,sans-serif;color:#0d2a6e;background:#f8faff;display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}
input,select,button{font:inherit;color:inherit}
aside{width:270px;flex:none;background:#fff;border-right:1px solid #e8ebf2;padding:32px 20px}
.logo{display:block;font-size:1.7rem;font-weight:700;margin-bottom:30px}
nav a{display:flex;gap:16px;padding:13px 18px;border-radius:18px;font-weight:500}
nav a.aktif{background:#dbe8fd;font-weight:600}
.keluar{display:block;text-align:center;border:2px solid #0d2a6e;border-radius:30px;padding:11px;margin:24px 0;font-weight:600}
.promo{background:#dbe8fd;border-radius:16px;padding:18px;font-size:.85rem}
.promo img{width:100%;border-radius:10px}
main{flex:1;min-width:0;padding:24px 28px}
h1{margin:0;font-size:2rem}
.tata{display:grid;grid-template-columns:minmax(280px,1fr) 1.7fr;gap:24px;align-items:start;margin-top:20px}
.kotak{background:#fff;border:1px solid #e8ebf2;border-radius:18px;padding:24px;margin-bottom:22px;overflow:hidden}
.kartu{text-align:center}
.sampul{height:150px;margin:-24px -24px 0;background:linear-gradient(135deg,#3f7fe0,#a8c8ff)}
.foto{width:150px;height:150px;margin:-75px auto 8px;border-radius:50%;border:6px solid #fff;background:#0d2a6e;color:#fff;display:grid;place-items:center;font-size:3.5rem;font-weight:700}
.label{display:inline-block;background:#dbe8fd;border-radius:20px;padding:4px 18px;font-weight:600}
dl{text-align:left;border-top:1px solid #e8ebf2;padding-top:6px}
dt{font-size:.8rem;color:#59688f;margin-top:14px}dd{margin:0;font-weight:600;overflow-wrap:anywhere}
.stat{display:flex;text-align:center}.stat div{flex:1;font-size:.8rem}.stat b{display:block;font-size:1.5rem}
h2{margin:0;font-size:1.25rem}
h2+p{margin:2px 0 18px;padding-bottom:16px;border-bottom:1px solid #e8ebf2;color:#59688f;font-size:.9rem}
.baris{display:grid;grid-template-columns:200px 1fr;gap:10px;align-items:center;margin-bottom:14px}
.isian{display:flex;border:1px solid #dfe4ef;border-radius:12px}
.isian input,.isian select{flex:1;min-width:0;border:0;background:none;padding:12px 16px}
.isian button{border:0;background:none;padding:0 14px;cursor:pointer}
.simpan{display:block;margin-left:auto;background:#0d2a6e;color:#fff;border:0;border-radius:30px;padding:12px 34px;font-weight:600;cursor:pointer}
.pesan{padding:12px 18px;border-radius:12px;margin-top:14px;background:#dcf5e6;color:#087a3d}
.pesan.salah{background:#fde4e4;color:#b91c1c}
.buka{display:none}
@media(max-width:1100px){.tata{grid-template-columns:1fr}}
@media(max-width:800px){
  body{display:block}
  .buka{display:block;background:none;border:0;font-size:1.8rem;padding:10px 16px}
  aside{display:none;width:100%}aside.tampil{display:block}
  main{padding:16px}.baris{grid-template-columns:1fr;gap:4px}
}
</style>
</head>
<body>
<button type="button" class="buka" aria-label="Buka menu" onclick="document.querySelector('aside').classList.toggle('tampil')">☰</button>
<aside>
    <a class="logo" href="<?= site_url('/') ?>">🛍️ SakuJajan</a>
    <nav>
        <?php foreach ($menu as [$url, $ikon, $label]) : ?>
            <a href="<?= site_url($url) ?>" class="<?= $label === 'Profil' ? 'aktif' : '' ?>"><span><?= $ikon ?></span><?= $label ?></a>
        <?php endforeach ?>
    </nav>
    <a class="keluar" href="<?= site_url('logout') ?>">Keluar</a>
    <div class="promo"><b>Belanja Jajan Lebih Mudah!</b><p>Pesan makanan dan minuman favoritmu di kantin sekolah.</p><img src="<?= base_url('assets/profil/promo.jpg') ?>" alt=""></div>
</aside>
<main>
    <h1>Profil Saya</h1>
    <span>Kelola informasi akun kamu di SakuJajan.</span>
    <?php if (session('success')) : ?><div class="pesan" role="status"><?= esc(session('success')) ?></div><?php endif ?>
    <?php if (session('error')) : ?><div class="pesan salah" role="alert"><?= esc(session('error')) ?></div><?php endif ?>
    <div class="tata">
        <div>
            <section class="kotak kartu">
                <div class="sampul"></div>
                <div class="foto"><?= esc($inisial) ?></div>
                <h2><?= esc($user['nama_lengkap']) ?></h2>
                <span class="label"><?= esc(ucfirst($user['role'])) ?></span>
                <dl>
                    <dt>✉️ Email</dt><dd><?= esc($user['email'] ?? '-') ?></dd>
                    <dt>📞 No. Telepon</dt><dd><?= esc($user['no_hp'] ?? $user['no_telepon'] ?? '-') ?></dd>
                    <dt>📅 Bergabung Sejak</dt><dd><?= empty($user['created_at']) ? '-' : date('d-m-Y', strtotime($user['created_at'])) ?></dd>
                </dl>
            </section>
            <section class="kotak stat">
                <div>🛍️<b><?= (int) ($totalOrders ?? 0) ?></b>Total Pesanan</div><div>✅<b><?= (int) ($doneOrders ?? 0) ?></b>Selesai</div><div>🕒<b><?= (int) ($activeOrders ?? 0) ?></b>Dalam Proses</div>
            </section>
        </div>
        <div>
            <form class="kotak" method="post" action="<?= site_url('profil/update') ?>">
                <?= csrf_field() ?>
                <h2>👤 Edit Profil</h2><p>Perbarui informasi pribadi kamu.</p>
                <?php foreach (['nama_lengkap' => ['Nama Lengkap', 'text'], 'email' => ['Email', 'email'], 'no_hp' => ['No. Telepon', 'tel']] as $k => [$label, $tipe]) : ?>
                    <div class="baris"><label for="<?= $k ?>"><?= $label ?></label><span class="isian"><input id="<?= $k ?>" name="<?= $k ?>" type="<?= $tipe ?>" value="<?= $nilai($k) ?>"></span></div>
                <?php endforeach ?>
                <div class="baris"><label for="kelas">Kelas</label><span class="isian"><select id="kelas" name="kelas">
                    <option value="">Pilih kelas</option>
                    <?php foreach ($daftarKelas as $kelas) : ?>
                        <option <?= (old('kelas') ?? ($user['kelas'] ?? '')) === $kelas ? 'selected' : '' ?>><?= $kelas ?></option>
                    <?php endforeach ?>
                </select></span></div>
                <button class="simpan">Simpan Perubahan</button>
            </form>
            <form class="kotak" method="post" action="<?= site_url('profil/password') ?>">
                <?= csrf_field() ?>
                <h2>🔒 Ubah Password</h2><p>Ganti password akun kamu secara berkala.</p>
                <?php foreach (['password_lama' => 'Password Lama', 'password_baru' => 'Password Baru', 'password_confirm' => 'Konfirmasi Password'] as $k => $label) : ?>
                    <div class="baris"><label for="<?= $k ?>"><?= $label ?></label><span class="isian"><input id="<?= $k ?>" name="<?= $k ?>" type="password" required>
                        <button type="button" aria-label="Tampilkan password" onclick="const i=this.previousElementSibling;i.type=i.type==='password'?'text':'password'">👁️</button></span></div>
                <?php endforeach ?>
                <button class="simpan">Ubah Password</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
