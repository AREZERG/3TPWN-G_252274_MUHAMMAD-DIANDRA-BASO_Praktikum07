<?php
const NAMA_APLIKASI = "Perpus Mini";

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

function labelTahun(int $tahun): string
{
    $dekade = intdiv($tahun, 10) * 10;
    return $dekade . "-an";
}

function cariBuku(array $daftar, string $kata): array
{
    $kata = strtolower(trim($kata));

    if ($kata === "") {
        return $daftar;
    }

    return array_filter($daftar, function (array $b) use ($kata): bool {
        $judul = strtolower($b["judul"]);
        $penulis = strtolower($b["penulis"]);

        return str_contains($judul, $kata) || str_contains($penulis, $kata);
    });
}

function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");
    return date("d-m-Y");
}


function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT id, nama FROM kategori ORDER BY nama"
    );

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $kunci = "", string $urut = "judul"): array
{
    $pola = "%" . $kunci . "%";

    $daftarUrut = [
    "judul" => "b.judul ASC",
    "tahun" => "b.tahun DESC",
    "stok" => "b.stok ASC"
    ];

    $urutan = $daftarUrut[$urut] ?? $daftarUrut["judul"];

    $sql = "SELECT b.id, b.judul, b.penulis,
                   b.tahun, b.stok, b.rak, k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY $urutan";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiss",
        $kategoriId,
        $kategoriId,
        $pola,
        $pola
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    mysqli_stmt_close($stmt);

    return $daftar;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul,
                COALESCE(SUM(stok), 0) AS stok
         FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}

function ambilJumlahBukuPerKategori(mysqli $koneksi): array
{
    $sql = "SELECT k.id, k.nama, COUNT(b.id) AS jumlah_buku
            FROM kategori k
            LEFT JOIN buku b ON b.kategori_id = k.id
            GROUP BY k.id, k.nama
            ORDER BY k.nama";

    $hasil = mysqli_query($koneksi, $sql);

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}