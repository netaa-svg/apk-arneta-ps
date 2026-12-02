```php
<?php

// ================= KONEKSI DATABASE =================
include "../config/koneksi.php";

// ================= CEK ID =================
if (!isset($_GET['id']) || empty($_GET['id'])) {

    echo "
    <script>
        alert('ID transaksi tidak ditemukan!');
        window.location='index.php';
    </script>
    ";
    exit;
}

$id = mysqli_real_escape_string(
    $koneksi,
    $_GET['id']
);

// ================= DATA TRANSAKSI =================
$transaksi = mysqli_query($koneksi, "
    SELECT *
    FROM transaksi
    WHERE id_transaksi='$id'
");

$dataTransaksi = mysqli_fetch_assoc($transaksi);

// ================= CEK DATA =================
if (!$dataTransaksi) {

    echo "
    <script>
        alert('Data transaksi tidak ditemukan!');
        window.location='index.php';
    </script>
    ";
    exit;
}

// ================= DETAIL TRANSAKSI =================
$detail = mysqli_query($koneksi, "
    SELECT
        detail_transaksi.*,
        produk.nama_produk,
        produk.satuan
    FROM detail_transaksi
    JOIN produk
        ON detail_transaksi.id_produk = produk.id_produk
    WHERE detail_transaksi.id_transaksi='$id'
    ORDER BY detail_transaksi.id_detail ASC
");

// ================= HITUNG TOTAL PRODUK =================
$totalProduk = 0;

$dataDetail = [];

while ($row = mysqli_fetch_assoc($detail)) {
    $dataDetail[] = $row;
    $totalProduk += (int)$row['jumlah'];
}

?>

<style>

/* =========================
   DETAIL TRANSAKSI
========================= */

.detail-wrapper {
    padding: 10px 5px 40px;
}

/* HEADER */
.detail-header {
    background: linear-gradient(
        135deg,
        #fff8f8,
        #fff1f3
    );
    border-radius: 20px;
    padding: 25px 28px;
    margin-bottom: 22px;
    border: 1px solid #f5dfe3;
}

.detail-title {
    color: #9D8189;
    font-weight: 700;
    margin-bottom: 5px;
}

.detail-subtitle {
    color: #8b8b8b;
    margin: 0;
    font-size: 14px;
}

.btn-kembali {
    border: 1px solid #d8c2c7;
    color: #9D8189;
    background: white;
    border-radius: 12px;
    padding: 10px 17px;
    font-weight: 500;
    transition: 0.2s;
}

.btn-kembali:hover {
    background: #FDE2E4;
    color: #9D8189;
    border-color: #F4ACB7;
}

/* =========================
   INFO CARD
========================= */

.info-card {
    border: none;
    border-radius: 18px;
    background: white;
    box-shadow: 0 5px 18px rgba(157, 129, 137, 0.08);
    height: 100%;
}

.info-card .card-body {
    padding: 22px;
}

.info-icon {
    width: 52px;
    height: 52px;
    min-width: 52px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.icon-pink {
    background: #FDE2E4;
    color: #9D8189;
}

.icon-cream {
    background: #FFF1E6;
    color: #9D8189;
}

.icon-green {
    background: #D8E2DC;
    color: #6B705C;
}

.info-label {
    color: #999;
    font-size: 12px;
    margin-bottom: 4px;
}

.info-value {
    font-weight: 600;
    color: #444;
    font-size: 15px;
}

.transaction-badge {
    background: #FDE2E4;
    color: #9D8189;
    border-radius: 8px;
    padding: 7px 11px;
    font-weight: 600;
    font-size: 13px;
}

.total-value {
    color: #6B705C;
    font-size: 18px;
    font-weight: 700;
}

/* =========================
   DETAIL PRODUK CARD
========================= */

.product-card {
    margin-top: 22px;
    border: none;
    border-radius: 20px;
    background: white;
    box-shadow: 0 5px 20px rgba(157, 129, 137, 0.08);
    overflow: hidden;
}

.product-header {
    padding: 24px 26px;
    border-bottom: 1px solid #f1e5e7;
}

.product-title {
    color: #9D8189;
    font-weight: 700;
    margin-bottom: 3px;
}

.product-subtitle {
    color: #999;
    font-size: 13px;
}

.product-count {
    background: #FDE2E4;
    color: #9D8189;
    border-radius: 10px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 600;
}

/* =========================
   TABLE
========================= */

.product-table {
    margin: 0;
}

.product-table thead th {
    background: #F4ACB7;
    color: white;
    font-size: 13px;
    font-weight: 600;
    padding: 14px 18px;
    border: none;
}

.product-table tbody td {
    padding: 16px 18px;
    border-color: #f3eeee;
    color: #555;
    font-size: 14px;
}

.product-table tbody tr:hover {
    background: #fffafb;
}

.nomor {
    color: #aaa;
    font-weight: 600;
}

.product-name {
    color: #444;
    font-weight: 600;
}

.product-unit {
    color: #999;
    font-size: 12px;
    margin-top: 3px;
}

.qty-badge {
    background: #D8E2DC;
    color: #555;
    border-radius: 8px;
    padding: 6px 11px;
    font-weight: 600;
    font-size: 12px;
}

.price {
    color: #666;
}

.subtotal {
    color: #555;
    font-weight: 700;
}

/* =========================
   TOTAL
========================= */

.product-table tfoot td {
    padding: 18px;
    background: #fffafa;
    border-top: 2px solid #FDE2E4;
}

.total-label {
    color: #777;
    font-weight: 600;
}

.total-price {
    color: #9D8189;
    font-size: 19px;
    font-weight: 700;
}

/* =========================
   EMPTY
========================= */

.empty-detail {
    padding: 55px 20px !important;
    color: #aaa;
}

.empty-detail i {
    font-size: 48px;
    color: #d8c2c7;
}

.empty-detail strong {
    color: #888;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 768px) {

    .detail-header {
        padding: 20px;
    }

    .detail-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 15px;
    }

    .btn-kembali {
        width: 100%;
        text-align: center;
    }

    .product-header {
        padding: 20px;
    }

    .product-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
    }

    .product-table thead th,
    .product-table tbody td {
        white-space: nowrap;
    }
}

</style>


<div class="container-fluid detail-wrapper">

    <!-- ================= HEADER ================= -->

    <div class="detail-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h3 class="detail-title">
                    <i class="bi bi-receipt me-2"></i>
                    Detail Transaksi
                </h3>

                <p class="detail-subtitle">
                    Informasi lengkap transaksi penjualan Toko ARNETA P.S
                </p>

            </div>

            <!-- KEMBALI KE INDEX TRANSAKSI -->

            <a
                href="index.php"
                class="btn btn-kembali"
            >
                <i class="bi bi-arrow-left me-2"></i>
                Kembali
            </a>

        </div>

    </div>


    <!-- ================= INFORMASI TRANSAKSI ================= -->

    <div class="row g-3">

        <!-- ID TRANSAKSI -->

        <div class="col-md-4">

            <div class="card info-card">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="info-icon icon-pink me-3">

                            <i class="bi bi-receipt"></i>

                        </div>

                        <div>

                            <div class="info-label">
                                ID TRANSAKSI
                            </div>

                            <span class="transaction-badge">
                                TRX-<?= htmlspecialchars(
                                    $dataTransaksi['id_transaksi']
                                ); ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TANGGAL -->

        <div class="col-md-4">

            <div class="card info-card">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="info-icon icon-cream me-3">

                            <i class="bi bi-calendar-event"></i>

                        </div>

                        <div>

                            <div class="info-label">
                                TANGGAL TRANSAKSI
                            </div>

                            <div class="info-value">

                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime(
                                        $dataTransaksi['tanggal']
                                    )
                                ); ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TOTAL PEMBAYARAN -->

        <div class="col-md-4">

            <div class="card info-card">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="info-icon icon-green me-3">

                            <i class="bi bi-cash-stack"></i>

                        </div>

                        <div>

                            <div class="info-label">
                                TOTAL PEMBAYARAN
                            </div>

                            <div class="total-value">

                                Rp <?= number_format(
                                    $dataTransaksi['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= DETAIL PRODUK ================= -->

    <div class="product-card">

        <!-- HEADER PRODUK -->

        <div class="product-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="product-title">

                        <i class="bi bi-box-seam me-2"></i>

                        Produk yang Dibeli

                    </h5>

                    <div class="product-subtitle">

                        Daftar produk yang terdapat dalam transaksi ini

                    </div>

                </div>

                <span class="product-count">

                    <?= count($dataDetail); ?> Jenis Produk

                </span>

            </div>

        </div>


        <!-- ================= TABEL ================= -->

        <div class="table-responsive">

            <table class="table product-table align-middle">

                <thead>

                    <tr>

                        <th width="70">
                            No
                        </th>

                        <th>
                            Produk
                        </th>

                        <th>
                            Harga
                        </th>

                        <th class="text-center">
                            Jumlah
                        </th>

                        <th class="text-end">
                            Subtotal
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php if (count($dataDetail) > 0): ?>

                    <?php
                    $no = 1;
                    foreach ($dataDetail as $row):
                    ?>

                        <tr>

                            <!-- NO -->

                            <td class="nomor">

                                <?= $no++; ?>

                            </td>


                            <!-- PRODUK -->

                            <td>

                                <div class="product-name">

                                    <?= htmlspecialchars(
                                        $row['nama_produk']
                                    ); ?>

                                </div>

                                <div class="product-unit">

                                    <i class="bi bi-box me-1"></i>

                                    Satuan:
                                    <?= htmlspecialchars(
                                        $row['satuan']
                                    ); ?>

                                </div>

                            </td>


                            <!-- HARGA -->

                            <td class="price">

                                Rp <?= number_format(
                                    $row['harga'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </td>


                            <!-- JUMLAH -->

                            <td class="text-center">

                                <span class="qty-badge">

                                    <?= $row['jumlah']; ?>

                                </span>

                            </td>


                            <!-- SUBTOTAL -->

                            <td class="text-end subtotal">

                                Rp <?= number_format(
                                    $row['subtotal'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="5"
                            class="text-center empty-detail"
                        >

                            <i class="bi bi-box-seam"></i>

                            <br><br>

                            <strong>
                                Belum ada detail produk
                            </strong>

                            <br>

                            <small>
                                Tidak ada produk yang tercatat
                                dalam transaksi ini.
                            </small>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>


                <!-- ================= TOTAL ================= -->

                <tfoot>

                    <tr>

                        <td
                            colspan="4"
                            class="text-end total-label"
                        >

                            Total Pembayaran

                        </td>

                        <td class="text-end total-price">

                            Rp <?= number_format(
                                $dataTransaksi['total_harga'],
                                0,
                                ',',
                                '.'
                            ); ?>

                        </td>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>


</div>
```
   