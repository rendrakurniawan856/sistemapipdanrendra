<?php use App\Models\UserModel; ?>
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
                    <p>Lihat semua toko dan kelola statusnya</p>
                </div>
            </div>

            <div class="store-divider"></div>
            <?php if (session('success')) : ?>
                <p class="approval-notice" role="status"><?= esc(session('success')) ?></p>
            <?php endif ?>

            <section class="panel store-panel" aria-label="Daftar toko">
                <div class="panel__heading store-list-heading">
                    <h2>Semua Toko</h2>
                    <span class="panel__action"><?= number_format(count($sellers ?? []), 0, ',', '.') ?> toko</span>
                </div>
                <div class="table-wrap">
                    <table class="store-table seller-approval-table">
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
                        <?php if (! empty($sellers)) : ?>
                            <?php foreach ($sellers as $seller) : ?>
                                <?php $sellerStatus = (int) ($seller['seller_approved'] ?? UserModel::SELLER_PENDING) ?>
                                <tr>
                                    <td>#TK-<?= str_pad((string) $seller['id'], 3, '0', STR_PAD_LEFT) ?></td>
                                    <td>
                                        <?php if (! empty($seller['photo'])) : ?>
                                            <img class="store-thumb" src="<?= esc(base_url($seller['photo']), 'attr') ?>" alt="" aria-hidden="true">
                                        <?php endif ?>
                                        <?= esc($seller['username']) ?>
                                    </td>
                                    <td><?= esc($seller['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="store-status <?= $sellerStatus === UserModel::SELLER_APPROVED ? 'store-status--active' : ($sellerStatus === UserModel::SELLER_REJECTED ? 'store-status--inactive' : 'store-status--pending') ?>">
                                            <?= $sellerStatus === UserModel::SELLER_APPROVED ? 'Aktif' : ($sellerStatus === UserModel::SELLER_REJECTED ? 'Nonaktif' : 'Menunggu') ?>
                                        </span>
                                    </td>
                                    <td><?= empty($seller['created_at']) ? 'Belum tercatat' : date('d M Y, H:i', strtotime($seller['created_at'])) ?></td>
                                    <td>
                                        <div class="approval-actions">
                                            <?php if ($sellerStatus !== UserModel::SELLER_APPROVED) : ?>
                                                <form method="post" action="<?= site_url('admin/sellers/' . $seller['id'] . '/approve') ?>">
                                                    <?= csrf_field() ?>
                                                    <button class="approval-button" type="submit">Setujui</button>
                                                </form>
                                            <?php endif ?>
                                            <?php if ($sellerStatus !== UserModel::SELLER_REJECTED) : ?>
                                                <form method="post" action="<?= site_url('admin/sellers/' . $seller['id'] . '/reject') ?>">
                                                    <?= csrf_field() ?>
                                                    <button class="approval-reject-button" type="submit">Tolak</button>
                                                </form>
                                            <?php endif ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr>
                                <td class="store-empty-cell" colspan="6">
                                    <div class="store-empty">
                                        <svg viewBox="0 0 100 80" aria-hidden="true"><path d="M10 26h80l-7-17H17l-7 17Zm7 0v43h66V26M39 69V43h22v26M10 26a13 13 0 0 0 26 0 13 13 0 0 0 26 0 13 13 0 0 0 26 0"/></svg>
                                        <strong>Tidak ada data toko.</strong>
                                    </div>
                                </td>
                            </tr>
                        <?php endif ?>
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
