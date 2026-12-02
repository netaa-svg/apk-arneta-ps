<?php

// ======================================================
// SESSION
// ======================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ======================================================
// KONEKSI DATABASE
// ======================================================
require_once "../config/koneksi.php";

// ======================================================
// HANYA TERIMA POST
// ======================================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../home.php?page=transaksi_tambah");
    exit;
}

// ======================================================
// AKSI
// ======================================================
$aksi = $_POST['aksi'] ?? '';

// ======================================================
// PASTIKAN KERANJANG ADA
// ======================================================
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// ======================================================
// FUNGSI PESAN ERROR
// ======================================================
function pesanError($pesan)
{
    $pesan = htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8');

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Peringatan</title>

        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

        <style>
            body {
                background: #FEFAE0;
                font-family: Arial, sans-serif;
            }
        </style>
    </head>
    <body>

    <script>
        Swal.fire({
            title: 'Oops!',
            text: '{$pesan}',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#E88FA3',
            background: '#FEFAE0',
            color: '#5F5145'
        }).then(() => {
            window.location.href = '../home.php?page=transaksi_tambah';
        });
    </script>

    </body>
    </html>
    ";

    exit;
}

// ======================================================
// TAMBAH PRODUK
// ======================================================
if ($aksi === 'tambah') {

    $id_produk = (int) ($_POST['id_produk'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 1);

    if ($jumlah < 1) {
        $jumlah = 1;
    }

    // --------------------------------------------------
    // Validasi ID produk
    // --------------------------------------------------
    if ($id_produk <= 0) {
        pesanError('Produk tidak valid!');
    }

    // --------------------------------------------------
    // Ambil produk
    // --------------------------------------------------
    $queryProduk = mysqli_query($koneksi, "
        SELECT
            id_produk,
            nama_produk,
            harga,
            harga_modal,
            stok
        FROM produk
        WHERE id_produk = $id_produk
        LIMIT 1
    ");

    if (!$queryProduk) {
        die(
            "Query produk gagal: " .
            mysqli_error($koneksi)
        );
    }

    $produk = mysqli_fetch_assoc($queryProduk);

    // --------------------------------------------------
    // Produk tidak ditemukan
    // --------------------------------------------------
    if (!$produk) {
        pesanError('Produk tidak ditemukan!');
    }

    // --------------------------------------------------
    // Stok habis
    // --------------------------------------------------
    if ((int) $produk['stok'] <= 0) {
        pesanError('Stok produk ini habis!');
    }

    // --------------------------------------------------
    // Cek produk sudah ada di keranjang
    // --------------------------------------------------
    $produkSudahAda = false;

    foreach ($_SESSION['keranjang'] as $key => $item) {

        if (
            isset($item['id_produk']) &&
            (int) $item['id_produk'] === $id_produk
        ) {

            $jumlahLama = (int) ($item['jumlah'] ?? 0);
            $jumlahBaru = $jumlahLama + $jumlah;

            // --------------------------------------------------
            // Cek stok
            // --------------------------------------------------
            if ($jumlahBaru > (int) $produk['stok']) {
                pesanError(
                    'Jumlah melebihi stok yang tersedia!'
                );
            }

            $_SESSION['keranjang'][$key]['jumlah'] = $jumlahBaru;

            $produkSudahAda = true;
            break;
        }
    }

    // --------------------------------------------------
    // Produk belum ada di keranjang
    // --------------------------------------------------
    if (!$produkSudahAda) {

        if ($jumlah > (int) $produk['stok']) {
            pesanError(
                'Jumlah melebihi stok yang tersedia!'
            );
        }

        $_SESSION['keranjang'][] = [
            'id_produk' => (int) $produk['id_produk'],
            'nama' => $produk['nama_produk'],
            'harga' => (int) $produk['harga'],
            'harga_modal' => (int) $produk['harga_modal'],
            'jumlah' => $jumlah
        ];
    }

    // --------------------------------------------------
    // Kembali ke halaman transaksi
    // --------------------------------------------------
    header(
        "Location: ../home.php?page=transaksi_tambah"
    );
    exit;
}

// ======================================================
// UBAH JUMLAH
// ======================================================
if ($aksi === 'ubah') {

    $key = $_POST['key'] ?? '';
    $jumlah = (int) ($_POST['jumlah'] ?? 1);

    // --------------------------------------------------
    // Cek item keranjang
    // --------------------------------------------------
    if (!isset($_SESSION['keranjang'][$key])) {
        header(
            "Location: ../home.php?page=transaksi_tambah"
        );
        exit;
    }

    if ($jumlah < 1) {
        $jumlah = 1;
    }

    $id_produk = (int) $_SESSION['keranjang'][$key]['id_produk'];

    // --------------------------------------------------
    // Cek stok terbaru
    // --------------------------------------------------
    $queryStok = mysqli_query($koneksi, "
        SELECT stok
        FROM produk
        WHERE id_produk = $id_produk
        LIMIT 1
    ");

    if (!$queryStok) {
        die(
            "Query stok gagal: " .
            mysqli_error($koneksi)
        );
    }

    $stokData = mysqli_fetch_assoc($queryStok);

    // --------------------------------------------------
    // Validasi stok
    // --------------------------------------------------
    if (
        !$stokData ||
        $jumlah > (int) $stokData['stok']
    ) {
        pesanError(
            'Jumlah melebihi stok yang tersedia!'
        );
    }

    // --------------------------------------------------
    // Update jumlah
    // --------------------------------------------------
    $_SESSION['keranjang'][$key]['jumlah'] = $jumlah;

    header(
        "Location: ../home.php?page=transaksi_tambah"
    );
    exit;
}

// ======================================================
// HAPUS ITEM
// ======================================================
if ($aksi === 'hapus') {

    $key = $_POST['key'] ?? '';

    if (isset($_SESSION['keranjang'][$key])) {

        unset($_SESSION['keranjang'][$key]);

        $_SESSION['keranjang'] = array_values(
            $_SESSION['keranjang']
        );
    }

    header(
        "Location: ../home.php?page=transaksi_tambah"
    );
    exit;
}

// ======================================================
// KOSONGKAN KERANJANG
// ======================================================
if ($aksi === 'kosongkan') {

    unset($_SESSION['keranjang']);

    header(
        "Location: ../home.php?page=transaksi_tambah"
    );
    exit;
}

// ======================================================
// AKSI TIDAK DIKENAL
// ======================================================
header(
    "Location: ../home.php?page=transaksi_tambah"
);

exit;

?>