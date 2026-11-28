<?php
require __DIR__ . "/auth.php";

require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kataCari = trim($_GET["cari"] ?? "");
$urut = $_GET["urut"] ?? "judul";

$pilihanUrut = ["judul", "tahun", "stok"];

if (!in_array($urut, $pilihanUrut, true)) {
    $urut = "judul";
}
$pesan = "";
$kategori = [];
$buku = [];
$ringkasan = ["judul" => 0, "stok" => 0];

// Pesan setelah berhasil menambahkan buku
if (($_GET["status"] ?? "") === "tambah") {
    $pesan = "Buku berhasil ditambahkan!";
}

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kataCari, $urut);

    $ringkasan = ambilRingkasan($koneksi);

    $jumlahHasil = count($buku);

} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
    $jumlahHasil = 0;
}

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <section class="kartu-katalog">

        <h1><?= htmlspecialchars($judulHalaman) ?></h1>

        <p class="ringkas">
            Menampilkan <?= $jumlahHasil ?> judul.
        </p>

        <?php if ($pesan !== ""): ?>
            <p class="pesan-error">
                <?= htmlspecialchars($pesan) ?>
            </p>

        <?php elseif ($jumlahHasil === 0): ?>
            <p class="pesan-kosong">
                Belum ada buku pada kategori ini.
            </p>

        <?php else: ?>

            <div class="tabel-wrapper">
                <table class="tabel-data">

                    <caption>
                        Koleksi <?= htmlspecialchars(NAMA_APLIKASI) ?>
                    </caption>

                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Rak</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($buku as $b): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($b["judul"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($b["penulis"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($b["rak"], ENT_QUOTES, "UTF-8") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($b["kategori"]) ?>
                                </td>

                                <td>
                                    <?= (int) $b["tahun"] ?>
                                    <span class="dekade">
                                        (<?= labelTahun((int) $b["tahun"]) ?>)
                                    </span>
                                </td>

                                <td>
                                    <?= (int) $b["stok"] ?>
                                    &middot;
                                    <?= labelStok((int) $b["stok"]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

    </section>

    <?php require __DIR__ . "/partials/sidebar.php"; ?>

</main>

<?php require __DIR__ . "/partials/footer.php"; ?>