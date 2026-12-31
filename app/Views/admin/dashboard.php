<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'dashboard', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar">
            <span class="topbar__label">Panel Admin</span>
            <button class="notification" type="button" aria-label="Tidak ada notifikasi" title="Belum ada notifikasi" disabled>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
            </button>
        </header>

        <main class="dashboard">
            <div class="page-heading">
                <h1>Dashboard</h1>
                <p>Selamat datang, <?= esc($adminName ?? 'Admin') ?>!</p>
            </div>
            <?php if (session('success')) : ?>
                <p class="approval-notice" role="status"><?= esc(session('success')) ?></p>
            <?php endif ?>

            <section class="stats-grid" aria-label="Ringkasan">
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18l-1.5-6h-15L3 10Zm2 0v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg>
                    </span>
                    <div class="stat-copy"><strong>0</strong><span>Total Toko</span></div>
                </article>
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V20h-3"/></svg>
                    </span>
                    <div class="stat-copy"><strong><?= number_format((int) ($userCount ?? 0), 0, ',', '.') ?></strong><span>Total Pengguna</span></div>
                </article>
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5M12 12v9"/></svg>
                    </span>
                    <div class="stat-copy"><strong>0</strong><span>Total Produk</span></div>
                </article>
            </section>

            <section class="panel approval-panel" id="persetujuan-penjual" aria-labelledby="approval-title">
                <div class="panel__heading">
                    <h2 id="approval-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0M18 5l2 2 3-3"/></svg>
                        Persetujuan Penjual
                    </h2>
                    <span class="panel__action"><?= count($pendingSellers ?? []) ?> menunggu</span>
                </div>
                <div class="table-wrap">
                    <table class="approval-table">
                        <thead>
                        <tr>
                            <th scope="col">Nama Penjual</th>
                            <th scope="col">Username</th>
                            <th scope="col">Tindakan</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (! empty($pendingSellers)) : ?>
                            <?php foreach ($pendingSellers as $seller) : ?>
                                <tr>
                                    <td><?= esc($seller['nama_lengkap']) ?></td>
                                    <td><?= esc($seller['username']) ?></td>
                                    <td>
                                        <form method="post" action="<?= site_url('admin/sellers/' . $seller['id'] . '/approve') ?>">
                                            <?= csrf_field() ?>
                                            <button class="approval-button" type="submit">Setujui</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr><td class="approval-empty" colspan="3">Tidak ada akun penjual yang menunggu persetujuan.</td></tr>
                        <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel orders-panel" id="pesanan-terbaru" aria-labelledby="orders-title">
                <div class="panel__heading">
                    <h2 id="orders-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2.2 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="10" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
                        Pesanan Terbaru
                    </h2>
                    <span class="panel__action" aria-disabled="true">Lihat Semua <span aria-hidden="true">→</span></span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th scope="col">ID Pesanan</th>
                            <th scope="col">Nama Pembeli</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col">Tanggal</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M10 5h19l9 9v12M29 5v10h9M16 23h10M16 29h7"/><path d="M9 5h20l9 9v11"/><circle cx="31" cy="34" r="8"/><path d="m37 40 6 6"/></svg>
                                    <strong>Belum ada pesanan.</strong>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="panel users-panel" id="pengguna-aktif" aria-labelledby="users-title">
                <div class="panel__heading">
                    <h2 id="users-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V20h-3"/></svg>
                        Pengguna Aktif
                    </h2>
                </div>
                <div class="users-summary">
                    <div><strong><?= number_format((int) ($userCount ?? 0), 0, ',', '.') ?></strong><span>Pengguna Terdaftar</span></div>
                    <svg class="users-illustration" viewBox="0 0 100 64" aria-hidden="true"><circle cx="50" cy="17" r="12"/><circle cx="20" cy="24" r="9"/><circle cx="80" cy="24" r="9"/><path d="M27 58a23 23 0 0 1 46 0M2 58a18 18 0 0 1 28-15M98 58a18 18 0 0 0-28-15"/></svg>
                </div>
            </section>
        </main>
    </div>

    <footer class="admin-footer">
        <span>&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
        <span>Admin Panel | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
    </footer>
</div>
</body>
</html>
