<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menunggu Persetujuan - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
    <style>
        *{box-sizing:border-box}
        body{min-height:100vh;margin:0;display:grid;place-items:center;padding:24px;background:#f4f7fc;color:#102d70;font-family:Poppins,sans-serif}
        main{width:min(100%,520px);padding:40px 32px;text-align:center;background:#fff;border:1px solid #e1e8f4;border-radius:22px;box-shadow:0 12px 36px #163f9712}
        .icon{width:76px;height:76px;margin:0 auto 18px;display:grid;place-items:center;border-radius:50%;background:#e8f0ff;font-size:36px}
        h1{margin:0 0 10px;font-size:26px}
        p{margin:0;color:#58698b;line-height:1.7}
        strong{color:#102d70}
        a{display:inline-block;margin-top:24px;padding:10px 24px;border-radius:28px;background:#102d70;color:#fff;text-decoration:none;font-weight:600}
    </style>
</head>
<body>
<main>
    <?php if ((int) ($sellerApproved ?? 0) === 2) : ?>
        <div class="icon" aria-hidden="true">✕</div>
        <h1>Pendaftaran Penjual Ditolak</h1>
        <p>Halo <strong><?= esc($sellerName) ?></strong>, permohonan akun penjual kamu ditolak oleh admin.</p>
    <?php else : ?>
        <div class="icon" aria-hidden="true">⌛</div>
        <h1>Menunggu Persetujuan Admin</h1>
        <p>Halo <strong><?= esc($sellerName) ?></strong>, pendaftaran akun penjual kamu sedang ditinjau. Dashboard penjual akan terbuka setelah admin menyetujui akunmu.</p>
    <?php endif ?>
    <a href="<?= site_url('logout') ?>">Keluar</a>
</main>
</body>
</html>
