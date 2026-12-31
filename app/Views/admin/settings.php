<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/admin.css') ?>">
</head>
<body class="admin-page">
<div class="admin-layout">
    <?= $this->include('admin/_sidebar', ['activeMenu' => $activeMenu ?? 'settings', 'adminName' => $adminName ?? 'Admin']) ?>

    <div class="admin-main">
        <header class="topbar"><span class="topbar__label">Panel Admin</span></header>
        <main class="dashboard">
            <div class="page-heading">
                <h1>Pengaturan</h1>
                <p>Kelola profil dan keamanan akun admin</p>
            </div>
            <?php if (session('success')) : ?>
                <p class="approval-notice" role="status"><?= esc(session('success')) ?></p>
            <?php endif ?>
            <?php if (session('error')) : ?>
                <p class="settings-error" role="alert"><?= esc(session('error')) ?></p>
            <?php endif ?>

            <div class="admin-settings-grid">
                <form class="panel admin-settings-form" method="post" action="<?= site_url('profil/update') ?>">
                    <?= csrf_field() ?>
                    <h2>Profil Admin</h2>
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" value="<?= esc((string) old('nama_lengkap', $user['nama_lengkap']), 'attr') ?>" maxlength="100" required>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= esc((string) old('email', $user['email'] ?? ''), 'attr') ?>" maxlength="100">
                    <label for="no_hp">No. Telepon</label>
                    <input id="no_hp" name="no_hp" type="tel" value="<?= esc((string) old('no_hp', $user['no_hp'] ?? ''), 'attr') ?>" maxlength="30">
                    <button class="approval-button" type="submit">Simpan Profil</button>
                </form>

                <form class="panel admin-settings-form" method="post" action="<?= site_url('profil/password') ?>">
                    <?= csrf_field() ?>
                    <h2>Keamanan Akun</h2>
                    <label for="password_lama">Password Lama</label>
                    <input id="password_lama" name="password_lama" type="password" autocomplete="current-password" required>
                    <label for="password_baru">Password Baru</label>
                    <input id="password_baru" name="password_baru" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <label for="password_confirm">Konfirmasi Password Baru</label>
                    <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                    <button class="approval-button" type="submit">Ubah Password</button>
                </form>
            </div>
        </main>
    </div>

    <footer class="admin-footer">
        <span>&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
        <span>Admin Panel | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
    </footer>
</div>
</body>
</html>
