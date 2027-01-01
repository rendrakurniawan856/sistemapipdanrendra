<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Penjual - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/seller.css') ?>">
</head>
<body>
<div class="seller-layout">
    <?= $this->include('seller/_sidebar', ['activeMenu' => $activeMenu ?? 'dashboard', 'sellerName' => $sellerName ?? 'Penjual', 'sellerPhoto' => $sellerPhoto ?? null]) ?>

    <div class="seller-workspace">
        <header class="seller-topbar">
            <button class="seller-notification" type="button" aria-label="Notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                <span>0</span>
            </button>
        </header>

        <main class="seller-dashboard">
            <div class="seller-heading">
                <h1>Dashboard Penjual</h1>
                <p>Kelola toko, produk, dan pesanan Anda dengan mudah!</p>
            </div>

            <section class="seller-grid" aria-label="Ringkasan penjual">
                <article class="seller-card seller-card--orders">
                    <header>
                        <h2>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h2l2 11h10l3-8H7"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
                            Pesanan Terbaru
                        </h2>
                        <a href="<?= site_url('seller/orders') ?>">Lihat Semua <span>→</span></a>
                    </header>
                    <div class="seller-table-wrap">
                        <table>
                            <thead><tr><th>ID Pesanan</th><th>Nama Pembeli</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead>
                            <tbody>
                            <?php if (! empty($orders)) : ?>
                                <?php foreach ($orders as $order) : ?>
                                    <tr>
                                        <td>#<?= (int) $order['id'] ?></td>
                                        <td><?= esc($order['buyer_name']) ?></td>
                                        <td>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                                        <td><?= esc(ucfirst($order['status'])) ?></td>
                                        <td><?= date('d-m-Y H:i', strtotime($order['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else : ?>
                            <tr><td colspan="5"><div class="seller-empty">
                                <svg viewBox="0 0 80 80" aria-hidden="true"><path d="M12 20h38l12 12v28H12V20Zm38 0v14h14M22 34h18M22 43h28M22 52h18"/><circle cx="55" cy="56" r="13"/><path d="m64 65 8 8"/></svg>
                                <strong>Belum ada pesanan terbaru.</strong>
                            </div></td></tr>
                            <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </article>

                <article class="seller-card seller-card--products">
                    <header>
                        <h2>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5"/></svg>
                            Kelola Produk
                        </h2>
                        <a href="<?= site_url('seller/products') ?>">Lihat Semua <span>→</span></a>
                    </header>
                    <div class="seller-product-empty">
                        <svg viewBox="0 0 90 90" aria-hidden="true"><path d="m45 8 36 16-36 17L9 24 45 8Zm-36 25 36 17v35L9 68V33Zm72 0L45 50v35l36-17V33Z"/></svg>
                        <strong>Kelola produk toko Anda<br>agar lebih banyak yang membeli!</strong>
                        <a class="seller-add-product" href="<?= site_url('seller/products') ?>"><span>+</span> Tambah Produk</a>
                    </div>
                </article>

                <article class="seller-card seller-card--income">
                    <header>
                        <h2>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10m5 10V6m5 14V12m5 8V4"/></svg>
                            Grafik Pendapatan
                        </h2>
                        <button type="button">7 Hari Terakhir <span>⌄</span></button>
                    </header>
                    <div class="seller-chart" aria-label="Grafik pendapatan tujuh hari terakhir">
                        <div class="chart-y"><span>3k</span><span>2k</span><span>1k</span><span>0</span></div>
                        <div class="chart-area">
                            <span class="chart-line"></span>
                            <div class="chart-days"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>
                            <div class="chart-dots"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                        </div>
                    </div>
                </article>

                <article class="seller-card seller-card--announcements">
                    <header>
                        <h2>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11h3l10-5v12L6 13H3v-2Zm13 1c2 0 3-1 3-3m-3 7c2 0 3 1 3 3"/></svg>
                            Pengumuman
                        </h2>
                        <a href="#">Lihat Semua <span>→</span></a>
                    </header>
                    <div class="seller-announcement">
                        <span>i</span>
                        <strong>Tidak ada pengumuman saat ini.</strong>
                    </div>
                </article>
            </section>
        </main>

        <footer class="seller-footer">
            <span>© <?= date('Y') ?> SakuJajan. All rights reserved.</span>
            <span>Penjual | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
        </footer>
    </div>
</div>
</body>
</html>
