<?php

include "../config/koneksi.php";

if(isset($_POST['update'])){

    $id   = $_POST['id_kategori'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_kategori']);

    if($nama == ""){

        echo "
        <script>
            alert('Nama kategori tidak boleh kosong!');
            window.history.back();
        </script>
        ";

        exit;
    }

    $query = mysqli_query($koneksi,
    "UPDATE kategori
    SET nama_kategori='$nama'
    WHERE id_kategori='$id'");

    if($query){

        echo "
        <script>
            alert('Kategori berhasil diubah!');
            window.location='../home.php?page=kategori';
        </script>
        ";

    }else{

        echo "
        <script>
            alert('Kategori gagal diubah!');
            window.history.back();
        </script>
        ";

    }

}

?>