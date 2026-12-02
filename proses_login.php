```php
<?php

session_start();

include '../config/koneksi.php';


// ================= AMBIL PIN =================

$pin = $_POST['pin'];


// ================= AMBIL DATA USER =================

$query = mysqli_query($koneksi, "SELECT * FROM user LIMIT 1");


if(mysqli_num_rows($query) > 0){

    $data = mysqli_fetch_assoc($query);


    // ================= VERIFIKASI PIN =================

    if(password_verify($pin, $data['pin'])){

        $_SESSION['login'] = true;

        $_SESSION['id_user'] = $data['id_user'];

        $_SESSION['nama'] = $data['nama'];


        // PIN BENAR

        header("Location: ../home.php");

        exit;

    }else{

        // PIN SALAH

        header("Location: login.php?pesan=gagal");

        exit;

    }

}else{

    // DATA USER BELUM ADA

    header("Location: login.php?pesan=gagal");

    exit;

}
