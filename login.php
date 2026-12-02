<?php

session_start();

if (isset($_SESSION['login'])) {

    header("Location: ../home.php");
    exit;

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login | APK ARNETA P.S</title>


    <!-- ================= BOOTSTRAP ================= -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- ================= BOOTSTRAP ICONS ================= -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >


    <!-- ================= GOOGLE FONT ================= -->

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    <style>

        /* ==================================================
           ROOT
        ================================================== */

        :root {

            --orange: #DDA15E;
            --pink: #E88FA3;
            --cream: #FEFAE0;
            --green: #C6DDB3;

            --dark: #51443D;
            --text: #756A65;
            --light-text: #938782;

            --white: #FFFFFF;

        }


        /* ==================================================
           GLOBAL
        ================================================== */

        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;

            font-family: 'Poppins', sans-serif;

        }


        /* ==================================================
           BODY
        ================================================== */

        body {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px;

            background:

                linear-gradient(
                    135deg,
                    var(--cream) 0%,
                    #FFF9F2 45%,
                    #FBE7EC 100%
                );

            position: relative;

            overflow-x: hidden;

        }


        /* ==================================================
           BACKGROUND DECORATION
        ================================================== */

        .background-line {

            position: fixed;

            width: 300px;

            height: 300px;

            border-radius: 45px;

            opacity: .35;

            z-index: 0;

            transform: rotate(25deg);

        }


        .background-line.one {

            background: var(--green);

            top: -170px;

            left: -120px;

        }


        .background-line.two {

            background: var(--orange);

            bottom: -190px;

            right: -120px;

            transform: rotate(-25deg);

        }


        /* ==================================================
           LOGIN WRAPPER
        ================================================== */

        .login-wrapper {

            width: 100%;

            max-width: 1000px;

            min-height: 620px;

            display: flex;

            background: rgba(255,255,255,.94);

            border-radius: 35px;

            overflow: hidden;

            box-shadow:

                0 25px 70px rgba(81,68,61,.13);

            position: relative;

            z-index: 5;

            animation: fadeIn .7s ease;

        }


        /* ==================================================
           ANIMATION
        ================================================== */

        @keyframes fadeIn {

            from {

                opacity: 0;

                transform: translateY(25px);

            }

            to {

                opacity: 1;

                transform: translateY(0);

            }

        }


        /* ==================================================
           LEFT PANEL
        ================================================== */

        .login-info {

            width: 45%;

            padding: 55px 45px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            background:

                linear-gradient(
                    150deg,
                    var(--pink),
                    #E9A2B2 55%,
                    var(--orange)
                );

            color: white;

            position: relative;

            overflow: hidden;

        }


        .login-info::before {

            content: "";

            position: absolute;

            width: 220px;

            height: 220px;

            border: 35px solid rgba(255,255,255,.13);

            border-radius: 50%;

            top: -90px;

            right: -80px;

        }


        .login-info::after {

            content: "";

            position: absolute;

            width: 180px;

            height: 180px;

            border: 30px solid rgba(255,255,255,.10);

            border-radius: 50%;

            bottom: -90px;

            left: -80px;

        }


        /* ==================================================
           BRAND ICON
        ================================================== */

        .info-logo {

            width: 75px;

            height: 75px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 23px;

            background: rgba(255,255,255,.20);

            border: 1px solid rgba(255,255,255,.35);

            backdrop-filter: blur(10px);

            font-size: 32px;

            margin-bottom: 25px;

            position: relative;

            z-index: 2;

        }


        .login-info h1 {

            font-size: 38px;

            font-weight: 800;

            line-height: 1.2;

            position: relative;

            z-index: 2;

        }


        .login-info h1 span {

            display: block;

            color: var(--cream);

        }


        .login-info p {

            margin-top: 18px;

            line-height: 1.9;

            font-size: 14px;

            color: rgba(255,255,255,.9);

            position: relative;

            z-index: 2;

        }


        /* ==================================================
           INFO MINI CARD
        ================================================== */

        .info-mini {

            margin-top: 30px;

            padding: 17px 19px;

            background: rgba(255,255,255,.15);

            border: 1px solid rgba(255,255,255,.25);

            border-radius: 20px;

            backdrop-filter: blur(10px);

            position: relative;

            z-index: 2;

        }


        .info-mini-title {

            font-size: 12px;

            font-weight: 700;

            margin-bottom: 5px;

        }


        .info-mini-text {

            font-size: 12px;

            line-height: 1.7;

            color: rgba(255,255,255,.85);

        }


        /* ==================================================
           RIGHT PANEL
        ================================================== */

        .login-form-area {

            width: 55%;

            padding: 55px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: white;

        }


        .login-form {

            width: 100%;

            max-width: 390px;

        }


        /* ==================================================
           FORM HEADER
        ================================================== */

        .form-top {

            margin-bottom: 30px;

        }


        .form-label-small {

            display: inline-block;

            padding: 7px 14px;

            border-radius: 50px;

            background: var(--cream);

            color: var(--orange);

            font-size: 11px;

            font-weight: 700;

            letter-spacing: .8px;

            text-transform: uppercase;

            margin-bottom: 14px;

        }


        .login-form h2 {

            color: var(--dark);

            font-size: 31px;

            font-weight: 800;

            margin-bottom: 8px;

        }


        .login-form .subtitle {

            color: var(--light-text);

            font-size: 14px;

            line-height: 1.7;

        }


        /* ==================================================
           ALERT
        ================================================== */

        .alert-login {

            border: none;

            border-radius: 17px;

            background: #FFF0F3;

            color: #B85E72;

            font-size: 13px;

            padding: 13px 16px;

        }


        .alert-login i {

            margin-right: 5px;

        }


        /* ==================================================
           LABEL
        ================================================== */

        .form-label {

            color: var(--dark);

            font-size: 13px;

            font-weight: 700;

            margin-bottom: 9px;

        }


        /* ==================================================
           PIN INPUT GROUP
        ================================================== */

        .pin-group {

            position: relative;

            display: flex;

            align-items: stretch;

        }


        .pin-icon {

            width: 53px;

            min-width: 53px;

            height: 54px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: var(--cream);

            border: 2px solid #F0E9E3;

            border-right: none;

            border-radius: 17px 0 0 17px;

            color: var(--orange);

            font-size: 19px;

        }


        .pin-input {

            height: 54px;

            border: 2px solid #F0E9E3;

            border-left: none;

            border-right: none;

            border-radius: 0;

            color: var(--dark);

            font-size: 14px;

            box-shadow: none !important;

            padding-left: 4px;

        }


        .pin-input::placeholder {

            color: #B5AAA4;

        }


        .pin-input:focus {

            border-color: #F0E9E3;

        }


        /* ==================================================
           SHOW PIN BUTTON
        ================================================== */

        .pin-btn {

            width: 55px;

            min-width: 55px;

            height: 54px;

            display: flex;

            align-items: center;

            justify-content: center;

            border: 2px solid #F0E9E3;

            border-left: none;

            background: white;

            border-radius: 0 17px 17px 0;

            color: #9D9089;

            transition: .25s;

        }


        .pin-btn:hover {

            color: var(--pink);

            background: #FFF9F5;

        }


        /* ==================================================
           LOGIN BUTTON
        ================================================== */

        .btn-login {

            height: 54px;

            border: none;

            border-radius: 17px;

            background:

                linear-gradient(
                    135deg,
                    var(--pink),
                    var(--orange)
                );

            color: white;

            font-size: 14px;

            font-weight: 700;

            box-shadow:

                0 10px 25px rgba(232,143,163,.22);

            transition: .3s;

        }


        .btn-login:hover {

            color: white;

            transform: translateY(-3px);

            box-shadow:

                0 15px 30px rgba(232,143,163,.30);

        }


        .btn-login i {

            margin-right: 7px;

        }


        /* ==================================================
           BACK BUTTON
        ================================================== */

        .btn-back {

            height: 52px;

            border: 2px solid #EEE6E0;

            border-radius: 17px;

            background: white;

            color: var(--dark);

            font-size: 13px;

            font-weight: 600;

            display: flex;

            align-items: center;

            justify-content: center;

            transition: .3s;

        }


        .btn-back:hover {

            background: var(--cream);

            border-color: var(--orange);

            color: var(--dark);

            transform: translateY(-2px);

        }


        /* ==================================================
           DIVIDER
        ================================================== */

        .divider {

            display: flex;

            align-items: center;

            gap: 12px;

            margin: 25px 0 18px;

        }


        .divider::before,
        .divider::after {

            content: "";

            flex: 1;

            height: 1px;

            background: #EEE8E4;

        }


        .divider span {

            font-size: 11px;

            color: #B0A49E;

        }


        /* ==================================================
           FOOTER
        ================================================== */

        .login-footer {

            text-align: center;

            font-size: 11px;

            color: #A59A94;

            line-height: 1.7;

        }


        .login-footer strong {

            color: var(--dark);

        }


        /* ==================================================
           RESPONSIVE TABLET
        ================================================== */

        @media (max-width: 850px) {

            body {

                padding: 20px;

                overflow-y: auto;

            }


            .login-wrapper {

                max-width: 500px;

                min-height: auto;

                flex-direction: column;

            }


            .login-info {

                width: 100%;

                padding: 40px;

                min-height: 280px;

            }


            .login-info h1 {

                font-size: 32px;

            }


            .login-info p {

                max-width: 500px;

            }


            .info-mini {

                max-width: 500px;

                margin-top: 20px;

            }


            .login-form-area {

                width: 100%;

                padding: 45px 40px;

            }

        }


        /* ==================================================
           RESPONSIVE MOBILE
        ================================================== */

        @media (max-width: 576px) {

            body {

                padding: 15px;

            }


            .login-wrapper {

                border-radius: 27px;

            }


            .login-info {

                padding: 32px 27px;

                min-height: 265px;

            }


            .info-logo {

                width: 60px;

                height: 60px;

                border-radius: 18px;

                font-size: 26px;

                margin-bottom: 18px;

            }


            .login-info h1 {

                font-size: 27px;

            }


            .login-info p {

                font-size: 12px;

                line-height: 1.7;

                margin-top: 12px;

            }


            .info-mini {

                display: none;

            }


            .login-form-area {

                padding: 35px 25px;

            }


            .login-form h2 {

                font-size: 27px;

            }


            .login-form .subtitle {

                font-size: 13px;

            }


            .pin-icon {

                width: 48px;

                min-width: 48px;

            }


            .pin-btn {

                width: 50px;

                min-width: 50px;

            }

        }

    </style>

