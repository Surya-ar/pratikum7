<?php
require_once "koneksi.php";
require_once "fungsi.php";

$errors = [];
$nama = "";
$kategori = "";
$harga = "";
$stok = "";
$deskripsi = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Ambil data dari form
    $nama = trim($_POST["nama_produk"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $harga = trim($_POST["harga"] ?? "");
    $stok = trim($_POST["stok"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    // 2. Validasi data
    if ($nama === "") {
        $errors[] = "Nama produk wajib diisi.";
    }
    if ($kategori === "") {
        $errors[] = "Kategori wajib dipilih.";
    }
    if ($harga === "" || !is_numeric($harga) || (float) $harga < 0) {
        $errors[] = "Harga harus berupa angka dan tidak boleh negatif.";
    }
    if ($stok === "" || filter_var($stok, FILTER_VALIDATE_INT) === false || (int) $stok < 0) {
        $errors[] = "Stok harus berupa bilangan bulat dan tidak boleh negatif.";
    }

    // 3. Proses INSERT menggunakan prepared statement
    if (count($errors) === 0) {
        $sql = "INSERT INTO produk (nama_produk, kategori, harga, stok, deskripsi)
                VALUES (:nama_produk, :kategori, :harga, :stok, :deskripsi)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            "nama_produk" => $nama,
            "kategori" => $kategori,
            "harga" => $harga,
            "stok" => $stok,
            "deskripsi" => $deskripsi
        ]);

        // 4. PRG: redirect setelah INSERT agar form tidak terkirim ulang saat refresh
        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - TechStore</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="index.php">⚡ TechStore</a>
        <a class="back-link" href="index.php">← Kembali ke produk</a>
    </div>
</header>

<main class="container form-container">
    <section class="form-card">
        <p class="eyebrow">INVENTARIS TOKO</p>
        <h1>Tambah Produk</h1>
        <p class="muted">Isi informasi produk yang akan dijual di TechStore.</p>

        <?php if (count($errors) > 0): ?>
            <div class="alert error">
                <strong>Periksa kembali:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="tambah.php">
            <div class="field">
                <label for="nama_produk">Nama produk</label>
                <input id="nama_produk" name="nama_produk" type="text"
                       maxlength="150" value="<?= e($nama) ?>" required
                       placeholder="Contoh: Mechanical Keyboard K87">
            </div>

            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach (["Laptop", "Keyboard", "Mouse", "Headset", "Monitor", "Webcam", "Aksesori"] as $pilihan): ?>
                        <option value="<?= e($pilihan) ?>" <?= $kategori === $pilihan ? "selected" : "" ?>>
                            <?= e($pilihan) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" name="harga" type="number" min="0" step="0.01"
                           value="<?= e($harga) ?>" required placeholder="350000">
                </div>
                <div class="field">
                    <label for="stok">Stok</label>
                    <input id="stok" name="stok" type="number" min="0" step="1"
                           value="<?= e($stok) ?>" required placeholder="10">
                </div>
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi produk</label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          placeholder="Tuliskan deskripsi singkat produk..."><?= e($deskripsi) ?></textarea>
            </div>

            <div class="form-actions">
                <a class="button secondary" href="index.php">Batal</a>
                <button class="button primary" type="submit">Simpan Produk</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
