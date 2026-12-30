<?php
$productData = $product ?? null;
$product = is_array($productData) ? $productData : [];
$isEditing = isset($product['id']);
$formAction = $isEditing
    ? site_url('seller/products/' . (int) $product['id'])
    : site_url('seller/products');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEditing ? 'Edit Produk' : 'Tambah Produk' ?> - SakuJajan</title>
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
            <section class="seller-product-form-card">
                <div class="seller-form-title">
                    <svg viewBox="0 0 48 48" aria-hidden="true"><path d="m24 3 21 10-21 11L3 13 24 3Zm-21 16 21 11v16L3 35V19Zm42 0L24 30v16l21-11V19Z"/></svg>
                    <div>
                        <h1><?= $isEditing ? 'Edit Produk' : 'Tambah Produk' ?></h1>
                        <p><?= $isEditing ? 'Perbarui detail produk toko Anda.' : 'Isi detail produk yang akan Anda jual di toko.' ?></p>
                    </div>
                </div>

                <?php foreach ((array) (session('errors') ?? []) as $error) : ?>
                    <p class="seller-alert seller-alert--error" role="alert"><?= esc($error) ?></p>
                <?php endforeach; ?>

                <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="seller-product-form-grid">
                        <div class="seller-product-fields">
                            <label for="name">Nama Produk</label>
                            <div class="seller-input-wrap">
                                <span aria-hidden="true">▰</span>
                                <input id="name" name="name" value="<?= esc((string) (old('name', $product['name'] ?? '') ?? ''), 'attr') ?>" maxlength="120" placeholder="Contoh: Boba Milk Tea" required>
                            </div>

                            <label for="price">Harga</label>
                            <div class="seller-input-wrap">
                                <span class="seller-input-prefix">Rp</span>
                                <input id="price" name="price" type="number" min="1" max="9999999999" step="0.01" value="<?= esc((string) (old('price', $product['price'] ?? '') ?? ''), 'attr') ?>" placeholder="15000" required>
                            </div>

                            <label for="stock">Stok</label>
                            <div class="seller-input-wrap">
                                <span aria-hidden="true">▰</span>
                                <input id="stock" name="stock" type="number" min="0" max="2147483647" step="1" value="<?= esc((string) (old('stock', $product['stock'] ?? '') ?? ''), 'attr') ?>" placeholder="50" required>
                            </div>

                            <label for="category">Kategori</label>
                            <div class="seller-input-wrap">
                                <span aria-hidden="true">◆</span>
                                <select id="category" name="category" required>
                                    <option value="">Pilih kategori</option>
                                    <?php foreach (['Minuman', 'Makanan', 'Lainnya'] as $category) : ?>
                                        <option value="<?= esc($category, 'attr') ?>" <?= (string) (old('category', $product['category'] ?? '') ?? '') === $category ? 'selected' : '' ?>><?= esc($category) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <label for="description">Deskripsi</label>
                            <div class="seller-input-wrap seller-description-wrap">
                                <span aria-hidden="true">▤</span>
                                <textarea id="description" name="description" maxlength="2000" placeholder="Ceritakan detail produk Anda..."><?= esc((string) (old('description', $product['description'] ?? '') ?? '')) ?></textarea>
                            </div>
                        </div>

                        <div class="seller-image-field">
                            <label for="image">Foto Produk</label>
                            <div class="seller-image-preview" id="image-preview">
                                <?php if ($isEditing && ! empty($product['image'])) : ?>
                                    <img src="<?= esc(base_url((string) ($product['image'] ?? '')), 'attr') ?>" alt="Foto <?= esc((string) ($product['name'] ?? ''), 'attr') ?>">
                                <?php else : ?>
                                    <svg viewBox="0 0 80 80" aria-hidden="true"><path d="m40 8 31 15-31 16L9 23 40 8Zm-31 24 31 16v28L9 60V32Zm62 0L40 48v28l31-16V32Z"/></svg>
                                    <span>Pratinjau foto</span>
                                <?php endif; ?>
                            </div>
                            <label class="seller-image-picker" for="image">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4V7Z"/><circle cx="12" cy="13" r="4"/></svg>
                                <?= $isEditing ? 'Ganti Gambar' : 'Pilih Gambar' ?>
                            </label>
                            <input class="seller-file-input" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" <?= $isEditing ? '' : 'required' ?>>
                            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>
                    </div>

                    <div class="seller-form-actions">
                        <button class="seller-form-submit" type="submit"><span><?= $isEditing ? '✓' : '+' ?></span> <?= $isEditing ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
                        <a class="seller-form-cancel" href="<?= site_url('seller/products') ?>"><span>×</span> Batal</a>
                    </div>
                </form>
            </section>
        </main>

        <footer class="seller-footer">
            <span>© <?= date('Y') ?> SakuJajan. All rights reserved.</span>
            <span>Penjual | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
        </footer>
    </div>
</div>
<script>
document.getElementById('image').addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (!file) return;

    const preview = document.getElementById('image-preview');
    const image = document.createElement('img');
    image.alt = 'Pratinjau foto produk';
    image.src = URL.createObjectURL(file);
    preview.replaceChildren(image);
});
</script>
</body>
</html>
