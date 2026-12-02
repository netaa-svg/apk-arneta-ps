<?php

// ==================================================
// DATA TRANSAKSI
// ==================================================

$data = mysqli_query($koneksi, "

    SELECT

        transaksi.id_transaksi,

        transaksi.tanggal,

        transaksi.total_harga,

        GROUP_CONCAT(

            CONCAT(

                detail_transaksi.nama_produk,

                ' (',

                detail_transaksi.jumlah,

                ')'

            )

            SEPARATOR ', '

        ) AS barang_dibeli

    FROM transaksi

    LEFT JOIN detail_transaksi

        ON transaksi.id_transaksi = detail_transaksi.id_transaksi

    GROUP BY

        transaksi.id_transaksi,

        transaksi.tanggal,

        transaksi.total_harga

    ORDER BY transaksi.id_transaksi ASC

") or die(
    "Query Transaksi Error: "
    . mysqli_error($koneksi)
);


// ==================================================
// RINGKASAN
// ==================================================

$totalTransaksi = mysqli_num_rows($data);

$totalPendapatan = 0;

while ($r = mysqli_fetch_assoc($data)) {

    $totalPendapatan += $r['total_harga'];

}

mysqli_data_seek($data, 0);

?>


<div class="container-fluid">

    <style>

        :root {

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

            --shadow: 0 10px 30px rgba(95, 81, 69, .08);
            --shadow-hover: 0 15px 35px rgba(95, 81, 69, .13);

        }


        /* ==================================================
           HEADER
        ================================================== */

        .transaksi-header {

            margin-bottom: 28px;

        }

        .transaksi-header h3 {

            color: var(--dark);
            font-weight: 700;

        }

        .transaksi-header h3 i {

            color: var(--orange);

        }

        .transaksi-header p {

            color: var(--muted);

        }


        /* ==================================================
           BUTTON TRANSAKSI BARU
        ================================================== */

        .btn-transaksi-baru {

            display: inline-flex;

            align-items: center;
            gap: 7px;

            padding: 11px 19px;

            border: none;
            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    var(--orange),
                    var(--pink)
                );

            color: white;

            font-weight: 600;

            text-decoration: none;

            box-shadow:
                0 8px 20px
                rgba(221, 161, 94, .20);

            transition: .3s ease;

        }

        .btn-transaksi-baru:hover {

            color: white;

            transform: translateY(-3px);

            box-shadow:
                0 12px 25px
                rgba(221, 161, 94, .28);

        }


        /* ==================================================
           SUMMARY CARD
        ================================================== */

        .summary-card {

            border: none;
            border-radius: 20px;

            background: var(--white);

            box-shadow: var(--shadow);

            transition: .3s ease;

        }

        .summary-card:hover {

            transform: translateY(-4px);

            box-shadow: var(--shadow-hover);

        }

        .summary-icon {

            width: 54px;
            height: 54px;

            min-width: 54px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            font-size: 22px;

        }

        .summary-icon.orange {

            background: var(--orange-soft);
            color: #B87932;

        }

        .summary-icon.pink {

            background: var(--pink-soft);
            color: #C96F86;

        }

        .summary-label {

            color: var(--muted);

            font-size: 13px;

        }

        .summary-value {

            color: var(--dark);

            font-weight: 800;

            margin: 2px 0 0;

        }


        /* ==================================================
           FILTER CARD
        ================================================== */

        .filter-card {

            border: none;
            border-radius: 20px;

            background: var(--white);

            box-shadow: var(--shadow);

        }

        .filter-title {

            color: var(--dark);

            font-weight: 700;

        }

        .filter-title i {

            color: var(--orange);

        }

        .form-label {

            color: var(--dark);

            font-size: 14px;

        }

        .form-control {

            min-height: 44px;

            border: 1px solid #eadfd2;

            border-radius: 12px;

            color: var(--dark);

        }

        .form-control:focus {

            border-color: var(--orange);

            box-shadow:
                0 0 0 .2rem
                rgba(221, 161, 94, .15);

        }


        /* ==================================================
           RESET BUTTON
        ================================================== */

        .btn-reset {

            min-height: 44px;

            border-radius: 12px;

            background: var(--green-soft);

            border: 1px solid #D5E5C9;

            color: #627650;

            font-weight: 600;

            transition: .25s ease;

        }

        .btn-reset:hover {

            background: var(--green);

            color: var(--dark);

            transform: translateY(-2px);

        }


        /* ==================================================
           TABLE CARD
        ================================================== */

        .table-card {

            border: none;

            border-radius: 20px;

            background: var(--white);

            box-shadow: var(--shadow);

            overflow: hidden;

        }


        /* ==================================================
           TABLE HEADER
        ================================================== */

        .table-header {

            padding: 21px 24px;

            background:
                linear-gradient(
                    135deg,
                    var(--orange),
                    var(--pink)
                );

            color: white;

        }

        .table-header h5 {

            margin: 0;

            font-weight: 700;

        }

        .table-header small {

            opacity: .9;

        }

        .transaction-count {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 8px 13px;

            border-radius: 30px;

            background: rgba(255,255,255,.20);

            color: white;

            font-size: 12px;

            font-weight: 600;

        }


        /* ==================================================
           TABLE
        ================================================== */

        .table-wrapper {

            padding: 10px 20px 20px;

        }

        #tabelTransaksi {

            margin-bottom: 0;

        }

        #tabelTransaksi thead th {

            padding: 15px 12px;

            border-bottom: 2px solid var(--pink);

            color: var(--dark);

            font-size: 13px;

            font-weight: 700;

            white-space: nowrap;

        }

        #tabelTransaksi tbody td {

            padding: 16px 12px;

            border-bottom: 1px solid #f2ece5;

            color: var(--dark);

        }

        #tabelTransaksi tbody tr {

            transition: .2s ease;

        }

        #tabelTransaksi tbody tr:hover {

            background: #fffaf2;

        }


        /* ==================================================
           ID TRANSAKSI
        ================================================== */

        .trx-badge {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 8px 12px;

            border-radius: 10px;

            background: var(--green-soft);

            color: #60734F;

            font-size: 12px;

            font-weight: 700;

        }


        /* ==================================================
           BARANG
        ================================================== */

        .barang-dibeli {

            display: block;

            max-width: 330px;

            color: var(--muted);

            line-height: 1.6;

            font-size: 13px;

        }


        /* ==================================================
           TOTAL HARGA
        ================================================== */

        .total-harga {

            color: #B87932;

            font-weight: 800;

            white-space: nowrap;

        }


        /* ==================================================
           DELETE BUTTON
        ================================================== */

        .btn-hapus-transaksi {

            width: 38px;
            height: 38px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            border: none;

            border-radius: 11px;

            background: var(--pink-soft);

            color: #C96F86;

            transition: .25s ease;

        }

        .btn-hapus-transaksi:hover {

            background: var(--pink);

            color: white;

            transform: translateY(-2px);

        }


        /* ==================================================
           EMPTY STATE
        ================================================== */

        .empty-icon {

            width: 80px;
            height: 80px;

            display: flex;

            align-items: center;
            justify-content: center;

            margin: 0 auto;

            border-radius: 50%;

            background: var(--orange-soft);

            color: var(--orange);

            font-size: 38px;

        }

        .empty-title {

            color: var(--dark);

            font-weight: 700;

        }

        .empty-text {

            color: var(--muted);

        }


        /* ==================================================
           RESPONSIVE
        ================================================== */

        @media (max-width: 768px) {

            .transaksi-header {

                align-items: flex-start !important;

                flex-direction: column;

                gap: 15px;

            }

            .btn-transaksi-baru {

                width: 100%;

                justify-content: center;

            }

            .table-header {

                padding: 18px;

            }

            .table-wrapper {

                padding: 5px 10px 15px;

            }

            .barang-dibeli {

                max-width: 220px;

            }

        }

    </style>


    <!-- ==================================================
         HEADER
    ================================================== -->

    <div
        class="transaksi-header
               d-flex
               justify-content-between
               align-items-center"
    >

        <div>

            <h3 class="mb-1">

                <i class="bi bi-cart3 me-2"></i>

                Transaksi Penjualan

            </h3>

            <p class="mb-0">

                Kelola transaksi penjualan Toko ARNETA P.S

            </p>

        </div>


        <!-- TRANSAKSI BARU -->

        <a
            href="home.php?page=transaksi_tambah"
            class="btn-transaksi-baru"
        >

            <i class="bi bi-plus-circle-fill"></i>

            Transaksi Baru

        </a>

    </div>


    <!-- ==================================================
         RINGKASAN
    ================================================== -->

    <div class="row g-3 mb-4">


        <!-- TOTAL TRANSAKSI -->

        <div class="col-md-6 col-xl-4">

            <div class="summary-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon orange me-3">

                            <i class="bi bi-receipt"></i>

                        </div>

                        <div>

                            <div class="summary-label">

                                Total Transaksi

                            </div>

                            <h4 class="summary-value">

                                <?= $totalTransaksi; ?>

                            </h4>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TOTAL PENDAPATAN -->

        <div class="col-md-6 col-xl-4">

            <div class="summary-card h-100">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div class="summary-icon pink me-3">

                            <i class="bi bi-cash-stack"></i>

                        </div>

                        <div>

                            <div class="summary-label">

                                Total Pendapatan

                            </div>

                            <h5 class="summary-value">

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

        </div>

    </div>


    <!-- ==================================================
         FILTER TANGGAL
    ================================================== -->

    <div class="filter-card mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-3">

                <i
                    class="bi bi-funnel-fill me-2"
                    style="color:#DDA15E;"
                ></i>

                <h6 class="filter-title mb-0">

                    Filter Transaksi

                </h6>

            </div>


            <div class="row align-items-end g-3">

                <div class="col-md-6">

                    <label
                        for="filterTanggal"
                        class="form-label fw-semibold"
                    >

                        <i class="bi bi-calendar3 me-1"></i>

                        Cari Transaksi Berdasarkan Tanggal

                    </label>

                    <input
                        type="date"
                        id="filterTanggal"
                        class="form-control"
                    >

                </div>


                <div class="col-md-2">

                    <button
                        type="button"
                        id="resetFilter"
                        class="btn btn-reset w-100"
                    >

                        <i class="bi bi-arrow-counterclockwise me-1"></i>

                        Reset

                    </button>

                </div>

            </div>

        </div>

    </div>


    <!-- ==================================================
         TABEL TRANSAKSI
    ================================================== -->

    <div class="table-card">


        <!-- TABLE HEADER -->

        <div class="table-header">

            <div
                class="d-flex
                       justify-content-between
                       align-items-center
                       gap-3"
            >

                <div>

                    <h5>

                        <i class="bi bi-receipt-cutoff me-2"></i>

                        Daftar Transaksi

                    </h5>

                    <small>

                        Seluruh transaksi penjualan yang telah tersimpan

                    </small>

                </div>


                <span class="transaction-count">

                    <i class="bi bi-database-check"></i>

                    <?= $totalTransaksi; ?> Transaksi

                </span>

            </div>

        </div>


        <!-- TABLE -->

        <div class="table-wrapper">

            <div class="table-responsive">

                <table
                    class="table align-middle"
                    id="tabelTransaksi"
                >

                    <thead>

                        <tr>

                            <th width="60">
                                No
                            </th>

                            <th>
                                ID Transaksi
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Barang yang Dibeli
                            </th>

                            <th>
                                Total Harga
                            </th>

                            <th
                                width="100"
                                class="text-center"
                            >
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    if ($totalTransaksi > 0) {

                        $no = 1;

                        while ($row = mysqli_fetch_assoc($data)) {

                    ?>

                        <tr
                            data-tanggal="<?= date(
                                'Y-m-d',
                                strtotime($row['tanggal'])
                            ); ?>"
                        >

                            <!-- NOMOR -->

                            <td class="text-muted fw-semibold">

                                <?= $no++; ?>

                            </td>


                            <!-- ID TRANSAKSI -->

                            <td>

                                <span class="trx-badge">

                                    <i class="bi bi-receipt"></i>

                                    TRX-<?= (int)$row['id_transaksi']; ?>

                                </span>

                            </td>


                            <!-- TANGGAL -->

                            <td>

                                <strong>

                                    <?= date(
                                        'd M Y',
                                        strtotime($row['tanggal'])
                                    ); ?>

                                </strong>

                                <br>

                                <small class="text-muted">

                                    <?= date(
                                        'H:i',
                                        strtotime($row['tanggal'])
                                    ); ?>

                                    WIB

                                </small>

                            </td>


                            <!-- BARANG -->

                            <td>

                                <?php if (!empty($row['barang_dibeli'])) { ?>

                                    <span
                                        class="barang-dibeli"
                                        title="<?= htmlspecialchars(
                                            $row['barang_dibeli']
                                        ); ?>"
                                    >

                                        <i
                                            class="bi bi-box-seam me-1"
                                            style="color:#DDA15E;"
                                        ></i>

                                        <?= htmlspecialchars(
                                            $row['barang_dibeli']
                                        ); ?>

                                    </span>

                                <?php } else { ?>

                                    <span class="text-muted">

                                        <i class="bi bi-box-seam me-1"></i>

                                        Tidak ada barang

                                    </span>

                                <?php } ?>

                            </td>


                            <!-- TOTAL -->

                            <td>

                                <span class="total-harga">

                                    Rp
                                    <?= number_format(
                                        $row['total_harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </span>

                            </td>


                            <!-- AKSI -->

                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn-hapus-transaksi"
                                    title="Hapus Transaksi"
                                    onclick="konfirmasiHapus(
                                        'home.php?page=transaksi_hapus&id=<?= (int)$row['id_transaksi']; ?>'
                                    )"
                                >

                                    <i class="bi bi-trash3"></i>

                                </button>

                            </td>

                        </tr>


                    <?php

                        }

                    } else {

                    ?>

                        <!-- DATA KOSONG -->

                        <tr>

                            <td
                                colspan="6"
                                class="text-center py-5"
                            >

                                <div class="empty-icon">

                                    <i class="bi bi-receipt"></i>

                                </div>

                                <h6 class="empty-title mt-3 mb-1">

                                    Belum Ada Transaksi

                                </h6>

                                <small class="empty-text">

                                    Klik tombol
                                    <b>"Transaksi Baru"</b>
                                    untuk membuat transaksi.

                                </small>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<!-- ==================================================
     SWEETALERT2
================================================== -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>


/* ==================================================
   KONFIRMASI HAPUS
================================================== */

function konfirmasiHapus(url) {

    Swal.fire({

        title: 'Hapus Transaksi?',

        text:
            'Data transaksi yang dihapus tidak dapat dikembalikan.',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Hapus',

        cancelButtonText: 'Batal',

        confirmButtonColor: '#E88FA3',

        cancelButtonColor: '#C6DDB3',

        background: '#FEFAE0',

        color: '#5F5145',

        reverseButtons: true,

        buttonsStyling: true

    }).then((result) => {

        if (result.isConfirmed) {

            window.location.href = url;

        }

    });

}


/* ==================================================
   FILTER TANGGAL
================================================== */

document
    .getElementById('filterTanggal')
    .addEventListener('change', function () {

        let tanggalDipilih = this.value;

        let rows = document.querySelectorAll(
            '#tabelTransaksi tbody tr[data-tanggal]'
        );


        rows.forEach(function (row) {

            let tanggalTransaksi =
                row.getAttribute('data-tanggal');


            if (
                tanggalDipilih === '' ||
                tanggalTransaksi === tanggalDipilih
            ) {

                row.style.display = '';

            } else {

                row.style.display = 'none';

            }

        });

    });


/* ==================================================
   RESET FILTER
================================================== */

document
    .getElementById('resetFilter')
    .addEventListener('click', function () {

        document
            .getElementById('filterTanggal')
            .value = '';


        let rows = document.querySelectorAll(
            '#tabelTransaksi tbody tr[data-tanggal]'
        );


        rows.forEach(function (row) {

            row.style.display = '';

        });

    });

</script>