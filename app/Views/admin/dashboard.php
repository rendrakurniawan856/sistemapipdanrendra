<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Jastip-in</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <a class="brand" href="<?= site_url('dashboard') ?>" aria-label="Jastip-in dashboard">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V7a5 5 0 0 1 10 0v1h2.2a1 1 0 0 1 1 1.1l-1.1 11a1 1 0 0 1-1 .9H5.9a1 1 0 0 1-1-.9l-1.1-11a1 1 0 0 1 1-1.1H7Zm2 0h6V7a3 3 0 0 0-6 0v1Z"/></svg>
            <span>Jastip-in</span>
        </a>

        <div class="sidebar__profile">
            <span class="avatar" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            </span>
            <span class="sidebar__profile-copy">
                <strong><?= esc($adminName ?: 'Admin') ?></strong>
                <span>Administrator</span>
            </span>
        </div>

        <nav class="sidebar__nav" aria-label="Menu admin">
            <a class="nav-link is-active" href="<?= site_url('dashboard') ?>" aria-current="page">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="#pesanan-terbaru">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2.2 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="10" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
                <span>Pesanan</span>
            </a>
            <a class="nav-link" href="#pengguna-aktif">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V20h-3"/></svg>
                <span>Pengguna</span>
            </a>
            <span class="nav-link nav-link--disabled" aria-disabled="true" title="Segera hadir">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5M12 12v9"/></svg>
                <span>Produk</span>
                <small>Segera hadir</small>
            </span>
            <span class="nav-link nav-link--disabled" aria-disabled="true" title="Segera hadir">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h10l4 4v14H5zM14 3v5h5M8 12h8M8 16h8"/></svg>
                <span>Laporan</span>
                <small>Segera hadir</small>
            </span>
            <span class="nav-link nav-link--disabled" aria-disabled="true" title="Segera hadir">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2Z"/></svg>
                <span>Pengaturan</span>
                <small>Segera hadir</small>
            </span>
        </nav>

        <a class="nav-link logout-link" href="<?= site_url('logout') ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
            <span>Logout</span>
        </a>
    </aside>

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
                <p>Selamat datang, <?= esc($adminName ?: 'Admin') ?>!</p>
            </div>

            <section class="stats-grid" aria-label="Ringkasan">
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h2l2.2 12.1a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/><circle cx="10" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>
                    </span>
                    <div class="stat-copy"><strong>0</strong><span>Total Pesanan</span></div>
                </article>
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V20h-3"/></svg>
                    </span>
                    <div class="stat-copy"><strong><?= number_format((int) $userCount, 0, ',', '.') ?></strong><span>Total Pengguna</span></div>
                </article>
                <article class="stat-card">
                    <span class="stat-icon stat-icon--blue">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5M12 12v9"/></svg>
                    </span>
                    <div class="stat-copy"><strong>0</strong><span>Total Produk</span></div>
                </article>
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
                    <div><strong><?= number_format((int) $userCount, 0, ',', '.') ?></strong><span>Pengguna Terdaftar</span></div>
                    <svg class="users-illustration" viewBox="0 0 100 64" aria-hidden="true"><circle cx="50" cy="17" r="12"/><circle cx="20" cy="24" r="9"/><circle cx="80" cy="24" r="9"/><path d="M27 58a23 23 0 0 1 46 0M2 58a18 18 0 0 1 28-15M98 58a18 18 0 0 0-28-15"/></svg>
                </div>
            </section>
        </main>
    </div>

    <footer class="admin-footer">
        <span>&copy; <?= date('Y') ?> Jastip-in. All rights reserved.</span>
        <span>Admin Panel | <a href="<?= site_url('/') ?>">Jastip-in</a></span>
    </footer>
</div>
</body>
</html>
