<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body{display:flex;flex-direction:column;min-height:100vh}.keranjang{flex:1;max-width:1200px;width:100%;margin:0 auto;padding:36px 24px}.keranjang h1{color:#0d2f6e}.layout{display:grid;grid-template-columns:minmax(0,1.7fr) 360px;gap:24px}.kotak{background:#fff;border:1px solid #e4eaf4;border-radius:18px;padding:20px}.pesan{padding:12px;border-radius:12px;margin-bottom:16px;background:#dcf5e6;color:#087a3d}.pesan.error{background:#fde4e4;color:#b91c1c}.item{display:grid;grid-template-columns:90px 1fr auto;gap:14px;align-items:center;border-bottom:1px solid #edf0f6;padding:14px 0}.item:last-child{border-bottom:0}.item img{width:90px;height:90px;border-radius:12px;object-fit:cover}.item h3{margin:0 0 4px;color:#0d2f6e}.item p{margin:0;color:#687796}.item form{display:flex;align-items:center;gap:8px}.item input{width:70px;height:40px;border:1px solid #dfe7f5;border-radius:10px;text-align:center}.item button,.hapus{border:0;background:none;color:#b42318;font-weight:700;cursor:pointer}.ringkas div{display:flex;justify-content:space-between;margin:12px 0}.ringkas strong{font-size:1.25rem}.ringkas label{display:block;margin:16px 0 6px;font-weight:600}.ringkas input,.ringkas select{width:100%;height:44px;border:1px solid #dfe7f5;border-radius:10px;padding:0 12px;font:inherit}.checkout{width:100%;height:48px;border:0;border-radius:24px;background:#0d2f6e;color:#fff;font:inherit;font-weight:700;cursor:pointer}.kosong{text-align:center;padding:70px 20px;color:#687796}.kosong a{display:inline-block;margin-top:14px}
        @media(max-width:900px){.layout{grid-template-columns:1fr}.item{grid-template-columns:70px 1fr}.item img{width:70px;height:70px}.item form{grid-column:2}}
    </style>
</head>
<body>
<?= view('navbar') ?>
<main class="keranjang">
    <h1>Keranjang Belanja</h1>
    <?php if (session('success')) : ?><div class="pesan"><?= esc(session('success')) ?></div><?php endif ?>
    <?php if (session('error')) : ?><div class="pesan error"><?= esc(session('error')) ?></div><?php endif ?>
    <?php if (empty($cart)) : ?>
        <div class="kotak kosong"><strong>Keranjang kamu masih kosong.</strong><br><a href="<?= site_url('toko') ?>">Mulai belanja</a></div>
    <?php else : ?>
    <div class="layout">
        <form class="kotak" action="<?= site_url('keranjang/update') ?>" method="post">
            <?= csrf_field() ?>
            <?php $total = 0 ?>
            <?php foreach ($cart as $item) : ?>
                <?php $subtotal = (float) $item['price'] * (int) $item['quantity']; $total += $subtotal ?>
                <article class="item">
                    <img src="<?= esc(base_url($item['image']), 'attr') ?>" alt="<?= esc($item['name'], 'attr') ?>">
                    <div><h3><?= esc($item['name']) ?></h3><p>Rp<?= number_format((float) $item['price'], 0, ',', '.') ?></p></div>
                    <div>
                        <input type="number" name="quantity[<?= (int) $item['id'] ?>]" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>" aria-label="Jumlah <?= esc($item['name'], 'attr') ?>">
                        <button type="submit" name="update">Perbarui</button>
                        <a class="hapus" href="<?= site_url('keranjang/remove/' . $item['id']) ?>" onclick="return confirm('Hapus produk ini dari keranjang?')">Hapus</a>
                    </div>
                </article>
            <?php endforeach ?>
        </form>
        <form class="kotak ringkas" action="<?= site_url('pesanan/checkout') ?>" method="post">
            <?= csrf_field() ?>
            <h2>Ringkasan Pesanan</h2>
            <div><span><?= count($cart) ?> Produk</span><strong>Rp<?= number_format($total, 0, ',', '.') ?></strong></div>
            <label for="pickup_location">Lokasi pengambilan</label>
            <select id="pickup_location" name="pickup_location" onchange="document.getElementById('kelas').hidden=this.value!=='kelas'">
                <option value="kantin">Diambil di kantin</option>
                <option value="kelas">Diantar ke kelas</option>
            </select>
            <label id="kelas" for="class_location" hidden>Kelas / lokasi</label>
            <input id="class_location" name="class_location" type="text" placeholder="Contoh: XI RPL 1" hidden>
            <button class="checkout" type="submit" style="margin-top:18px">Buat Pesanan</button>
        </form>
    </div>
    <?php endif ?>
</main>
<footer class="footer"><div class="container footer__inner"><strong>SakuJajan</strong><span class="footer__copy">&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span></div></footer>
</body>
</html>
