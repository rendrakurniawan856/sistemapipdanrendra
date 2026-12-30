<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya - Jastip-in</title>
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
                        <input type="search" placeholder="Cari ID pesanan atau nama produk..." disabled>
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
                        <tr>
                            <td colspan="8">
                                <div class="seller-list-empty">
                                    <svg viewBox="0 0 80 80" aria-hidden="true"><path d="M12 14h38l12 12v40H12V14Zm38 0v14h12M22 35h29M22 44h23M22 53h18"/><circle cx="54" cy="55" r="12"/><path d="m63 64 8 8"/></svg>
                                    <strong>Belum ada pesanan.</strong>
                                    <span>Pesanan yang masuk akan ditampilkan di sini.</span>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>

        <footer class="seller-footer">
            <span>© <?= date('Y') ?> Jastip-in. All rights reserved.</span>
            <span>Penjual | <a href="<?= site_url('/') ?>">Jastip-in</a></span>
        </footer>
    </div>
</div>
</body>
</html>