</head>


<body>


<!-- ==================================================
     BACKGROUND DECORATION
================================================== -->

<div class="background-line one"></div>

<div class="background-line two"></div>



<!-- ==================================================
     LOGIN WRAPPER
================================================== -->

<div class="login-wrapper">


    <!-- ==================================================
         LEFT INFORMATION
    ================================================== -->

    <div class="login-info">


        <!-- LOGO -->

        <div class="info-logo">

            <i class="bi bi-shop"></i>

        </div>


        <!-- TITLE -->

        <h1>

            Selamat Datang di

            <span>
                ARNETA P.S
            </span>

        </h1>


        <!-- DESCRIPTION -->

        <p>

            Sistem pencatatan penjualan dan
            laporan transaksi untuk membantu
            pengelolaan Toko ARNETA P.S
            menjadi lebih mudah dan terorganisir.

        </p>


        <!-- INFORMATION -->

        <div class="info-mini">

            <div class="info-mini-title">

                <i class="bi bi-shield-lock-fill me-1"></i>

                Akses Aplikasi

            </div>


            <div class="info-mini-text">

                Masukkan PIN yang telah terdaftar
                untuk mengakses sistem penjualan.

            </div>

        </div>


    </div>



    <!-- ==================================================
         RIGHT LOGIN FORM
    ================================================== -->

    <div class="login-form-area">


        <div class="login-form">


            <!-- ================= HEADER ================= -->

            <div class="form-top">

                <span class="form-label-small">

                    Login

                </span>


                <h2>

                    Masuk ke Aplikasi

                </h2>


                <p class="subtitle">

                    Silakan masukkan PIN untuk
                    melanjutkan ke sistem ARNETA P.S.

                </p>

            </div>



            <!-- ================= PESAN ERROR ================= -->

            <?php

            if (isset($_GET['pesan'])) {

            ?>

                <div class="alert alert-login mb-4">

                    <i class="bi bi-exclamation-circle-fill"></i>

                    PIN yang kamu masukkan salah.

                </div>

            <?php

            }

            ?>



            <!-- ================= FORM ================= -->

            <form
                action="proses_login.php"
                method="POST"
            >


                <!-- ================= PIN ================= -->

                <label
                    for="pin"
                    class="form-label"
                >

                    PIN

                </label>


                <div class="pin-group mb-4">


                    <!-- ICON -->

                    <span class="pin-icon">

                        <i class="bi bi-key-fill"></i>

                    </span>


                    <!-- INPUT -->

                    <input
                        type="password"
                        name="pin"
                        id="pin"
                        class="form-control pin-input"
                        placeholder="Masukkan PIN"
                        inputmode="numeric"
                        maxlength="6"
                        required
                    >


                    <!-- SHOW PIN -->

                    <button
                        type="button"
                        class="pin-btn"
                        onclick="lihatPin()"
                        aria-label="Tampilkan PIN"
                    >

                        <i
                            class="bi bi-eye"
                            id="icon"
                        ></i>

                    </button>


                </div>



                <!-- ================= LOGIN ================= -->

                <button
                    type="submit"
                    class="btn btn-login w-100"
                >

                    <i class="bi bi-box-arrow-in-right"></i>

                    Masuk

                </button>



                <!-- ================= BACK ================= -->

                <a
                    href="../index.php"
                    class="btn btn-back w-100 mt-3"
                >

                    <i class="bi bi-arrow-left me-2"></i>

                    Kembali ke Beranda

                </a>


            </form>



            <!-- ================= DIVIDER ================= -->

            <div class="divider">

                <span>
                    ARNETA P.S
                </span>

            </div>



            <!-- ================= FOOTER ================= -->

            <div class="login-footer">

                © 2026
                <strong>Toko ARNETA P.S</strong>

                <br>

                Sistem Penjualan & Laporan Transaksi

            </div>


        </div>

    </div>


</div>



<!-- ==================================================
     JAVASCRIPT
================================================== -->

<script>

    function lihatPin() {

        let input = document.getElementById("pin");

        let icon = document.getElementById("icon");


        if (input.type === "password") {

            input.type = "text";

            icon.className = "bi bi-eye-slash";

        } else {

            input.type = "password";

            icon.className = "bi bi-eye";

        }

    }

</script>


</body>

</html>