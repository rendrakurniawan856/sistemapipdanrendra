<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Toko - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'toko', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar">
            <span class="topbar__label">Panel Admin</span>
            <button class="notification" type="button" aria-label="Tidak ada notifikasi" title="Belum ada notifikasi" disabled>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
            </button>
        </header>

        <main class="store-page">
            <div class="store-title">
                <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M4 20 8 6h32l4 14v4a6 6 0 0 1-6 6 6 6 0 0 1-6-6 6 6 0 0 1-6 6 6 6 0 0 1-6-6 6 6 0 0 1-6 6 6 6 0 0 1-6-6 6 6 0 0 1-6 6 6 6 0 0 1-6-6v-4Zm6 10v12h28V30M19 42V31h10v11"/></svg>
                <div>
                    <h1>Kelola Toko</h1>
                    <p>Kelola data toko yang terdaftar di SakuJajan</p>
                </div>
            </div>

            <div class="store-divider"></div>

            <section class="panel store-panel" aria-label="Daftar toko">
                <div class="table-wrap">
                    <table class="store-table">
                        <thead>
                        <tr>
                            <th scope="col">ID Toko</th>
                            <th scope="col">Nama Toko</th>
                            <th scope="col">Pemilik</th>
                            <th scope="col">Status</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="6">
                                <div class="store-empty">
                                    <svg viewBox="0 0 100 80" aria-hidden="true"><path d="M8 29 17 7h66l9 22v8a11 11 0 0 1-11 11 11 11 0 0 1-11-11 11 11 0 0 1-11 11 11 11 0 0 1-11-11 11 11 0 0 1-11 11 11 11 0 0 1-11-11 11 11 0 0 1-11 11A11 11 0 0 1 4 37v-8Zm10 19v27h54V48M38 75V54h22v21M77 51h9v24h-9"/></svg>
                                    <strong>Tidak ada data toko.</strong>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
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
