<?php

session_start();

include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: login/login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : "dashboard";

function active($menu, $page)
{
    return ($menu == $page) ? "active" : "";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>APK ARNETA P.S</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <style>

        /* =====================================================
           COLOR PALETTE
        ===================================================== */

        :root {
            --orange: #DDA15E;
            --pink: #E88FA3;
            --cream: #FEFAE0;
            --green: #C6DDB3;

            --dark: #6F6257;
            --dark-soft: #8A7B6B;
            --white: #FFFFFF;

            --bg: #FFFDF5;
            --border: rgba(221, 161, 94, .18);

            --shadow-sm: 0 5px 20px rgba(111, 98, 87, .08);
            --shadow-md: 0 12px 35px rgba(111, 98, 87, .12);
        }


        /* =====================================================
           GLOBAL
        ===================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(
                    circle at top right,
                    rgba(198, 221, 179, .25),
                    transparent 30%
                ),
                radial-gradient(
                    circle at bottom left,
                    rgba(232, 143, 163, .12),
                    transparent 30%
                ),
                var(--bg);

            color: var(--dark);

            overflow-x: hidden;
        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
            position: fixed;

            left: 0;
            top: 0;

            width: 270px;
            height: 100vh;

            background:
                linear-gradient(
                    160deg,
                    #DDA15E 0%,
                    #E88FA3 52%,
                    #C6DDB3 125%
                );

            padding: 25px 18px;

            overflow-y: auto;

            box-shadow:
                8px 0 35px rgba(111, 98, 87, .12);

            z-index: 1000;

            transition: .35s ease;
        }


        /* Decorative circle */

        .sidebar::before {
            content: "";

            position: absolute;

            width: 180px;
            height: 180px;

            border-radius: 50%;

            background: rgba(255,255,255,.10);

            top: -70px;
            right: -70px;

            pointer-events: none;
        }


        .sidebar::after {
            content: "";

            position: absolute;

            width: 130px;
            height: 130px;

            border-radius: 50%;

            background: rgba(255,255,255,.08);

            bottom: 40px;
            left: -70px;

            pointer-events: none;
        }


        /* =====================================================
           LOGO
        ===================================================== */

        .logo {
            text-align: center;

            margin-bottom: 28px;

            position: relative;

            z-index: 2;
        }


        .logo-circle {
            width: 82px;
            height: 82px;

            margin: 0 auto 12px;

            border-radius: 24px;

            background: var(--cream);

            display: flex;

            justify-content: center;
            align-items: center;

            font-size: 38px;

            box-shadow:
                0 12px 25px rgba(111, 98, 87, .15);

            transform: rotate(-3deg);

            transition: .3s;
        }


        .logo-circle:hover {
            transform: rotate(0deg) scale(1.05);
        }


        .logo h4 {
            color: white;

            font-weight: 800;

            letter-spacing: .5px;

            margin-bottom: 3px;
        }


        .logo small {
            color: rgba(255,255,255,.9);

            font-size: 11px;
        }


        /* =====================================================
           SIDEBAR MENU
        ===================================================== */

        .menu-title {
            color: rgba(255,255,255,.65);

            font-size: 10px;

            font-weight: 700;

            letter-spacing: 1.5px;

            padding: 0 14px;

            margin: 22px 0 10px;

            text-transform: uppercase;
        }


        .sidebar a {
            position: relative;

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 12px 15px;

            margin-bottom: 7px;

            border-radius: 15px;

            color: white;

            text-decoration: none;

            font-size: 14px;

            font-weight: 500;

            transition: all .3s ease;

            z-index: 2;
        }


        .sidebar a i {
            width: 24px;

            font-size: 18px;

            text-align: center;
        }


        .sidebar a:hover {
            background: rgba(255,255,255,.18);

            color: white;

            transform: translateX(5px);
        }


        .sidebar a.active {
            background: var(--cream);

            color: var(--dark);

            font-weight: 700;

            box-shadow:
                0 8px 22px rgba(111, 98, 87, .13);
        }


        .sidebar a.active i {
            color: var(--orange);
        }


        /* =====================================================
           LOGOUT
        ===================================================== */

        .logout {
            margin-top: 20px;

            background: rgba(255,255,255,.12);

            border: 1px solid rgba(255,255,255,.12);
        }


        .logout:hover {
            background: rgba(255,255,255,.22) !important;

            color: white !important;
        }


        /* =====================================================
           CONTENT
        ===================================================== */

        .content {
            margin-left: 270px;

            min-height: 100vh;

            transition: .35s ease;
        }


        /* =====================================================
           TOPBAR
        ===================================================== */

        .topbar {
            position: sticky;

            top: 0;

            z-index: 900;

            margin: 15px 20px 0;

            padding: 15px 22px;

            min-height: 75px;

            background: rgba(255,255,255,.88);

            backdrop-filter: blur(18px);

            -webkit-backdrop-filter: blur(18px);

            border: 1px solid rgba(255,255,255,.8);

            border-radius: 22px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow: var(--shadow-sm);
        }


        /* =====================================================
           STORE INFO
        ===================================================== */

        .store-info {
            display: flex;

            align-items: center;

            gap: 12px;
        }


        .store-info-icon {
            width: 46px;
            height: 46px;

            border-radius: 15px;

            background:
                linear-gradient(
                    135deg,
                    var(--cream),
                    #FFF3D0
                );

            color: var(--orange);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 20px;

            box-shadow: var(--shadow-sm);
        }


        .store-info-title {
            font-size: 11px;

            color: #A99D91;

            margin-bottom: 1px;
        }


        .store-info-subtitle {
            font-size: 14px;

            font-weight: 700;

            color: var(--dark);
        }


        /* =====================================================
           CLOCK
        ===================================================== */

        .clock-box {
            text-align: center;

            padding: 5px 25px;

            border-left: 1px solid #eee;

            border-right: 1px solid #eee;
        }


        .clock-time {
            font-size: 17px;

            font-weight: 700;

            color: var(--orange);
        }


        .clock-date {
            color: #9C9187;

            font-size: 11px;
        }


        /* =====================================================
           NOTIFICATION
        ===================================================== */

        .notification-btn {
            width: 43px;
            height: 43px;

            border: none;

            border-radius: 14px;

            background: var(--cream);

            color: var(--orange);

            display: flex;

            align-items: center;
            justify-content: center;

            transition: .3s;
        }


        .notification-btn:hover {
            background: var(--green);

            transform: translateY(-2px);
        }


        .notification-btn i {
            font-size: 18px;
        }


        .notification-badge {
            font-size: 8px;

            background: var(--pink) !important;

            border: 2px solid white;
        }


        /* =====================================================
           PROFILE
        ===================================================== */

        .profile {
            display: flex;

            align-items: center;

            gap: 10px;
        }


        .profile img {
            width: 43px;
            height: 43px;

            border-radius: 14px;

            border: 3px solid var(--green);

            box-shadow: 0 5px 15px rgba(111,98,87,.1);
        }


        .profile-name {
            font-size: 13px;

            font-weight: 700;

            color: var(--dark);
        }


        .profile-role {
            font-size: 10px;

            color: #A99D91;
        }


        /* =====================================================
           MAIN
        ===================================================== */

        .main {
            padding: 25px 20px 40px;

            animation: fadeIn .45s ease;
        }


        /* =====================================================
           CARD GLOBAL
        ===================================================== */

        .card {
            border: 1px solid var(--border);

            border-radius: 22px;

            box-shadow: var(--shadow-sm);

            background: rgba(255,255,255,.95);

            overflow: hidden;
        }


        .card:hover {
            box-shadow: var(--shadow-md);
        }


        /* =====================================================
           BOOTSTRAP CUSTOMIZATION
        ===================================================== */

        .btn-primary {
            background: var(--orange) !important;

            border-color: var(--orange) !important;

            border-radius: 12px;

            font-weight: 600;
        }


        .btn-primary:hover {
            background: #C98D48 !important;

            border-color: #C98D48 !important;

            transform: translateY(-1px);
        }


        .btn-success {
            background: var(--green) !important;

            border-color: var(--green) !important;

            color: var(--dark) !important;

            border-radius: 12px;

            font-weight: 600;
        }


        .btn-danger {
            background: var(--pink) !important;

            border-color: var(--pink) !important;

            color: white !important;

            border-radius: 12px;

            font-weight: 600;
        }


        .btn-warning {
            background: var(--orange) !important;

            border-color: var(--orange) !important;

            color: white !important;

            border-radius: 12px;
        }


        .form-control,
        .form-select {
            border-radius: 12px;

            border: 1px solid #E8DED2;

            padding: 10px 13px;
        }


        .form-control:focus,
        .form-select:focus {
            border-color: var(--orange);

            box-shadow:
                0 0 0 .2rem rgba(221,161,94,.15);
        }


        .table {
            --bs-table-bg: transparent;
        }


        .table thead th {
            background: var(--cream);

            color: var(--dark);

            font-size: 12px;

            font-weight: 700;

            border: none;
        }


        .table tbody td {
            font-size: 13px;

            vertical-align: middle;

            border-color: #F2EAE2;
        }


        /* =====================================================
           SCROLLBAR
        ===================================================== */

        ::-webkit-scrollbar {
            width: 7px;
        }


        ::-webkit-scrollbar-track {
            background: #FFF8EE;
        }


        ::-webkit-scrollbar-thumb {
            background: var(--pink);

            border-radius: 20px;
        }


        ::-webkit-scrollbar-thumb:hover {
            background: var(--orange);
        }


        /* =====================================================
           BACK TO TOP
        ===================================================== */

        #backToTop {
            position: fixed;

            right: 25px;

            bottom: 25px;

            width: 48px;

            height: 48px;

            border: none;

            border-radius: 15px;

            background: var(--orange);

            color: white;

            display: none;

            z-index: 999;

            box-shadow: var(--shadow-md);

            transition: .3s;
        }


        #backToTop:hover {
            background: var(--pink);

            transform: translateY(-5px);
        }


        /* =====================================================
           ANIMATION
        ===================================================== */

        @keyframes fadeIn {

            from {
                opacity: 0;

                transform: translateY(12px);
            }

            to {
                opacity: 1;

                transform: translateY(0);
            }

        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 992px) {

            .sidebar {
                left: -270px;
            }


            .sidebar.show {
                left: 0;
            }


            .content {
                margin-left: 0;
            }


            .topbar {
                margin: 10px;

                padding: 13px 15px;

                flex-wrap: wrap;

                gap: 12px;
            }


            .clock-box {
                border: none;

                padding: 0 10px;
            }


            .main {
                padding: 20px 10px 35px;
            }

        }


        @media (max-width: 576px) {

            .store-info-title {
                display: none;
            }


            .store-info-subtitle {
                font-size: 12px;
            }


            .clock-time {
                font-size: 14px;
            }


            .clock-date {
                font-size: 9px;
            }


            .profile-name,
            .profile-role {
                display: none;
            }


            .profile img {
                width: 40px;
                height: 40px;
            }


            .notification-btn {
                width: 40px;
                height: 40px;
            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<div class="sidebar">


    <!-- LOGO -->

    <div class="logo">

        <div class="logo-circle">
            🐦
        </div>

        <h4>
            ARNETA P.S
        </h4>

        <small>
            Sistem Penjualan & Stok
        </small>

    </div>


    <!-- MENU UTAMA -->

    <div class="menu-title">
        Menu Utama
    </div>


    <!-- Dashboard -->

    <a
        class="<?= active('dashboard', $page); ?>"
        href="home.php?page=dashboard">

        <i class="bi bi-grid-1x2-fill"></i>

        <span>Dashboard</span>

    </a>


    <!-- Kategori -->

    <a
        class="<?= active('kategori', $page); ?>"
        href="home.php?page=kategori">

        <i class="bi bi-tags-fill"></i>

        <span>Kategori</span>

    </a>


    <!-- Produk -->

    <a
        class="<?= active('produk', $page); ?>"
        href="home.php?page=produk">

        <i class="bi bi-box-seam-fill"></i>

        <span>Produk</span>

    </a>


    <!-- Transaksi -->

    <a
        class="<?= active('transaksi', $page); ?>"
        href="home.php?page=transaksi">

        <i class="bi bi-cart-fill"></i>

        <span>Transaksi</span>

    </a>


    <!-- Riwayat -->

    <a
        class="<?= active('riwayat', $page); ?>"
        href="home.php?page=riwayat">

        <i class="bi bi-clock-history"></i>

        <span>Riwayat</span>

    </a>


    <!-- LAPORAN -->

    <div class="menu-title">
        Laporan
    </div>


    <a
        class="<?= active('laporan', $page); ?>"
        href="home.php?page=laporan">

        <i class="bi bi-bar-chart-fill"></i>

        <span>Laporan</span>

    </a>


    <!-- PROFIL -->

    <div class="menu-title">
        Pengaturan
    </div>


    <a
        class="<?= active('profil', $page); ?>"
        href="home.php?page=profil">

        <i class="bi bi-shop"></i>

        <span>Profil Toko</span>

    </a>


    <!-- LOGOUT -->

    <a
        href="login/logout.php"
        class="logout">

        <i class="bi bi-box-arrow-right"></i>

        <span>Logout</span>

    </a>


</div>



<!-- =====================================================
     CONTENT
===================================================== -->

<div class="content">


    <!-- =================================================
         TOPBAR
    ================================================== -->

    <div class="topbar">


        <!-- INFO TOKO -->

        <div class="store-info">

            <div class="store-info-icon">

                <i class="bi bi-shop"></i>

            </div>


            <div>

                <div class="store-info-title">
                    Sistem Informasi
                </div>

                <div class="store-info-subtitle">
                    Toko ARNETA P.S
                </div>

            </div>

        </div>



        <!-- JAM -->

        <div class="clock-box">

            <div
                id="jam"
                class="clock-time">
            </div>

            <div
                id="tanggal"
                class="clock-date">
            </div>

        </div>



        <!-- NOTIFIKASI + PROFILE -->

        <div class="d-flex align-items-center gap-3">


            <!-- Notifikasi -->

            <button
                class="notification-btn position-relative">

                <i class="bi bi-bell-fill"></i>

                <span
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill notification-badge">

                    0

                </span>

            </button>



            <!-- Profile -->

            <div class="profile">

                <img
                    src="https://ui-avatars.com/api/?background=E88FA3&color=ffffff&name=<?= urlencode($_SESSION['nama']); ?>"
                    alt="Admin">


                <div>

                    <div class="profile-name">

                        <?= htmlspecialchars($_SESSION['nama']); ?>

                    </div>

                    <div class="profile-role">

                        Administrator

                    </div>

                </div>

            </div>


        </div>

    </div>



    <!-- =================================================
         MAIN
    ================================================== -->

    <div class="main">

        <?php

        switch ($page) {


            /* ================= DASHBOARD ================= */

            case 'dashboard':

                include 'dashboard/index.php';

                break;



            /* ================= KATEGORI ================= */

            case 'kategori':

                include 'kategori/index.php';

                break;


            case 'kategori_tambah':

                include 'kategori/tambah.php';

                break;


            case 'kategori_edit':

                include 'kategori/edit.php';

                break;



            /* ================= PRODUK ================= */

            case 'produk':

                include 'produk/index.php';

                break;


            case 'produk_tambah':

                include 'produk/tambah.php';

                break;


            case 'produk_edit':

                include 'produk/edit.php';

                break;



            /* ================= TRANSAKSI ================= */

            case 'transaksi':

                include 'transaksi/index.php';

                break;


            case 'transaksi_tambah':

                include 'transaksi/tambah.php';

                break;


            case 'transaksi_detail':

                include 'transaksi/detail.php';

                break;


            case 'transaksi_hapus':

                include 'transaksi/hapus_item.php';

                break;



            /* ================= RIWAYAT ================= */

            case 'riwayat':

                include 'riwayat/index.php';

                break;



            /* ================= LAPORAN ================= */

            case 'laporan':

                include 'laporan/index.php';

                break;


            case 'laporan_harian':

                include 'laporan/harian.php';

                break;


            case 'laporan_mingguan':

                include 'laporan/mingguan.php';

                break;


            case 'laporan_bulanan':

                include 'laporan/bulanan.php';

                break;


            case 'laporan_cetak':

                include 'laporan/cetak.php';

                break;



            /* ================= PROFIL ================= */

            case 'profil':

                include 'profil/index.php';

                break;



            /* ================= DEFAULT ================= */

            default:

                include 'dashboard/index.php';

                break;

        }

        ?>

    </div>

</div>



<!-- =====================================================
     BACK TO TOP
===================================================== -->

<button
    id="backToTop"
    class="btn shadow">

    <i class="bi bi-arrow-up"></i>

</button>



<!-- =====================================================
     BOOTSTRAP JS
===================================================== -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>



<script>

    /* =====================================================
       JAM & TANGGAL
    ===================================================== */

    function updateJam() {

        const sekarang = new Date();


        const jam = sekarang.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });


        const tanggal = sekarang.toLocaleDateString('id-ID', {

            weekday: 'long',

            day: 'numeric',

            month: 'long',

            year: 'numeric'

        });


        document.getElementById("jam").innerHTML = jam;

        document.getElementById("tanggal").innerHTML = tanggal;

    }


    setInterval(updateJam, 1000);

    updateJam();



    /* =====================================================
       BACK TO TOP
    ===================================================== */

    const tombol = document.getElementById("backToTop");


    window.addEventListener("scroll", function () {

        if (window.scrollY > 250) {

            tombol.style.display = "flex";

            tombol.style.alignItems = "center";

            tombol.style.justifyContent = "center";

        } else {

            tombol.style.display = "none";

        }

    });


    tombol.addEventListener("click", function () {

        window.scrollTo({

            top: 0,

            behavior: "smooth"

        });

    });

</script>


</body>

</html>