<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/seller.css') ?>">
</head>
<body>
<div class="seller-layout">
    <?= $this->include('seller/_sidebar', ['activeMenu' => $activeMenu ?? 'orders', 'sellerName' => $sellerName ?? 'Penjual', 'sellerPhoto' => $sellerPhoto ?? null]) ?>

    <div class="seller-workspace">
        <header class="seller-topbar">
            <button class="seller-notification" type="button" aria-label="Notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                <span>0</span>
            </button>
        </header>

        <main class="seller-content">
            <div class="seller-heading">
                <h1>Pesanan Saya</h1>
                <p>Kelola pesanan Anda di sini!</p>
            </div>

            <section class="seller-card seller-list-card" aria-labelledby="seller-orders-title">
                <header>
                    <h2 id="seller-orders-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h2l2 11h10l3-8H7"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                        Daftar Pesanan
                    </h2>
                    <label class="seller-search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        <input id="seller-order-search" type="search" placeholder="Cari ID pesanan atau nama produk...">
                    </label>
                </header>
                <div class="seller-table-wrap">
                    <table class="seller-orders-table">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>ID Pesanan</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (! empty($orders)) : ?>
                            <?php foreach ($orders as $index => $order) : ?>
                                <?php $names = implode(', ', array_column($order['items'], 'name')); ?>
                                <tr data-search="<?= esc(strtolower('#' . $order['id'] . ' ' . $names . ' ' . $order['buyer_name']), 'attr') ?>">
                                    <td><?= $index + 1 ?></td>
                                    <td>#<?= (int) $order['id'] ?></td>
                                    <td><?= esc($names) ?></td>
                                    <td><?= array_sum(array_column($order['items'], 'quantity')) ?></td>
                                    <td>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                                    <td><span class="seller-approval is-pending"><?= esc(ucfirst($order['status'])) ?></span></td>
                                    <td><?= date('d-m-Y H:i', strtotime($order['created_at'])) ?></td>
                                    <td>
                                        <?php if ($order['status'] !== 'dibatalkan') : ?>
                                        <form action="<?= site_url('seller/orders/' . $order['id'] . '/status') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <select name="status" onchange="this.form.submit()">
                                                <?php foreach (['diproses', 'siap diambil', 'selesai', 'dibatalkan'] as $status) : ?>
                                                    <option value="<?= esc($status) ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= esc(ucfirst($status)) ?></option>
                                                <?php endforeach ?>
                                            </select>
                                        </form>
                                        <?php else : ?>- <?php endif ?>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr><td colspan="8"><div class="seller-list-empty"><strong>Belum ada pesanan.</strong><span>Pesanan yang masuk akan ditampilkan di sini.</span></div></td></tr>
                        <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

        <footer class="seller-footer">
            <span>© <?= date('Y') ?> SakuJajan. All rights reserved.</span>
            <span>Penjual | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
        </footer>
    </div>
</div>
<script>
document.getElementById('seller-order-search').addEventListener('input', function () {
    const keyword = this.value.trim().toLowerCase();
    document.querySelectorAll('.seller-orders-table tbody tr[data-search]').forEach(function (row) {
        row.hidden = !row.dataset.search.includes(keyword);
    });
});
</script>
</body>
</html>
