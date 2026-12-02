<?php

include '../config/koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id == '') {
    header("Location: ../home.php?page=produk");
    exit;
}


// ========================================
// PROSES HAPUS PRODUK
// ========================================

$query = mysqli_query(
    $koneksi,
    "DELETE FROM produk WHERE id_produk='$id'"
);


// ========================================
// REDIRECT
// ========================================

if ($query) {

    header("Location: ../home.php?page=produk&hapus=berhasil");

} else {

    header("Location: ../home.php?page=produk&hapus=gagal");

}

exit;

?>