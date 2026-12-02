```php
<?php

session_start();

include '../config/koneksi.php';


// ==================================================
// PROSES SIMPAN PIN
// ==================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pin = $_POST['pin'] ?? '';
    $konfirmasi_pin = $_POST['konfirmasi_pin'] ?? '';


    // ================= VALIDASI =================

    if ($pin === '' || $konfirmasi_pin === '') {

        header("Location: atur_pin.php?pesan=kosong");
        exit;

    }


    // PIN harus angka

    if (!ctype_digit($pin)) {

        header("Location: atur_pin.php?pesan=angka");
        exit;

    }


    // PIN 4-6 digit

    if (strlen($pin) < 4 || strlen($pin) > 6) {

        header("Location: atur_pin.php?pesan=panjang");
        exit;

    }


    // Konfirmasi harus sama

    if ($pin !== $konfirmasi_pin) {

        header("Location: atur_pin.php?pesan=beda");
        exit;

    }


    // ==================================================
    // HASH PIN
    // ==================================================

    $hash_pin = password_hash($pin, PASSWORD_DEFAULT);


    // ==================================================
    // CEK APAKAH DATA USER SUDAH ADA
    // ==================================================

    $cek = mysqli_query($koneksi, "SELECT id_user FROM user LIMIT 1");


    if (mysqli_num_rows($cek) > 0) {

        // ==============================================
        // UPDATE PIN USER YANG SUDAH ADA
        // ==============================================

        $data = mysqli_fetch_assoc($cek);

        $id_user = $data['id_user'];

        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE user SET pin = ? WHERE id_user = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $hash_pin,
            $id_user
        );

        $berhasil = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

    } else {

        // ==============================================
        // JIKA USER BELUM ADA, BUAT USER BARU
        // ==============================================

        $nama = "Ayah";

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO user (nama, pin, created_at)
             VALUES (?, ?, NOW())"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $nama,
            $hash_pin
        );

        $berhasil = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

    }


    // ==================================================
    // HASIL
    // ==================================================

    if ($berhasil) {

        header("Location: atur_pin.php?pesan=berhasil");
        exit;

    } else {

        header("Location: atur_pin.php?pesan=error");
        exit;

    }

}

?>


<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Atur PIN | APK ARNETA P.S</title>


<!-- BOOTSTRAP -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- BOOTSTRAP ICON -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
rel="stylesheet">


<!-- POPPINS -->

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">


<style>

:root{

    --mint:#D8E2DC;

    --cream:#FFE5D9;

    --pink:#FFCAD4;

    --rose:#F4ACB7;

    --brown:#9D8189;

}


*{

    font-family:'Poppins',sans-serif;

}


body{

    height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

    overflow:hidden;

    background:linear-gradient(
        135deg,
        var(--mint),
        var(--cream),
        var(--pink)
    );

    position:relative;

}


/* ==================================================
   BLOB BACKGROUND
================================================== */

.blob1{

    position:absolute;

    width:450px;

    height:450px;

    background:rgba(255,255,255,.25);

    border-radius:50%;

    top:-120px;

    left:-120px;

    filter:blur(20px);

}


.blob2{

    position:absolute;

    width:380px;

    height:380px;

    background:rgba(255,255,255,.3);

    border-radius:50%;

    bottom:-120px;

    right:-100px;

    filter:blur(20px);

}


/* ==================================================
   CARD
================================================== */

.card{

    width:430px;

    border:none;

    border-radius:30px;

    padding:35px;

    background:rgba(255,255,255,.85);

    backdrop-filter:blur(20px);

    box-shadow:0 20px 45px rgba(0,0,0,.12);

    z-index:5;

    animation:fade .8s;

}


@keyframes fade{

    from{

        opacity:0;

        transform:translateY(30px);

    }

    to{

        opacity:1;

        transform:translateY(0);

    }

}


/* ==================================================
   LOGO
================================================== */

.logo{

    width:90px;

    height:90px;

    margin:auto;

    background:linear-gradient(
        135deg,
        var(--rose),
        var(--brown)
    );

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    font-size:40px;

    color:white;

    box-shadow:0 10px 25px rgba(0,0,0,.15);

    margin-bottom:20px;

}


/* ==================================================
   TITLE
================================================== */

h3{

    color:var(--brown);

    font-weight:700;

}


.form-label{

    font-weight:600;

    color:#666;

}


/* ==================================================
   INPUT
================================================== */

.form-control{

    height:50px;

    border-radius:15px;

    border:2px solid #eee;

}


.form-control:focus{

    border-color:var(--rose);

    box-shadow:none;

}


.input-group-text{

    border-radius:15px 0 0 15px;

    background:white;

    border:2px solid #eee;

    border-right:none;

}


.pin-btn{

    border:2px solid #eee;

    border-left:none;

    background:white;

    border-radius:0 15px 15px 0;

}


/* ==================================================
   BUTTON SIMPAN
================================================== */

.btn-login{

    background:var(--brown);

    color:white;

    height:50px;

    border:none;

    border-radius:30px;

    font-weight:600;

    transition:.3s;

}


.btn-login:hover{

    background:var(--rose);

    transform:translateY(-3px);

    color:white;

}


/* ==================================================
   BUTTON BACK
================================================== */

.btn-back{

    border-radius:30px;

    height:48px;

    font-weight:600;

    border:2px solid var(--brown);

    color:var(--brown);

}


.btn-back:hover{

    background:var(--brown);

    color:white;

}


small{

    color:#777;

}

</style>

</head>


<body>


<div class="blob1"></div>

<div class="blob2"></div>



<div class="card">


    <!-- LOGO -->

    <div class="logo">

        <i class="bi bi-shop"></i>

    </div>



    <!-- TITLE -->

    <h3 class="text-center">

        APK ARNETA P.S

    </h3>


    <p class="text-center text-muted mb-4">

        Atur PIN untuk keamanan aplikasi

    </p>



    <!-- ==================================================
         PESAN
    ================================================== -->

    <?php

    if (isset($_GET['pesan'])) {

        $pesan = $_GET['pesan'];


        if ($pesan === 'berhasil') {

    ?>

            <div class="alert alert-success rounded-4">

                <i class="bi bi-check-circle-fill"></i>

                PIN berhasil disimpan!

            </div>

    <?php

        }

        elseif ($pesan === 'beda') {

    ?>

            <div class="alert alert-danger rounded-4">

                <i class="bi bi-exclamation-circle-fill"></i>

                Konfirmasi PIN tidak sama.

            </div>

    <?php

        }

        elseif ($pesan === 'panjang') {

    ?>

            <div class="alert alert-danger rounded-4">

                <i class="bi bi-exclamation-circle-fill"></i>

                PIN harus terdiri dari 4–6 angka.

            </div>

    <?php

        }

        elseif ($pesan === 'angka') {

    ?>

            <div class="alert alert-danger rounded-4">

                <i class="bi bi-exclamation-circle-fill"></i>

                PIN hanya boleh menggunakan angka.

            </div>

    <?php

        }

        elseif ($pesan === 'kosong') {

    ?>

            <div class="alert alert-danger rounded-4">

                <i class="bi bi-exclamation-circle-fill"></i>

                PIN dan konfirmasi PIN wajib diisi.

            </div>

    <?php

        }

        elseif ($pesan === 'error') {

    ?>

            <div class="alert alert-danger rounded-4">

                <i class="bi bi-exclamation-circle-fill"></i>

                PIN gagal disimpan. Silakan coba lagi.

            </div>

    <?php

        }

    }

    ?>



    <!-- ==================================================
         FORM
    ================================================== -->

    <form action="atur_pin.php" method="POST">


        <!-- PIN BARU -->

        <label class="form-label">

            PIN Baru

        </label>


        <div class="input-group mb-3">

            <span class="input-group-text">

                <i class="bi bi-key-fill"></i>

            </span>


            <input

                type="password"

                name="pin"

                id="pin"

                class="form-control"

                placeholder="Masukkan PIN baru"

                inputmode="numeric"

                maxlength="6"

                required
            >


            <button

                type="button"

                class="pin-btn"

                onclick="lihatPin('pin','iconPin')"

            >

                <i

                    class="bi bi-eye"

                    id="iconPin"

                ></i>

            </button>

        </div>



        <!-- KONFIRMASI PIN -->

        <label class="form-label">

            Konfirmasi PIN

        </label>


        <div class="input-group mb-4">

            <span class="input-group-text">

                <i class="bi bi-shield-lock-fill"></i>

            </span>


            <input

                type="password"

                name="konfirmasi_pin"

                id="konfirmasi_pin"

                class="form-control"

                placeholder="Masukkan ulang PIN"

                inputmode="numeric"

                maxlength="6"

                required
            >


            <button

                type="button"

                class="pin-btn"

                onclick="lihatPin(
                    'konfirmasi_pin',
                    'iconKonfirmasi'
                )"

            >

                <i

                    class="bi bi-eye"

                    id="iconKonfirmasi"

                ></i>

            </button>

        </div>



        <!-- SIMPAN -->

        <button

            type="submit"

            class="btn btn-login w-100"

        >

            <i class="bi bi-check-circle-fill"></i>

            Simpan PIN

        </button>



        <!-- KEMBALI -->

        <a

            href="../index.php"

            class="btn btn-back w-100 mt-3"

        >

            Kembali ke Beranda

        </a>


    </form>



    <hr>


    <div class="text-center">

        <small>

            © 2026 Toko ARNETA P.S

        </small>

    </div>


</div>



<script>


// ==================================================
// LIHAT / SEMBUNYIKAN PIN
// ==================================================

function lihatPin(inputId, iconId){

    let input = document.getElementById(inputId);

    let icon = document.getElementById(iconId);


    if(input.type === "password"){

        input.type = "text";

        icon.className = "bi bi-eye-slash";

    }

    else{

        input.type = "password";

        icon.className = "bi bi-eye";

    }

}

</script>


</body>

</html>
```
