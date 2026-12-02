<?php

// ======================================================
// CEK ID TRANSAKSI
// ======================================================

if (!isset($_GET['id']) || empty($_GET['id'])) {

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Peringatan</title>

        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>

    <body>

    <script>

        Swal.fire({
            title: 'ID Tidak Ditemukan',
            text: 'ID transaksi tidak ditemukan.',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#E88FA3',
            background: '#FEFAE0',
            color: '#5F5145'
        }).then(function() {

            window.location.href =
                'home.php?page=transaksi';

        });

    </script>

    </body>
    </html>
    ";

    exit;
}


// ======================================================
// AMBIL ID TRANSAKSI
// ======================================================

$id = mysqli_real_escape_string(
    $koneksi,
    $_GET['id']
);


// ======================================================
// HAPUS DETAIL TRANSAKSI
// ======================================================

$hapus_detail = mysqli_query(
    $koneksi,
    "
    DELETE FROM detail_transaksi
    WHERE id_transaksi='$id'
    "
);


// ======================================================
// CEK DETAIL BERHASIL DIHAPUS
// ======================================================

if (!$hapus_detail) {

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>

        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>

        <title>Gagal Menghapus</title>

        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    </head>

    <body>

    <script>

        Swal.fire({
            title: 'Gagal Menghapus',
            text: 'Detail transaksi tidak dapat dihapus.',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#E88FA3',
            background: '#FEFAE0',
            color: '#5F5145'
        }).then(function() {

            window.location.href =
                'home.php?page=transaksi';

        });

    </script>

    </body>
    </html>
    ";

    exit;
}


// ======================================================
// HAPUS TRANSAKSI UTAMA
// ======================================================

$hapus_transaksi = mysqli_query(
    $koneksi,
    "
    DELETE FROM transaksi
    WHERE id_transaksi='$id'
    "
);


// ======================================================
// HASIL
// ======================================================

if ($hapus_transaksi) {

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>

        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>

        <title>Transaksi Dihapus</title>

        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    </head>

    <body>

    <script>

        Swal.fire({
            title: 'Berhasil!',
            text: 'Transaksi berhasil dihapus.',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#DDA15E',
            background: '#FEFAE0',
            color: '#5F5145'
        }).then(function() {

            window.location.href =
                'home.php?page=transaksi';

        });

    </script>

    </body>
    </html>
    ";

} else {

    echo "
    <!DOCTYPE html>
    <html lang='id'>
    <head>

        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>

        <title>Gagal Menghapus</title>

        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    </head>

    <body>

    <script>

        Swal.fire({
            title: 'Gagal!',
            text: 'Transaksi gagal dihapus.',
            icon: 'error',
            confirmButtonText: 'OK',
            confirmButtonColor: '#E88FA3',
            background: '#FEFAE0',
            color: '#5F5145'
        }).then(function() {

            window.location.href =
                'home.php?page=transaksi';

        });

    </script>

    </body>
    </html>
    ";

}

exit;

?>