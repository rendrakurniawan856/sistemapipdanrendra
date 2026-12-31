<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'products', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar">
            <span class="topbar__label">Panel Admin</span>
            <button class="notification" type="button" aria-label="Tidak ada notifikasi" title="Belum ada notifikasi" disabled>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
            </button>
        </header>

        <main class="store-page">
            <div class="store-title">
                <svg viewBox="0 0 48 48" aria-hidden="true"><path d="m24 3 21 11-21 11L3 14 24 3Zm-21 18 21 11 21-11M3 30l21 11 21-11M24 25v16"/></svg>
                <div>
                    <h1>Produk</h1>
                    <p>Tinjau dan kelola produk yang diajukan penjual</p>
                </div>
            </div>

            <div class="store-divider"></div>
            <?php if (session('success')) : ?>
                <p class="approval-notice" role="status"><?= esc(session('success')) ?></p>
            <?php endif ?>
            <?php if (session('error')) : ?>
                <p class="product-warning" role="alert"><?= esc(session('error')) ?></p>
            <?php endif ?>

            <section class="panel store-panel" aria-label="Produk yang menunggu persetujuan">
                <div class="panel__heading">
                    <h2>Persetujuan Produk</h2>
                    <span class="panel__action"><?= number_format(count($pendingProducts ?? []), 0, ',', '.') ?> menunggu</span>
                </div>
                <div class="table-wrap">
                    <table class="store-table products-approval-table">
                        <thead>
                        <tr>
                            <th scope="col">Gambar</th>
                            <th scope="col">Nama Barang</th>
                            <th scope="col">Penjual</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Diajukan</th>
                            <th scope="col">Tindakan</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (! empty($pendingProducts)) : ?>
                            <?php foreach ($pendingProducts as $product) : ?>
                                <tr>
                                    <td><img class="approval-product-thumb" src="<?= esc(base_url($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>"></td>
                                    <td>
                                        <strong><?= esc($product['name']) ?></strong>
                                        <small><?= esc(trim((string) ($product['description'] ?? '')) ?: 'Tanpa deskripsi') ?></small>
                                        <?php if ($product['is_prohibited']) : ?>
                                            <small class="product-warning">Tidak boleh dijual: terdeteksi minuman beralkohol.</small>
                                        <?php endif ?>
                                    </td>
                                    <td><?= esc($product['seller_name']) ?></td>
                                    <td><?= esc($product['category']) ?></td>
                                    <td>Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></td>
                                    <td><?= number_format((int) $product['stock'], 0, ',', '.') ?></td>
                                    <td><?= empty($product['created_at']) ? '-' : date('d-m-Y', strtotime($product['created_at'])) ?></td>
                                    <td>
                                        <div class="approval-actions">
                                            <?php if (! $product['is_prohibited']) : ?>
                                                <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/approve') ?>">
                                                    <?= csrf_field() ?>
                                                    <button class="approval-button" type="submit">Setujui</button>
                                                </form>
                                            <?php endif ?>
                                            <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/reject') ?>">
                                                <?= csrf_field() ?>
                                                <button class="approval-reject-button" type="submit">Tolak</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="8">
                                    <div class="store-empty">
                                        <svg viewBox="0 0 100 80" aria-hidden="true"><path d="m40 8 31 15-31 16L9 23 40 8Zm-31 24 31 16v28L9 60V32Zm62 0L40 48v28l31-16V32Z"/></svg>
                                        <strong>Tidak ada produk yang menunggu persetujuan.</strong>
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
