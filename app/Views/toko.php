<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko - SakuJajan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/landing.css') ?>">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; }
        .toko { flex: 1; width: 100%; max-width: none; padding: 0 0 56px; }
        .toko__banner {
            min-height: 330px;
            display: grid;
            grid-template-columns: minmax(340px, 1fr) minmax(420px, 1.25fr);
            align-items: center;
            gap: 24px;
            padding: 34px max(24px, calc((100vw - 1200px) / 2));
            background: #eef4ff;
            overflow: hidden;
        }
        .toko__copy { position: relative; z-index: 2; }
        .toko__judul { margin: 0 0 18px; font-size: 64px; line-height: 1; color: var(--navy); position: relative; width: fit-content; }
        .toko__judul::after { content: ""; position: absolute; left: 0; bottom: -14px; width: 84%; height: 7px; border-radius: 50%; background: #79a8ef; transform: rotate(-4deg); }
        .toko__lead { max-width: 510px; margin: 24px 0 18px; color: #153b91; font-size: 20px; font-weight: 600; line-height: 1.35; }
        .toko__search { display: flex; align-items: center; width: min(440px, 100%); height: 52px; padding: 0 16px; border: 2px solid #c9d8f4; border-radius: 28px; background: #fff; }
        .toko__search svg { width: 25px; margin-right: 10px; color: #173b8e; }
        .toko__search input { width: 100%; border: 0; outline: 0; color: var(--navy); background: transparent; font: inherit; font-size: 16px; }
        .toko__search input::placeholder { color: #a6b1c8; }
        .toko__banner-image { width: 100%; height: 280px; object-fit: cover; object-position: center; border-radius: 32px 0 0 32px; background: #dce8ff; }
        .toko__controls { display: flex; align-items: center; gap: 12px; max-width: 1200px; margin: 0 auto; padding: 28px 24px 20px; }
        .toko__kategori { display: flex; flex: 1; gap: 10px; overflow-x: auto; scrollbar-width: none; }
        .toko__kategori::-webkit-scrollbar { display: none; }
        .toko__kategori button,
        .toko__urutkan { height: 52px; border: 2px solid #dce5f5; border-radius: 28px; background: #fff; color: #163e91; padding: 0 20px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; white-space: nowrap; font: inherit; font-weight: 600; cursor: pointer; }
        .toko__kategori button.aktif { border-color: #163f97; background: #163f97; color: #fff; }
        .toko__kategori svg { width: 23px; height: 23px; }
        .toko__urutkan { margin-left: auto; }
        .toko__urutkan svg { width: 18px; }
        .toko-kosong {
            min-height: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 16px 24px 24px;
            position: relative;
            overflow: hidden;
        }
        .toko-kosong::before,
        .toko-kosong::after {
            content: "";
            position: absolute;
            bottom: -88px;
            width: 340px;
            height: 160px;
            border-radius: 50%;
            background: #dce8ff;
            z-index: -1;
        }
        .toko-kosong::before { left: -130px; transform: rotate(12deg); }
        .toko-kosong::after { right: -130px; transform: rotate(-12deg); }
        .toko-kosong__ilustrasi { width: 230px; height: auto; margin-bottom: 2px; }
        .toko-kosong h2 { margin: 0 0 4px; font-size: clamp(28px, 3vw, 38px); line-height: 1.12; color: var(--navy); }
        .toko-kosong p { margin: 0; max-width: 760px; color: #1d4b9f; font-size: clamp(15px, 1.8vw, 18px); font-weight: 600; }
        .toko__produk {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px 12px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }
        .produk-kartu {
            border: 1px solid #dfe7f5;
            border-radius: 18px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(27, 62, 126, .08);
            transition: transform .2s, box-shadow .2s;
        }
        .produk-kartu:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(27, 62, 126, .14); }
        .produk-kartu__gambar { width: 100%; height: 180px; object-fit: cover; background: #eef4ff; display: block; }
        .produk-kartu__isi { padding: 16px; }
        .produk-kartu__kategori { display: inline-block; margin-bottom: 7px; color: #4d70ad; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .produk-kartu h3 { margin: 0 0 6px; color: var(--navy); font-size: 17px; }
        .produk-kartu p { min-height: 42px; margin: 0 0 12px; color: #687796; font-size: 13px; }
        .produk-kartu__bawah { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .produk-kartu__harga { color: #16449e; font-size: 17px; font-weight: 800; }
        .produk-kartu__stok { color: #687796; font-size: 12px; }
        .produk-kartu__aksi { display: flex; gap: 8px; margin-top: 14px; }
        .produk-kartu__aksi form { flex: 1; }
        .produk-kartu__beli,
        .produk-kartu__jumlah { height: 40px; border-radius: 20px; font: inherit; font-weight: 700; }
        .produk-kartu__jumlah { width: 62px; border: 1px solid #dfe7f5; text-align: center; color: var(--navy); }
        .produk-kartu__beli { width: 100%; border: 0; background: var(--navy); color: #fff; cursor: pointer; }
        .toko__pesan { max-width: 1200px; margin: 18px auto -8px; padding: 12px 18px; border-radius: 12px; background: #dcf5e6; color: #087a3d; }
        .toko__pesan--error { background: #fde4e4; color: #b91c1c; }
        .produk-kosong-hasil { max-width: 1200px; margin: 0 auto; padding: 30px 24px; text-align: center; color: #687796; }
        @media (max-width: 960px) { .toko__produk { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 720px) {
            .toko { padding-bottom: 32px; }
            .toko__banner { grid-template-columns: 1fr; min-height: 350px; padding: 28px 16px 24px; }
            .toko__judul { font-size: 48px; }
            .toko__lead { font-size: 16px; margin-top: 20px; }
            .toko__search { height: 48px; }
            .toko__banner-image { height: 190px; border-radius: 20px; }
            .toko__controls { padding: 20px 16px 12px; align-items: flex-start; }
            .toko__kategori button { height: 46px; padding: 0 15px; }
            .toko__urutkan { height: 46px; padding: 0 14px; }
            .toko-kosong { min-height: 280px; }
            .toko-kosong__ilustrasi { width: 190px; }
            .toko__produk { grid-template-columns: repeat(2, minmax(0, 1fr)); padding: 0 16px; gap: 12px; }
            .produk-kartu__gambar { height: 140px; }
            .produk-kartu__isi { padding: 12px; }
        }
    </style>
</head>
<body>

<?= view('navbar') ?>
<main class="toko container">
    <?php if (session('success')) : ?><div class="toko__pesan"><?= esc(session('success')) ?></div><?php endif ?>
    <?php if (session('error')) : ?><div class="toko__pesan toko__pesan--error"><?= esc(session('error')) ?></div><?php endif ?>
    <section class="toko__banner">
        <div class="toko__copy">
            <h1 class="toko__judul">Toko</h1>
            <p class="toko__lead">Temukan berbagai makanan dan minuman favoritmu di sini!</p>
            <label class="toko__search" for="cari-produk">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input id="cari-produk" type="search" placeholder="Cari produk...">
            </label>
        </div>
        <img class="toko__banner-image" src="<?= base_url('assets/dashboard/hero.jpg') ?>" alt="Makanan dan minuman favorit">
    </section>

    <section class="toko__controls" aria-label="Filter produk">
        <div class="toko__kategori">
            <button class="aktif" type="button" data-kategori="semua">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Semua
            </button>
            <button type="button" data-kategori="minuman">🥤&nbsp; Minuman</button>
            <button type="button" data-kategori="makanan">🍔&nbsp; Makanan</button>
            <button type="button" data-kategori="snack">🍱&nbsp; Snack</button>
        </div>
        <button class="toko__urutkan" type="button" id="urutkan-produk">Urutkan
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m7 10 5 5 5-5"/></svg>
        </button>
    </section>

    <?php if (empty($produk)) : ?>
    <section class="toko-kosong" aria-live="polite">
        <svg class="toko-kosong__ilustrasi" viewBox="0 0 260 210" role="img" aria-label="Keranjang belanja kosong">
            <ellipse cx="130" cy="190" rx="92" ry="12" fill="#eef4ff"/>
            <path d="M38 58h22l25 96h102l24-76H78" fill="none" stroke="#2d73e8" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="94" cy="174" r="10" fill="#163f97"/>
            <circle cx="174" cy="174" r="10" fill="#163f97"/>
            <path d="m82 82 99 0M95 110h74M108 138h48" fill="none" stroke="#80aaf0" stroke-width="9" stroke-linecap="round"/>
            <path d="m210 49 8 18 19 8-19 8-8 18-8-18-19-8 19-8Z" fill="#2d73e8"/>
            <circle cx="40" cy="34" r="19" fill="#dfeaff"/>
            <path d="M29 34c0-10 15-14 20-5 4-8 17-5 17 4 0 8-9 10-17 10H35c-10 0-12-5-6-9Z" fill="#fff"/>
        </svg>
        <h2>Belum Ada Produk di Toko</h2>
        <p>Yuk, tunggu penjual menambahkan produk ya!</p>
    </section>
    <?php else : ?>
    <section class="toko__produk" aria-label="Daftar produk">
        <?php foreach ($produk as $item) : ?>
            <?php
            $kategori = (string) $item['category'];
            $kategoriFilter = strtolower($kategori) === 'makanan' ? 'makanan' : (strtolower($kategori) === 'minuman' ? 'minuman' : 'snack');
            ?>
            <article class="produk-kartu" data-nama="<?= esc(strtolower($item['name']), 'attr') ?>" data-kategori="<?= $kategoriFilter ?>">
                <img class="produk-kartu__gambar" src="<?= esc(base_url($item['image']), 'attr') ?>" alt="<?= esc($item['name'], 'attr') ?>">
                <div class="produk-kartu__isi">
                    <span class="produk-kartu__kategori"><?= esc($kategori) ?></span>
                    <h3><?= esc($item['name']) ?></h3>
                    <p><?= esc((string) ($item['description'] ?? '')) ?></p>
                    <div class="produk-kartu__bawah">
                        <span class="produk-kartu__harga">Rp<?= number_format((float) $item['price'], 0, ',', '.') ?></span>
                        <span class="produk-kartu__stok">Stok <?= (int) $item['stock'] ?></span>
                    </div>
                    <?php if (session('logged_in')) : ?>
                    <div class="produk-kartu__aksi">
                        <form action="<?= site_url('keranjang/add') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                            <input class="produk-kartu__jumlah" type="number" name="quantity" value="1" min="1" max="<?= (int) $item['stock'] ?>" aria-label="Jumlah <?= esc($item['name'], 'attr') ?>">
                            <button class="produk-kartu__beli" type="submit">Tambah ke Keranjang</button>
                        </form>
                    </div>
                    <?php else : ?>
                    <div class="produk-kartu__aksi"><a class="produk-kartu__beli" style="display:grid;place-items:center" href="<?= site_url('login') ?>">Login untuk Membeli</a></div>
                    <?php endif ?>
                </div>
            </article>
        <?php endforeach ?>
    </section>
    <div class="produk-kosong-hasil" hidden>Tidak ada produk yang cocok dengan pencarian.</div>
    <?php endif ?>
</main>

<footer class="footer">
    <div class="container footer__inner">
        <strong>SakuJajan</strong>
        <span class="footer__tag">Belanja jajan di kantin sekolah jadi lebih praktis!</span>
        <span class="footer__copy">&copy; <?= date('Y') ?> SakuJajan. All rights reserved.</span>
    </div>
</footer>

<script>
document.querySelectorAll('.toko__kategori button').forEach(function (button) {
    button.addEventListener('click', function () {
        document.querySelectorAll('.toko__kategori button').forEach(function (item) {
            item.classList.remove('aktif');
        });
        button.classList.add('aktif');
        filterProduk();
    });
});

var cariProduk = document.getElementById('cari-produk');
if (cariProduk) {
    cariProduk.addEventListener('input', filterProduk);
}

function filterProduk() {
    var aktif = document.querySelector('.toko__kategori button.aktif');
    var kategori = aktif ? aktif.dataset.kategori : 'semua';
    var kata = cariProduk ? cariProduk.value.trim().toLowerCase() : '';
    var tampil = 0;

    document.querySelectorAll('.produk-kartu').forEach(function (kartu) {
        var cocokKategori = kategori === 'semua' || kartu.dataset.kategori === kategori;
        var cocokNama = kartu.dataset.nama.includes(kata);
        var terlihat = cocokKategori && cocokNama;
        kartu.hidden = !terlihat;
        if (terlihat) tampil++;
    });

    var kosong = document.querySelector('.produk-kosong-hasil');
    if (kosong) kosong.hidden = tampil > 0;
}

var urutan = 'terbaru';
var urutanAsli = [];
var daftarProduk = document.querySelector('.toko__produk');
if (daftarProduk) urutanAsli = Array.from(daftarProduk.querySelectorAll('.produk-kartu'));
document.getElementById('urutkan-produk').addEventListener('click', function () {
    var daftar = document.querySelector('.toko__produk');
    if (!daftar) return;
    urutan = urutan === 'terbaru' ? 'nama' : 'terbaru';
    var kartu = urutan === 'nama'
        ? Array.from(daftar.querySelectorAll('.produk-kartu')).sort(function (a, b) { return a.dataset.nama.localeCompare(b.dataset.nama); })
        : urutanAsli.slice();
    kartu.forEach(function (item) { daftar.appendChild(item); });
    this.childNodes[0].nodeValue = urutan === 'nama' ? 'Nama A-Z ' : 'Urutkan ';
});
</script>

</body>
</html>