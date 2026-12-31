<?php use App\Models\UserModel; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'users', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar"><span class="topbar__label">Panel Admin</span></header>
        <main class="dashboard">
            <div class="page-heading">
                <h1>Pengguna</h1>
                <p>Semua akun yang terdaftar di SakuJajan</p>
            </div>

            <section class="panel" aria-label="Daftar semua pengguna">
                <div class="panel__heading">
                    <h2>Daftar Pengguna</h2>
                    <span class="panel__action"><?= number_format(count($users ?? []), 0, ',', '.') ?> akun</span>
                </div>
                <div class="table-wrap">
                    <table class="admin-data-table">
                        <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Username</th>
                            <th scope="col">Peran</th>
                            <th scope="col">Status</th>
                            <th scope="col">Tanggal Daftar</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (! empty($users)) : ?>
                            <?php foreach ($users as $user) : ?>
                                <?php
                                $role = strtolower((string) $user['role']);
                                $isSeller = in_array($role, ['penjual', 'seller'], true);
                                $sellerStatus = (int) ($user['seller_approved'] ?? UserModel::SELLER_PENDING);
                                $roleLabel = in_array($role, ['user', 'pembeli'], true) ? 'Pembeli' : ($isSeller ? 'Penjual' : ucfirst($role));
                                ?>
                                <tr>
                                    <td><?= (int) $user['id'] ?></td>
                                    <td><?= esc($user['nama_lengkap']) ?></td>
                                    <td><?= esc($user['username']) ?></td>
                                    <td><span class="role-badge"><?= esc($roleLabel) ?></span></td>
                                    <td>
                                        <?php if ($isSeller) : ?>
                                            <span class="store-status <?= $sellerStatus === UserModel::SELLER_APPROVED ? 'store-status--active' : ($sellerStatus === UserModel::SELLER_REJECTED ? 'store-status--inactive' : 'store-status--pending') ?>">
                                                <?= $sellerStatus === UserModel::SELLER_APPROVED ? 'Aktif' : ($sellerStatus === UserModel::SELLER_REJECTED ? 'Nonaktif' : 'Menunggu') ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="store-status store-status--active">Aktif</span>
                                        <?php endif ?>
                                    </td>
                                    <td><?= empty($user['created_at']) ? 'Belum tercatat' : date('d M Y, H:i', strtotime($user['created_at'])) ?></td>
                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr><td class="admin-data-empty" colspan="6">Belum ada pengguna terdaftar.</td></tr>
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
