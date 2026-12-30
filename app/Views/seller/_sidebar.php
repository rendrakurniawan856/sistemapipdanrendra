<?php
$activeMenu = $activeMenu ?? 'dashboard';
$sellerName = $sellerName ?? 'Penjual';
?>
<aside class="seller-sidebar">
    <a class="seller-brand" href="<?= site_url('seller/dashboard') ?>" aria-label="Jastip-in Beranda">
        <svg viewBox="0 0 64 64" aria-hidden="true">
            <path d="M14 25h36l-3-10H17l-3 10Zm4 4v20h28V29M21 49V38h22v11M11 25h42c0 7-5 11-10 11-4 0-7-3-8-7-1 4-4 7-8 7-5 0-9-4-9-11H11Zm20 4c-1 4-4 7-8 7-5 0-9-4-9-11h26c0 7-5 11-10 11-4 0-7-3-8-7"/>
            <path d="M21 15v-4a11 11 0 0 1 22 0v4"/>
        </svg>
        <strong>SakuJajan</strong>
    </a>

    <a class="seller-profile <?= $activeMenu === 'profile' ? 'is-active' : '' ?>" href="<?= site_url('seller/profile') ?>" <?= $activeMenu === 'profile' ? 'aria-current="page"' : '' ?>>
        <span class="seller-avatar" aria-hidden="true">
            <?php if (! empty($sellerPhoto)) : ?>
                <img src="<?= esc(base_url($sellerPhoto), 'attr') ?>" alt="">
            <?php else : ?>
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            <?php endif; ?>
        </span>
        <div>
            <strong>Penjual</strong>
            <span><?= esc($sellerName) ?></span>
        </div>
    </a>

    <nav class="seller-nav" aria-label="Menu penjual">
        <a class="<?= $activeMenu === 'dashboard' ? 'is-active' : '' ?>" href="<?= site_url('seller/dashboard') ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 11 9-8 9 8v10h-6v-7H9v7H3V11Z"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="<?= $activeMenu === 'orders' ? 'is-active' : '' ?>" href="<?= site_url('seller/orders') ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h2l2 11h10l3-8H7"/><circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/></svg>
            <span>Pesanan</span>
        </a>
        <a class="<?= $activeMenu === 'products' ? 'is-active' : '' ?>" href="<?= site_url('seller/products') ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5"/></svg>
            <span>Kelola Produk</span>
        </a>
        <a href="#">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V10m5 10V6m5 14V12m5 8V4"/></svg>
            <span>Laporan</span>
        </a>
        <a href="#">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19 12a7 7 0 0 0-.1-1l2-1.5-2-3.4-2.4 1A8 8 0 0 0 14.8 5L14.4 2h-4.8L9.2 5a8 8 0 0 0-1.7 1.1l-2.4-1-2 3.4L1.1 11a7 7 0 0 0 0 2l2 1.5 2 3.4 2.4-1a8 8 0 0 0 1.7 1.1l.4 3h4.8l.4-3a8 8 0 0 0 1.7-1.1l2.4 1 2-3.4-2-1.5a7 7 0 0 0 .1-1Z"/></svg>
            <span>Pengaturan</span>
        </a>
    </nav>

    <a class="seller-logout" href="<?= site_url('logout') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m7-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
        <span>Logout</span>
    </a>
</aside>

<div class="seller-confirm-backdrop" id="seller-confirm-modal" hidden>
    <section class="seller-confirm-panel" role="alertdialog" aria-modal="true" aria-labelledby="seller-confirm-title" aria-describedby="seller-confirm-message" tabindex="-1">
        <span class="seller-confirm-icon" aria-hidden="true">!</span>
        <div class="seller-confirm-content">
            <h2 id="seller-confirm-title">Konfirmasi Tindakan</h2>
            <p id="seller-confirm-message"></p>
            <div class="seller-confirm-actions">
                <button class="seller-confirm-cancel" type="button" data-confirm-cancel>Batal</button>
                <button class="seller-confirm-accept" type="button" data-confirm-accept>OK</button>
            </div>
        </div>
    </section>
</div>
<script src="<?= base_url('assets/seller.js') ?>"></script>
