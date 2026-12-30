<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Penjual - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/seller.css') ?>">
</head>
<body>
<div class="seller-layout">
    <?= $this->include('seller/_sidebar', ['activeMenu' => $activeMenu ?? 'profile', 'sellerName' => $sellerName ?? 'Penjual', 'sellerPhoto' => $sellerPhoto ?? null]) ?>

    <div class="seller-workspace">
        <header class="seller-topbar">
            <button class="seller-notification" type="button" aria-label="Notifikasi">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/></svg>
                <span>0</span>
            </button>
        </header>

        <main class="seller-content seller-profile-content">
            <div class="seller-profile-heading">
                <div class="seller-heading">
                    <h1>Profil Penjual</h1>
                    <p>Kelola informasi akun Anda di sini!</p>
                </div>
                <a class="seller-back-button" href="<?= site_url('seller/dashboard') ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6M9 12h12"/></svg>
                    Kembali
                </a>
            </div>

            <?php foreach ((array) (session('errors') ?? []) as $error) : ?>
                <p class="seller-alert seller-alert--error" role="alert"><?= esc($error) ?></p>
            <?php endforeach; ?>
            <?php if (session('success')) : ?>
                <p class="seller-alert seller-alert--success" role="status"><?= esc(session('success')) ?></p>
            <?php endif; ?>

            <div class="seller-profile-grid">
                <section class="seller-card seller-profile-card" aria-labelledby="seller-profile-info-title">
                    <header>
                        <h2 id="seller-profile-info-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                            Informasi Profil
                        </h2>
                    </header>
                    <form action="<?= site_url('seller/profile') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="seller-profile-photo-area">
                            <div class="seller-profile-photo">
                                <div class="seller-profile-photo-mask" id="profile-photo-preview">
                                    <?php if (! empty($user['photo'])) : ?>
                                        <img src="<?= esc(base_url($user['photo']), 'attr') ?>" alt="Foto profil <?= esc($user['nama_lengkap'], 'attr') ?>">
                                    <?php else : ?>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                    <?php endif; ?>
                                </div>
                                <?php if (! empty($user['photo'])) : ?>
                                    <button class="seller-profile-photo-remove" type="submit" name="remove_photo" value="1" aria-label="Hapus foto profil" title="Hapus foto profil" data-confirm-message="Apakah Anda yakin ingin menghapus foto profil?">×</button>
                                <?php endif; ?>
                            </div>
                            <label class="seller-profile-photo-picker" for="photo">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4V7Z"/><circle cx="12" cy="13" r="4"/></svg>
                                Ubah Foto
                            </label>
                            <input class="seller-file-input" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                            <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="seller-profile-fields">
                            <label for="nama_lengkap">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                <span>Nama Lengkap</span>
                                <input id="nama_lengkap" name="nama_lengkap" value="<?= esc(old('nama_lengkap', $user['nama_lengkap'] ?? ''), 'attr') ?>" maxlength="100" required>
                            </label>
                            <label for="email">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                                <span>Email</span>
                                <input id="email" name="email" type="email" value="<?= esc(old('email', $user['email'] ?? ''), 'attr') ?>" maxlength="150" placeholder="nama@email.com">
                            </label>
                            <label for="no_hp">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h3l2 5-2 2a14 14 0 0 0 4 4l2-2 5 2v3c0 1-1 2-2 2A16 16 0 0 1 5 5c0-1 1-2 2-2Z"/></svg>
                                <span>No. HP</span>
                                <input id="no_hp" name="no_hp" type="tel" value="<?= esc(old('no_hp', $user['no_hp'] ?? ''), 'attr') ?>" maxlength="30" placeholder="08xxxxxxxxxx">
                            </label>
                        </div>
                        <button class="seller-profile-submit" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 3h13l4 4v14H3V3h1Zm3 0v6h10V3M7 21v-8h10v8"/></svg>
                            Simpan Perubahan
                        </button>
                    </form>
                </section>

                <section class="seller-card seller-password-card" aria-labelledby="seller-password-title">
                    <header>
                        <h2 id="seller-password-title">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
                            Ganti Kata Sandi
                        </h2>
                    </header>
                    <form action="<?= site_url('seller/profile/password') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="seller-password-fields">
                            <label for="current_password">Kata Sandi Lama</label>
                            <div class="seller-password-input">
                                <input id="current_password" name="current_password" type="password" placeholder="Masukkan kata sandi lama..." required>
                                <button type="button" data-password-toggle="current_password" aria-label="Tampilkan kata sandi lama">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 21 18-18"/></svg>
                                </button>
                            </div>

                            <label for="new_password">Kata Sandi Baru</label>
                            <div class="seller-password-input">
                                <input id="new_password" name="new_password" type="password" minlength="8" maxlength="72" placeholder="Masukkan kata sandi baru..." required>
                                <button type="button" data-password-toggle="new_password" aria-label="Tampilkan kata sandi baru">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 21 18-18"/></svg>
                                </button>
                            </div>

                            <label for="confirm_password">Konfirmasi Kata Sandi Baru</label>
                            <div class="seller-password-input">
                                <input id="confirm_password" name="confirm_password" type="password" minlength="8" maxlength="72" placeholder="Konfirmasi kata sandi baru..." required>
                                <button type="button" data-password-toggle="confirm_password" aria-label="Tampilkan konfirmasi kata sandi">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="m3 21 18-18"/></svg>
                                </button>
                            </div>
                        </div>
                        <button class="seller-password-submit" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M7 10V7a5 5 0 0 1 10 0v3"/></svg>
                            Ubah Kata Sandi
                        </button>
                    </form>
                </section>
            </div>
        </main>

        <footer class="seller-footer">
            <span>© <?= date('Y') ?> SakuJajan. All rights reserved.</span>
            <span>Penjual | <a href="<?= site_url('/') ?>">SakuJajan</a></span>
        </footer>
    </div>
</div>
<script>
document.getElementById('photo').addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (!file) return;

    const imageUrl = URL.createObjectURL(file);
    const profileImage = document.createElement('img');
    profileImage.alt = 'Pratinjau foto profil';
    profileImage.src = imageUrl;
    document.getElementById('profile-photo-preview').replaceChildren(profileImage);

    const sidebarAvatar = document.querySelector('.seller-avatar');
    if (sidebarAvatar) {
        const sidebarImage = document.createElement('img');
        sidebarImage.alt = '';
        sidebarImage.src = imageUrl;
        sidebarAvatar.replaceChildren(sidebarImage);
    }
});

document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(button.dataset.passwordToggle);
        input.type = input.type === 'password' ? 'text' : 'password';
    });
});
</script>
</body>
</html>
