<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/seller.css') ?>">
</head>
<body>
<div class="seller-layout">
    <?= $this->include('seller/_sidebar', ['activeMenu' => $activeMenu ?? 'products', 'sellerName' => $sellerName ?? 'Penjual', 'sellerPhoto' => $sellerPhoto ?? null]) ?>

    <div class="seller-workspace">
        <header class="seller-topbar">
            <button class="seller-notification" type="button" aria-label="Notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                <span>0</span>
            </button>
        </header>

        <main class="seller-content">
            <div class="seller-heading">
                <h1>Kelola Produk</h1>
                <p>Tambah, edit, dan kelola produk toko Anda di sini!</p>
            </div>

            <section class="seller-card seller-list-card" aria-labelledby="seller-products-title">
                <header>
                    <h2 id="seller-products-title">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5"/></svg>
                        Daftar Produk
                    </h2>
                    <a class="seller-header-button" href="<?= site_url('seller/products/new') ?>"><span>+</span> Tambah Produk</a>
                </header>
                <?php if (session('success')) : ?>
                    <p class="seller-alert seller-alert--success" role="status"><?= esc(session('success')) ?></p>
                <?php endif; ?>
                <?php if (session('error')) : ?>
                    <p class="seller-alert seller-alert--error" role="alert"><?= esc(session('error')) ?></p>
                <?php endif; ?>
                <div class="seller-table-wrap">
                    <table class="seller-products-table">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Jumlah Stok</th>
                            <th>Kategori</th>
                            <th>Status Stok</th>
                            <th>Persetujuan</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (! empty($products)) : ?>
                            <?php foreach ($products as $index => $product) : ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><img class="seller-product-thumb" src="<?= esc(base_url($product['image']), 'attr') ?>" alt="<?= esc($product['name'], 'attr') ?>"></td>
                                    <td><?= esc($product['name']) ?></td>
                                    <td><span class="seller-product-description" title="<?= esc((string) ($product['description'] ?? ''), 'attr') ?>"><?= esc(trim((string) ($product['description'] ?? '')) ?: 'Belum ada deskripsi.') ?></span></td>
                                    <td>Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></td>
                                    <td><?= number_format((int) $product['stock'], 0, ',', '.') ?></td>
                                    <td><span class="seller-category"><?= esc($product['category']) ?></span></td>
                                    <td><span class="seller-stock <?= (int) $product['stock'] > 0 ? 'is-available' : 'is-empty' ?>"><?= (int) $product['stock'] > 0 ? 'Tersedia' : 'Habis' ?></span></td>
                                    <?php
                                    $approvalStatus = (int) ($product['product_approved'] ?? 0);
                                    $approvalClass = $approvalStatus === \App\Models\ProductModel::APPROVAL_APPROVED
                                        ? 'is-approved'
                                        : ($approvalStatus === \App\Models\ProductModel::APPROVAL_REJECTED ? 'is-rejected' : 'is-pending');
                                    $approvalLabel = $approvalStatus === \App\Models\ProductModel::APPROVAL_APPROVED
                                        ? 'Disetujui'
                                        : ($approvalStatus === \App\Models\ProductModel::APPROVAL_REJECTED ? 'Ditolak' : 'Menunggu admin');
                                    ?>
                                    <td><span class="seller-approval <?= $approvalClass ?>"><?= $approvalLabel ?></span></td>
                                    <td>
                                        <div class="seller-product-actions">
                                            <a class="seller-product-edit" href="<?= site_url('seller/products/' . $product['id'] . '/edit') ?>">Edit</a>
                                            <form action="<?= site_url('seller/products/' . $product['id'] . '/delete') ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button class="seller-product-delete" type="submit" data-confirm-message="Apakah Anda yakin ingin menghapus produk ini?">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                        <tr>
                            <td colspan="10">
                                <div class="seller-list-empty">
                                    <svg viewBox="0 0 80 80" aria-hidden="true"><path d="m40 8 31 15-31 16L9 23 40 8Zm-31 24 31 16v28L9 60V32Zm62 0L40 48v28l31-16V32Z"/></svg>
                                    <strong>Belum ada produk.</strong>
                                    <span>Produk toko Anda akan ditampilkan di sini.</span>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="seller-table-footer">
                    <span>Menampilkan <?= count($products ?? []) ?> produk</span>
                    <div>
                        <button type="button" disabled>Sebelumnya</button>
                        <button type="button" disabled>Selanjutnya</button>
                    </div>
                </div>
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
