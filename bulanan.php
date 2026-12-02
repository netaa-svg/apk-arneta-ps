<?php

// ================= TENTUKAN BULAN =================

$bulan_pilih = isset($_GET['bulan'])
    ? $_GET['bulan']
    : date('Y-m');

// Ambil tahun dan bulan

$tahun = date('Y', strtotime($bulan_pilih));
$bulan = date('m', strtotime($bulan_pilih));



// ================= TOTAL TRANSAKSI =================

$queryTransaksi = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM transaksi
    WHERE YEAR(tanggal) = '$tahun'
    AND MONTH(tanggal) = '$bulan'
");

$totalTransaksi = mysqli_fetch_assoc($queryTransaksi)['total'];



// ================= TOTAL PENDAPATAN =================

$queryPendapatan = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(total_harga), 0) AS total
    FROM transaksi
    WHERE YEAR(tanggal) = '$tahun'
    AND MONTH(tanggal) = '$bulan'
");

$totalPendapatan = mysqli_fetch_assoc($queryPendapatan)['total'];



// ================= PRODUK TERJUAL =================

$queryProduk = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(dt.jumlah), 0) AS total
    FROM detail_transaksi dt
    JOIN transaksi t
        ON dt.id_transaksi = t.id_transaksi
    WHERE YEAR(t.tanggal) = '$tahun'
    AND MONTH(t.tanggal) = '$bulan'
");

$totalProduk = mysqli_fetch_assoc($queryProduk)['total'];



// ================= DATA TRANSAKSI =================

