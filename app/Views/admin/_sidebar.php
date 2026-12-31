<?php
$activeMenu = $activeMenu ?? '';
$adminName  = $adminName ?? 'Admin';
?>
<aside class="sidebar">
    <a class="brand" href="<?= site_url('admin/dashboard') ?>" aria-label="SakuJajan dashboard admin">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V7a5 5 0 0 1 10 0v1h2.2a1 1 0 0 1 1 1.1l-1.1 11a1 1 0 0 1-1 .9H5.9a1 1 0 0 1-1-.9l-1.1-11a1 1 0 0 1 1-1.1H7Zm2 0h6V7a3 3 0 0 0-6 0v1Z"/></svg>
        <span>SakuJajan</span>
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
        <a class="nav-link <?= $activeMenu === 'dashboard' ? 'is-active' : '' ?>" href="<?= site_url('admin/dashboard') ?>" <?= $activeMenu === 'dashboard' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="nav-link <?= $activeMenu === 'toko' ? 'is-active' : '' ?>" href="<?= site_url('admin/toko') ?>" <?= $activeMenu === 'toko' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18l-1.5-6h-15L3 10Zm2 0v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg>
            <span>Toko</span>
        </a>
        <a class="nav-link <?= $activeMenu === 'users' ? 'is-active' : '' ?>" href="<?= site_url('admin/users') ?>" <?= $activeMenu === 'users' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1H3Zm13-9a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V20h-3"/></svg>
            <span>Pengguna</span>
        </a>
        <a class="nav-link <?= $activeMenu === 'products' ? 'is-active' : '' ?>" href="<?= site_url('admin/products') ?>" <?= $activeMenu === 'products' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5m-18 5 9 5 9-5M12 12v9"/></svg>
            <span>Produk</span>
        </a>
        <a class="nav-link <?= $activeMenu === 'reports' ? 'is-active' : '' ?>" href="<?= site_url('admin/reports') ?>" <?= $activeMenu === 'reports' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h10l4 4v14H5zM14 3v5h5M8 12h8M8 16h8"/></svg>
            <span>Laporan</span>
        </a>
        <a class="nav-link <?= $activeMenu === 'settings' ? 'is-active' : '' ?>" href="<?= site_url('admin/settings') ?>" <?= $activeMenu === 'settings' ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.8 1l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.8-1l-1.7.7-1.4-2.4 1.4-1.1a7 7 0 0 1 0-2l-1.4-1.1 1.4-2.4 1.7.7a8 8 0 0 1 1.8-1l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.8 1l1.7-.7 1.4 2.4-1.4 1.1a7 7 0 0 1 0 2Z"/></svg>
            <span>Pengaturan</span>
        </a>
    </nav>

    <a class="nav-link logout-link" href="<?= site_url('logout') ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg>
        <span>Logout</span>
    </a>
</aside>
