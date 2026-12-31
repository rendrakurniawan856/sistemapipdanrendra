<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'reports', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar"><span class="topbar__label">Panel Admin</span></header>
        <main class="dashboard">
            <div class="page-heading">
                <h1>Laporan</h1>
                <p>Ringkasan data pengguna, toko, dan produk</p>
            </div>

            <section class="report-section" aria-labelledby="report-users-title">
                <h2 id="report-users-title" class="report-section__title">Pengguna dan Toko</h2>
                <div class="stats-grid">
                    <?php foreach ([
                        ['Total Pengguna', $totalUsers],
                        ['Pembeli', $buyers],
                        ['Total Toko', $totalSellers],
                        ['Toko Aktif', $activeSellers],
                        ['Menunggu Persetujuan', $pendingSellers],
                        ['Toko Nonaktif', $rejectedSellers],
                    ] as [$label, $value]) : ?>
                        <article class="report-card">
                            <span><?= esc($label) ?></span>
                            <strong><?= number_format((int) $value, 0, ',', '.') ?></strong>
                        </article>
                    <?php endforeach ?>
                </div>
            </section>

            <section class="report-section" aria-labelledby="report-products-title">
                <h2 id="report-products-title" class="report-section__title">Produk</h2>
                <div class="stats-grid">
                    <?php foreach ([
                        ['Total Produk', $totalProducts],
                        ['Disetujui', $approvedProducts],
                        ['Menunggu Persetujuan', $pendingProducts],
                        ['Ditolak', $rejectedProducts],
                        ['Total Stok', $totalStock],
                    ] as [$label, $value]) : ?>
                        <article class="report-card">
                            <span><?= esc($label) ?></span>
                            <strong><?= number_format((int) $value, 0, ',', '.') ?></strong>
                        </article>
                    <?php endforeach ?>
                </div>
            </section>

            <p class="report-note">Laporan pesanan belum tersedia karena data pesanan belum tersimpan di database.</p>
        </main>
    </div>

    <footer class="admin-footer">
        <span>&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
        <span>Admin Panel | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
    </footer>
</div>
</body>
</html>
