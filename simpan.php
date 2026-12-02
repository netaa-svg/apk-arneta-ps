
<?php

session_start();

include "../config/koneksi.php";


// ========================================
// CEK KERANJANG
// ========================================

if (
    !isset($_SESSION['keranjang'])
    ||
    count($_SESSION['keranjang']) == 0
) {

    echo "
    <script>
        alert('Keranjang masih kosong!');
        window.location='../home.php?page=transaksi_tambah';
    </script>
    ";

    exit;
}


// ========================================
// HITUNG TOTAL
// ========================================

$total_harga = 0;

foreach ($_SESSION['keranjang'] as $item) {

    $total_harga +=
        $item['harga'] *
        $item['jumlah'];
}


// ========================================
// SIMPAN TRANSAKSI
// ========================================

$tanggal = date('Y-m-d H:i:s');

$queryTransaksi = mysqli_query(
    $koneksi,
    "
    INSERT INTO transaksi
    (
        tanggal,
        total_harga
    )
    VALUES
    (
        '$tanggal',
        '$total_harga'
    )
    "
);


// CEK TRANSAKSI BERHASIL

if (!$queryTransaksi) {

    die(
        "Gagal menyimpan transaksi: "
        . mysqli_error($koneksi)
    );
}


// ========================================
// AMBIL ID TRANSAKSI
// ========================================

$id_transaksi = mysqli_insert_id($koneksi);


// ========================================
// SIMPAN DETAIL TRANSAKSI
// + KURANGI STOK
// ========================================

foreach ($_SESSION['keranjang'] as $item) {

    $id_produk   = $item['id_produk'];
    $nama_produk = $item['nama'];
    $jumlah      = $item['jumlah'];
    $harga       = $item['harga'];
    $harga_modal = $item['harga_modal'];

    $subtotal =
        $harga *
        $jumlah;


    // -------------------------------
    // SIMPAN DETAIL
    // -------------------------------

    $queryDetail = mysqli_query(
        $koneksi,
        "
        INSERT INTO detail_transaksi
        (
            id_transaksi,
            id_produk,
            nama_produk,
            jumlah,
            harga,
            harga_modal,
            subtotal
        )
        VALUES
        (
            '$id_transaksi',
            '$id_produk',
            '$nama_produk',
            '$jumlah',
            '$harga',
            '$harga_modal',
            '$subtotal'
        )
        "
    );


    if (!$queryDetail) {

        die(
            "Gagal menyimpan detail transaksi: "
            . mysqli_error($koneksi)
        );
    }


    // -------------------------------
    // KURANGI STOK PRODUK
    // -------------------------------

    $queryStok = mysqli_query(
        $koneksi,
        "
        UPDATE produk
        SET stok = stok - $jumlah
        WHERE id_produk = '$id_produk'
        "
    );


    if (!$queryStok) {

        die(
            "Gagal mengurangi stok: "
            . mysqli_error($koneksi)
        );
    }
}


// ========================================
// KOSONGKAN KERANJANG
// ========================================

unset($_SESSION['keranjang']);


// ========================================
// KEMBALI KE DATA TRANSAKSI
// ========================================

echo "
<script>
    alert('Transaksi berhasil disimpan!');
    window.location='../home.php?page=transaksi';
</script>
";

exit;

?>
