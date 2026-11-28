<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Daftar Kategori";

$daftarKategori = ambilJumlahBukuPerKategori($koneksi);

require __DIR__ . "/partials/header.php";
?>

<main class="konten">
    <section class="kartu-katalog">
        <h1>Daftar Kategori Buku</h1>

        <div class="tabel-wrapper">
            <table class="tabel-data">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kategori</th>
                        <th>Jumlah Buku</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($daftarKategori as $i => $kategori): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($kategori["nama"], ENT_QUOTES, "UTF-8") ?>
                            </td>
                            <td>
                                <?= (int) $kategori["jumlah_buku"] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . "/partials/footer.php"; ?>