$data = mysqli_query($koneksi, "
    SELECT *
    FROM transaksi
    WHERE YEAR(tanggal) = '$tahun'
    AND MONTH(tanggal) = '$bulan'
    ORDER BY tanggal ASC
");



// ================= NAMA BULAN =================

$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$namaBulanTampil = $namaBulan[(int)$bulan];

?>

<div class="container-fluid laporan-page">

    <!-- ================= HEADER ================= -->

    <div class="page-header mb-4">

        <div class="d-flex align-items-center justify-content-between gap-3">

            <div class="d-flex align-items-center gap-3">

                <div class="header-icon">
                    <i class="bi bi-calendar-month"></i>
                </div>

                <div>

                    <h3 class="fw-bold mb-1">
                        Laporan Bulanan
                    </h3>

                    <p class="text-muted mb-0">
                        Rekap penjualan bulanan Toko ARNETA P.S
                    </p>

                </div>

            </div>

            <!-- ================= KEMBALI KE LAPORAN ================= -->

            <a
                href="home.php?page=laporan"
                class="btn btn-kembali"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Kembali 
            </a>

        </div>

    </div>



    <!-- ================= PILIH BULAN ================= -->

    <div class="filter-card mb-4">

        <div class="filter-title">

            <i class="bi bi-calendar3"></i>

            <span>
                Pilih Bulan Laporan
            </span>

        </div>



        <form
            method="GET"
            action="home.php"
        >

            <input
                type="hidden"
                name="page"
                value="laporan_bulanan"
            >



            <div class="row align-items-end g-3">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Bulan
                    </label>

                    <input
                        type="month"
                        name="bulan"
                        class="form-control custom-input"
                        value="<?= htmlspecialchars($bulan_pilih); ?>"
                        required
                    >

                </div>



                <div class="col-md-3">

                    <button
                        type="submit"
                        class="btn w-100 btn-tampilkan"
                    >

                        <i class="bi bi-search me-1"></i>
                        Tampilkan

                    </button>

                </div>



                <div class="col-md-3">

                    <a
                        href="home.php?page=laporan_bulanan"
                        class="btn w-100 btn-reset"
                    >

                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset

                    </a>

                </div>

            </div>

        </form>

    </div>



    <!-- ================= INFO PERIODE ================= -->

    <div class="period-card mb-4">

        <div class="period-icon">

            <i class="bi bi-calendar-check"></i>

        </div>



        <div>

            <small>
                Periode Laporan
            </small>

            <strong>
                <?= $namaBulanTampil . ' ' . $tahun; ?>
            </strong>

        </div>

    </div>



    <!-- ================= RINGKASAN ================= -->

    <div class="row g-4 mb-4">



        <!-- TOTAL TRANSAKSI -->

        <div class="col-md-4">

            <div class="summary-card">

                <div
                    class="summary-icon"
                    style="
                        background:#F7E5C9;
                        color:#DDA15E;
                    "
                >

                    <i class="bi bi-receipt"></i>

                </div>



                <div class="summary-content">

                    <span>
                        Total Transaksi
                    </span>

                    <h4 style="color:#DDA15E;">
                        <?= $totalTransaksi; ?>
                    </h4>

                </div>

            </div>

        </div>



        <!-- PRODUK TERJUAL -->

        <div class="col-md-4">

            <div class="summary-card">

                <div
                    class="summary-icon"
                    style="
                        background:#EAF3E2;
                        color:#7FA66A;
                    "
                >

                    <i class="bi bi-box-seam"></i>

                </div>



                <div class="summary-content">

                    <span>
                        Produk Terjual
                    </span>

                    <h4 style="color:#7FA66A;">
                        <?= $totalProduk; ?>
                    </h4>

                </div>

            </div>

        </div>



        <!-- TOTAL PENDAPATAN -->

        <div class="col-md-4">

            <div class="summary-card">

                <div
                    class="summary-icon"
                    style="
                        background:#F9DDE4;
                        color:#E88FA3;
                    "
                >

                    <i class="bi bi-cash-stack"></i>

                </div>



                <div class="summary-content">

                    <span>
                        Total Pendapatan
                    </span>

                    <h5 style="color:#E88FA3;">

                        Rp

                        <?= number_format(
                            $totalPendapatan,
                            0,
                            ',',
                            '.'
                        ); ?>

                    </h5>

                </div>

            </div>

        </div>

    </div>



    <!-- ================= TABEL TRANSAKSI ================= -->

    <div class="table-card">



        <!-- TABLE HEADER -->

        <div class="table-card-header">

            <div>

                <h5>

                    <i class="bi bi-list-check me-2"></i>

                    Transaksi Bulan <?= $namaBulanTampil; ?>

                </h5>

                <small>
                    Daftar transaksi berdasarkan bulan yang dipilih
                </small>

            </div>



            <div class="table-header-badge">

                <i class="bi bi-receipt me-1"></i>

                <?= $totalTransaksi; ?> Transaksi

            </div>

        </div>



        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>

                    <tr>

                        <th width="80">
                            No
                        </th>

                        <th>
                            ID Transaksi
                        </th>

                        <th>
                            Tanggal
                        </th>

                        <th>
                            Total Harga
                        </th>

                    </tr>

                </thead>



                <tbody>

                <?php

                if (mysqli_num_rows($data) > 0) {

                    $no = 1;

                    while (
                        $row = mysqli_fetch_assoc($data)
                    ) {

                ?>

                    <tr>

                        <td>
                            <?= $no++; ?>
                        </td>



                        <td>

                            <span class="transaction-badge">

                                <i class="bi bi-receipt me-1"></i>

                                TRX-<?= $row['id_transaksi']; ?>

                            </span>

                        </td>



                        <td>

                            <span class="date-badge">

                                <i class="bi bi-calendar3 me-1"></i>

                                <?= date(
                                    'd/m/Y',
                                    strtotime($row['tanggal'])
                                ); ?>

                                <span class="time-text">

                                    <?= date(
                                        'H:i',
                                        strtotime($row['tanggal'])
                                    ); ?>

                                </span>

                            </span>

                        </td>



                        <td>

                            <strong class="price-text">

                                Rp

                                <?= number_format(
                                    $row['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </td>

                    </tr>

                <?php

                    }

                } else {

                ?>

                    <tr>

                        <td
                            colspan="4"
                            class="empty-state"
                        >

                            <div class="empty-icon">

                                <i class="bi bi-calendar-x"></i>

                            </div>



                            <h6>
                                Tidak ada transaksi
                            </h6>



                            <p>
                                Belum ada penjualan pada bulan ini.
                            </p>

                        </td>

                    </tr>

                <?php

                }

                ?>

                </tbody>



                <?php if ($totalTransaksi > 0) { ?>

                <tfoot>

                    <tr>

                        <th
                            colspan="3"
                            class="text-end"
                        >

                            Total Pendapatan

                        </th>



                        <th class="footer-price">

                            Rp

                            <?= number_format(
                                $totalPendapatan,
                                0,
                                ',',
                                '.'
                            ); ?>

                        </th>

                    </tr>

                </tfoot>

                <?php } ?>

            </table>

        </div>

    </div>

</div>



<style>

/* =========================================
   COLOR SYSTEM
========================================= */

.laporan-page {

    --orange: #DDA15E;
    --pink: #E88FA3;
    --cream: #FEFAE0;
    --green: #C6DDB3;
    --orange-soft: #F7E5C9;
    --pink-soft: #F9DDE4;
    --green-soft: #EAF3E2;
    --dark: #5F5145;
    --muted: #887B70;
    --white: #FFFFFF;

}



/* =========================================
   HEADER
========================================= */

.page-header h3 {

    color: var(--dark);

}



.header-icon {

    width: 55px;
    height: 55px;

    border-radius: 17px;

    display: flex;

    align-items: center;
    justify-content: center;

    color: white;

    font-size: 25px;

    background:

        linear-gradient(
            135deg,
            var(--orange),
            var(--pink)
        );

    box-shadow:

        0 8px 20px rgba(95,81,69,.12);

}



/* =========================================
   KEMBALI KE LAPORAN
========================================= */

.btn-kembali {

    border: none;

    background: var(--green-soft);

    color: #668255;

    font-weight: 600;

    border-radius: 12px;

    padding: 11px 16px;

    white-space: nowrap;

    transition: .2s ease;

}

.btn-kembali:hover {

    background: var(--green);

    color: #566C49;

    transform: translateY(-2px);

    box-shadow:

        0 7px 18px rgba(95,81,69,.10);

}



/* =========================================
   FILTER CARD
========================================= */

.filter-card {

    background: var(--white);

    border-radius: 20px;

    padding: 24px;

    box-shadow:

        0 10px 30px rgba(95,81,69,.08);

}



.filter-title {

    display: flex;

    align-items: center;

    gap: 10px;

    color: var(--dark);

    font-weight: 700;

    margin-bottom: 20px;

}



.filter-title i {

    width: 35px;
    height: 35px;

    border-radius: 10px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: var(--orange-soft);

    color: var(--orange);

}



/* =========================================
   INPUT
========================================= */

.custom-input {

    border: 1px solid #E8DDD3;

    border-radius: 12px;

    padding: 11px 14px;

    color: var(--dark);

    box-shadow: none;

}



.custom-input:focus {

    border-color: var(--pink);

    box-shadow:

        0 0 0 3px rgba(232,143,163,.15);

}



/* =========================================
   BUTTON
========================================= */

.btn-tampilkan {

    border: none;

    color: white;

    font-weight: 600;

    border-radius: 12px;

    padding: 11px;

    background:

        linear-gradient(
            135deg,
            var(--orange),
            var(--pink)
        );

    transition: .2s ease;

}



.btn-tampilkan:hover {

    color: white;

    transform: translateY(-2px);

    box-shadow:

        0 7px 18px rgba(232,143,163,.25);

}



.btn-reset {

    border: none;

    background: var(--green-soft);

    color: #668255;

    font-weight: 600;

    border-radius: 12px;

    padding: 11px;

    transition: .2s ease;

}



.btn-reset:hover {

    background: var(--green);

    color: #566C49;

    transform: translateY(-2px);

}



/* =========================================
   PERIOD CARD
========================================= */

.period-card {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 17px 20px;

    border-radius: 16px;

    background: var(--cream);

    box-shadow:

        0 6px 20px rgba(95,81,69,.05);

}



.period-icon {

    width: 48px;
    height: 48px;

    flex-shrink: 0;

    border-radius: 13px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: var(--orange-soft);

    color: var(--orange);

    font-size: 22px;

}



.period-card small {

    display: block;

    color: var(--muted);

    margin-bottom: 3px;

}



.period-card strong {

    display: block;

    color: var(--dark);

    font-size: 16px;

}



/* =========================================
   SUMMARY CARD
========================================= */

.summary-card {

    height: 100%;

    display: flex;

    align-items: center;

    gap: 15px;

    background: var(--white);

    padding: 22px;

    border-radius: 20px;

    box-shadow:

        0 10px 30px rgba(95,81,69,.08);

    transition: .25s ease;

}



.summary-card:hover {

    transform: translateY(-4px);

    box-shadow:

        0 15px 35px rgba(95,81,69,.12);

}



.summary-icon {

    width: 58px;
    height: 58px;

    flex-shrink: 0;

    border-radius: 16px;

    display: flex;

    align-items: center;
    justify-content: center;

    font-size: 25px;

}



.summary-content span {

    display: block;

    color: var(--muted);

    font-size: 14px;

    margin-bottom: 4px;

}



.summary-content h4,
.summary-content h5 {

    margin: 0;

    font-weight: 700;

}



/* =========================================
   TABLE CARD
========================================= */

.table-card {

    background: var(--white);

    border-radius: 20px;

    overflow: hidden;

    box-shadow:

        0 10px 30px rgba(95,81,69,.08);

}



.table-card-header {

    padding: 22px 24px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;

    border-bottom: 1px solid #F0E8E1;

}



.table-card-header h5 {

    margin: 0 0 4px;

    color: var(--dark);

    font-weight: 700;

}



.table-card-header small {

    color: var(--muted);

}



.table-header-badge {

    background: var(--pink-soft);

    color: var(--pink);

    padding: 8px 13px;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 600;

    white-space: nowrap;

}



/* =========================================
   TABLE
========================================= */

.table {

    color: var(--dark);

}



.table thead th {

    background:

        linear-gradient(
            135deg,
            var(--orange),
            var(--pink)
        );

    color: white;

    border: none;

    padding: 15px;

    font-size: 14px;

}



.table tbody td {

    padding: 15px;

    border-color: #F1EBE6;

}



.table tbody tr {

    transition: .2s ease;

}



.table tbody tr:hover {

    background: #FFF9F4;

}



/* =========================================
   BADGES
========================================= */

.transaction-badge {

    display: inline-flex;

    align-items: center;

    background: var(--green-soft);

    color: #668255;

    padding: 7px 11px;

    border-radius: 9px;

    font-size: 13px;

    font-weight: 600;

}



.date-badge {

    display: inline-flex;

    align-items: center;

    gap: 2px;

    color: var(--muted);

    font-size: 14px;

}



.time-text {

    margin-left: 8px;

    padding-left: 8px;

    border-left: 1px solid #DDD2C9;

    color: var(--muted);

}



.price-text {

    color: var(--dark);

}



/* =========================================
   FOOTER
========================================= */

.table tfoot th {

    padding: 17px 15px;

    background: #FFF9F4;

    border-top: 2px solid #F0E5DB;

    color: var(--dark);

}



.footer-price {

    color: var(--pink) !important;

    font-size: 16px;

}



/* =========================================
   EMPTY STATE
========================================= */

.empty-state {

    padding: 55px 20px !important;

    text-align: center;

}



.empty-icon {

    width: 75px;
    height: 75px;

    margin: 0 auto 15px;

    border-radius: 20px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: var(--pink-soft);

    color: var(--pink);

    font-size: 32px;

}



.empty-state h6 {

    color: var(--dark);

    font-weight: 700;

    margin-bottom: 5px;

}



.empty-state p {

    color: var(--muted);

    margin: 0;

    font-size: 14px;

}



/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 767px) {

    .table-card-header {

        align-items: flex-start;

        flex-direction: column;

    }



    .summary-card {

        padding: 18px;

    }



    .filter-card {

        padding: 20px;

    }



    .page-header > div {

        align-items: flex-start !important;

    }



    .btn-kembali {

        padding: 9px 12px;

        font-size: 13px;

    }

}

</style>
   <a href="home.php?page=laporan" class="btn btn-kembali">
       <i class="bi bi-arrow-left me-1"></i>
       Kembali ke Laporan
   </a>
