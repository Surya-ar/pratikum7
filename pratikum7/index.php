<?php
require_once "koneksi.php";
require_once "fungsi.php";

$stmt = $pdo->query("SELECT * FROM produk ORDER BY dibuat_pada DESC");
$produk = $stmt->fetchAll();

$totalProduk = count($produk);
$totalStok = 0;
foreach ($produk as $item) {
    $totalStok += (int) $item["stok"];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Manajemen Produk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="index.php">⚡ TechStore</a>
        <span class="nav-caption">Sistem Manajemen Produk</span>
    </div>
</header>

<main class="container">
    <section class="hero">
        <div>
            <p class="eyebrow">DASHBOARD TOKO ELEKTRONIK</p>
            <h1>Kelola produk tokomu.</h1>
            <p class="muted">Data produk tersimpan di database MySQL dan diakses menggunakan PHP PDO.</p>
        </div>
        <a class="button primary" href="tambah.php">+ Tambah Produk</a>
    </section>

    <?php if (isset($_GET["sukses"])): ?>
        <div class="alert success">Produk berhasil ditambahkan.</div>
    <?php endif; ?>

    <section class="stats">
        <article class="stat">
            <span class="muted">Jenis produk</span>
            <strong><?= $totalProduk ?></strong>
        </article>
        <article class="stat">
            <span class="muted">Total stok tersedia</span>
            <strong><?= $totalStok ?></strong>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Daftar Produk</h2>
                <p class="muted">Produk yang tersimpan di database TechStore.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($produk) > 0): ?>
                    <?php foreach ($produk as $nomor => $item): ?>
                        <tr>
                            <td><?= $nomor + 1 ?></td>
                            <td class="product-name"><?= e($item["nama_produk"]) ?></td>
                            <td><span class="tag"><?= e($item["kategori"]) ?></span></td>
                            <td><?= rupiah($item["harga"]) ?></td>
                            <td>
                                <?php if ((int) $item["stok"] > 0): ?>
                                    <span class="stock"><?= (int) $item["stok"] ?> unit</span>
                                <?php else: ?>
                                    <span class="stock empty">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($item["deskripsi"] ?? "-") ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="empty-row">Belum ada produk.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
    <p class="footer-note">TechStore · Praktikum Pemrograman Web Pertemuan 7</p>
</main>
</body>
</html>
