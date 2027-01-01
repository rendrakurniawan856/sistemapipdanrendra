<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pesanan - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .toko { flex: 1; width: 100%; max-width: 1100px; padding: 48px 24px; }
        .pesanan{border:1px solid #e4eaf4;border-radius:16px;padding:18px;margin-bottom:16px;background:#fff}
        .pesanan header{display:flex;justify-content:space-between;gap:12px}.pesanan h2{margin:0;color:#0d2f6e;font-size:1.1rem}.status{padding:6px 12px;border-radius:20px;background:#dbe8fd;font-size:.85rem;font-weight:700}.status.dibatalkan{background:#fde4e4;color:#b42318}.status.selesai{background:#dcf5e6;color:#087a3d}.produk{display:flex;justify-content:space-between;border-top:1px solid #edf0f6;padding:10px 0}.pesanan footer{display:flex;justify-content:flex-end;align-items:center;gap:12px}.pesanan form button{border:1px solid #b42318;border-radius:20px;background:#fff;color:#b42318;padding:8px 16px;font:inherit;font-weight:700}.pesan{padding:12px;border-radius:12px;margin-bottom:16px;background:#dcf5e6;color:#087a3d}.pesan.error{background:#fde4e4;color:#b91c1c}.kosong{text-align:center;color:#687796;padding:60px}
    </style>
</head>
<body>

<?= view('navbar') ?>

<main class="toko container">
    <h1>Riwayat Pesanan</h1>
    <?php if (session('success')) : ?><div class="pesan"><?= esc(session('success')) ?></div><?php endif ?>
    <?php if (session('error')) : ?><div class="pesan error"><?= esc(session('error')) ?></div><?php endif ?>
    <?php if (empty($orders)) : ?>
        <div class="pesanan kosong">Belum ada pesanan.<br><a href="<?= site_url('toko') ?>">Mulai belanja</a></div>
    <?php else : ?>
        <?php foreach ($orders as $order) : ?>
            <article class="pesanan">
                <header>
                    <h2>Pesanan #<?= (int) $order['id'] ?></h2>
                    <span class="status <?= esc(str_replace(' ', '-', strtolower($order['status']))) ?>"><?= esc(ucfirst($order['status'])) ?></span>
                </header>
                <?php foreach ($order['items'] as $item) : ?>
                    <div class="produk"><span><?= esc($item['name']) ?> × <?= (int) $item['quantity'] ?></span><strong>Rp<?= number_format((float) $item['subtotal'], 0, ',', '.') ?></strong></div>
                <?php endforeach ?>
                <p>Lokasi: <?= esc($order['pickup_location'] === 'kelas' ? 'Kelas ' . ($order['class_location'] ?? '-') : 'Diambil di kantin') ?></p>
                <footer>
                    <strong>Total Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></strong>
                    <?php if ($order['status'] !== 'dibatalkan' && strtotime((string) $order['created_at']) >= time() - 30) : ?>
                        <form action="<?= site_url('pesanan/cancel/' . $order['id']) ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit">Batalkan (30 detik)</button>
                        </form>
                    <?php endif ?>
                </footer>
            </article>
        <?php endforeach ?>
    <?php endif ?>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <strong>SakuJajan</strong>
        <span class="footer__tag">Kantin sekolah jadi lebih praktis!</span>
        <span class="footer__copy">&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
    </div>
</footer>

</body>
</html>