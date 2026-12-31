<?php
$fitur = [
    ['⚡', 'Praktis & Cepat', 'Pesan dengan mudah, tanpa ribet.'],
    ['🛡️', 'Aman & Terpercaya', 'Transaksi aman dengan sistem yang terpercaya.'],
    ['👥', 'Untuk Semua Siswa', 'Nikmati layanan SakuJajan untuk seluruh warga sekolah.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tentang - SakuJajan</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
<style>
:root{--biru:#0d2f6e;--muda:#d6e4fd;--garis:#e8ebf2}
*{box-sizing:border-box}
body{margin:0;font-family:Poppins,sans-serif;color:var(--biru);background:#fff}
a{text-decoration:none;color:var(--biru)}
header{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;padding:18px max(16px,11vw);border-bottom:1px solid var(--garis)}
.logo{font-size:2rem;font-weight:700}
nav{display:flex;gap:8px}
nav a,.tombol{display:inline-block;padding:10px 24px;border-radius:30px;font-weight:600}
nav a.aktif,.penuh{background:var(--biru);color:#fff}
.tombol{border:2px solid var(--biru)}
main{max-width:1760px;margin:auto;padding:24px 4.5% 56px}
.hero{display:grid;grid-template-columns:1fr 1fr;gap:30px;align-items:center}
.label{display:inline-block;background:var(--muda);border-radius:14px;padding:8px 18px;font-weight:600}
h1{font-size:clamp(2.2rem,4vw,3.8rem);margin:14px 0}
.hero p{font-size:1.15rem;line-height:1.7}
.hero ul{list-style:none;padding:0;font-size:1.1rem}
.hero li{position:relative;padding-left:44px;margin:12px 0}
.hero li::before{content:"✓";position:absolute;left:2px;top:2px;width:25px;height:25px;border-radius:50%;background:var(--biru);color:#fff;font-size:.85rem;display:grid;place-items:center}
.hero img{width:100%}
.fitur{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:26px;margin-top:40px}
.fitur article{display:flex;gap:30px;align-items:center;border:1px solid var(--garis);border-radius:22px;padding:28px 34px}
.ikon{flex:none;width:110px;height:110px;border-radius:50%;background:var(--muda);display:grid;place-items:center;font-size:2.8rem}
.fitur h2{font-size:1.4rem;margin:0 0 8px}
.fitur p{margin:0;line-height:1.7}
@media(max-width:900px){.hero{grid-template-columns:1fr}nav a{padding:8px 12px}.fitur{grid-template-columns:1fr}.ikon{width:72px;height:72px;font-size:1.8rem}}
</style>
</head>
<body>
<?= view('navbar') ?>
<main>
    <section class="hero">
        <div>
            <span class="label">Tentang Kami</span>
            <h1>Tentang SakuJajan</h1>
            <p>SakuJajan memudahkan warga sekolah memesan makanan dan barang di kantin dengan cara yang praktis, cepat, dan terpercaya.</p>
            <ul>
                <li><b>Beli Sekarang</b> hanya saat jam istirahat. Di luar itu, pilih <b>Pre-order</b>.</li>
                <li>Pesanan bisa dibatalkan dalam <b>30 detik</b> setelah dibuat.</li>
                <li>Pesanan diambil di kantin, atau diantar kurir ke kelas.</li>
            </ul>
        </div>
        <img src="<?= base_url('img/Cheeseburger, Fries, and Boba Feast.png') ?>" alt="Ilustrasi SakuJajan dengan minuman, burger, kentang goreng, dan keripik">
    </section>
    <section class="fitur">
        <?php foreach ($fitur as [$ikon, $judul, $teks]) : ?>
            <article>
                <span class="ikon" aria-hidden="true"><?= $ikon ?></span>
                <div><h2><?= esc($judul) ?></h2><p><?= esc($teks) ?></p></div>
            </article>
        <?php endforeach ?>
    </section>
</main>
</body>
</html>