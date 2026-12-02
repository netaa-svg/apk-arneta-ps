<?php

// ========================================
// AMBIL ID PRODUK
// ========================================

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;


// ========================================
// AMBIL DATA PRODUK
// ========================================

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM produk WHERE id_produk='$id'"
);

$row = mysqli_fetch_assoc($data);


// ========================================
// CEK DATA
// ========================================

if (!$row) {

    echo "
    <script>
        alert('Data produk tidak ditemukan!');
        window.location='home.php?page=produk';
    </script>
    ";

    exit;
}


// ========================================
// AMBIL DATA KATEGORI
// ========================================

$kategori = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);


// ========================================
// PROSES UPDATE
// ========================================

if (isset($_POST['update'])) {

    $id_kategori = mysqli_real_escape_string(
        $koneksi,
        $_POST['id_kategori']
    );

    $nama = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_produk']
    );

    $harga = mysqli_real_escape_string(
        $koneksi,
        $_POST['harga']
    );

    $harga_modal = mysqli_real_escape_string(
        $koneksi,
        $_POST['harga_modal']
    );

    $stok = mysqli_real_escape_string(
        $koneksi,
        $_POST['stok']
    );

    $satuan = mysqli_real_escape_string(
        $koneksi,
        $_POST['satuan']
    );


    // ========================================
    // VALIDASI
    // ========================================

    if (
        $id_kategori == "" ||
        $nama == "" ||
        $harga == "" ||
        $harga_modal == "" ||
        $stok == "" ||
        $satuan == ""
    ) {

        echo "
        <script>
            alert('Semua data produk wajib diisi!');
            window.history.back();
        </script>
        ";

        exit;
    }


    // ========================================
    // UPDATE DATA
    // ========================================

    $query = mysqli_query(
        $koneksi,
        "
        UPDATE produk SET

            id_kategori='$id_kategori',

            nama_produk='$nama',

            harga='$harga',

            harga_modal='$harga_modal',

            stok='$stok',

            satuan='$satuan'

        WHERE id_produk='$id'
        "
    );


    // ========================================
    // BERHASIL
    // ========================================

    if ($query) {

        echo "
        <script>

            alert('Produk berhasil diperbarui!');

            window.location='home.php?page=produk';

        </script>
        ";

        exit;
    }


    // ========================================
    // GAGAL
    // ========================================

    else {

        echo "
        <script>

            alert('Produk gagal diperbarui!');

            window.history.back();

        </script>
        ";

        exit;
    }

}

?>

<style>

    /* ========================================
       PALETTE
    ======================================== */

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

        --shadow:
            0 10px 30px rgba(95,81,69,0.08);

        --shadow-hover:
            0 15px 35px rgba(95,81,69,0.13);
    }


    /* ========================================
       WRAPPER
    ======================================== */

    .produk-edit-wrapper {

        width: 100%;

        padding-bottom: 30px;
    }


    /* ========================================
       CARD
    ======================================== */

    .produk-edit-card {

        border: none;

        border-radius: 24px;

        overflow: hidden;

        background: var(--white);

        box-shadow: var(--shadow);
    }


    /* ========================================
       HEADER
    ======================================== */

    .produk-edit-header {

        background:
            linear-gradient(
                135deg,
                var(--pink),
                var(--orange)
            );

        color: white;

        padding: 30px 34px;
    }


    .produk-edit-header-content {

        display: flex;

        align-items: center;

        gap: 18px;
    }


    .produk-edit-icon {

        width: 62px;
        height: 62px;

        border-radius: 18px;

        background:
            rgba(255,255,255,0.22);

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 29px;

        flex-shrink: 0;

        box-shadow:
            0 8px 20px rgba(95,81,69,0.10);
    }


    .produk-edit-header h4 {

        margin: 0;

        font-size: 24px;

        font-weight: 700;

        letter-spacing: -0.3px;
    }


    .produk-edit-header p {

        margin: 6px 0 0;

        font-size: 14px;

        opacity: 0.95;
    }


    /* ========================================
       BODY
    ======================================== */

    .produk-edit-body {

        padding: 34px;
    }


    /* ========================================
       SECTION
    ======================================== */

    .produk-edit-section {

        background: #FFFDF7;

        border-radius: 18px;

        padding: 25px;

        margin-bottom: 24px;

        border: 1px solid #F1E6D2;
    }


    .produk-edit-section:last-of-type {

        margin-bottom: 22px;
    }


    /* ========================================
       SECTION TITLE
    ======================================== */

    .produk-edit-section-title {

        display: flex;

        align-items: center;

        gap: 11px;

        font-size: 17px;

        font-weight: 700;

        color: var(--dark);

        margin-bottom: 22px;
    }


    .produk-edit-section-icon {

        width: 38px;
        height: 38px;

        border-radius: 11px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: var(--pink-soft);

        color: #B96679;

        font-size: 17px;
    }


    .produk-edit-section-icon.green {

        background: var(--green-soft);

        color: #657A55;
    }


    /* ========================================
       LABEL
    ======================================== */

    .produk-edit-body .form-label {

        color: var(--dark);

        font-size: 14px;

        margin-bottom: 8px;
    }


    /* ========================================
       INPUT & SELECT
    ======================================== */

    .produk-edit-body .form-control,
    .produk-edit-body .form-select {

        border: 1px solid #E8DDD0;

        border-radius: 12px;

        padding: 12px 14px;

        min-height: 47px;

        background: #FFFFFF;

        color: var(--dark);

        box-shadow: none;

        transition: all 0.2s ease;
    }


    .produk-edit-body .form-control::placeholder {

        color: #B1A69C;
    }


    .produk-edit-body .form-control:focus,
    .produk-edit-body .form-select:focus {

        border-color: var(--pink);

        box-shadow:
            0 0 0 4px
            rgba(232,143,163,0.13);
    }


    /* ========================================
       HARGA JUAL
    ======================================== */

    .harga-prefix {

        background: var(--orange-soft);

        border: 1px solid #E8D1AC;

        color: #9A672A;

        font-weight: 700;

        border-radius: 12px 0 0 12px;

        padding-left: 16px;

        padding-right: 16px;
    }


    /* ========================================
       HARGA MODAL
    ======================================== */

    .harga-modal-prefix {

        background: var(--green-soft);

        border: 1px solid #CFE0BF;

        color: #617451;

        font-weight: 700;

        border-radius: 12px 0 0 12px;

        padding-left: 16px;

        padding-right: 16px;
    }


    .harga-input {

        border-radius: 0 12px 12px 0 !important;
    }


    /* ========================================
       STOK
    ======================================== */

    .stok-input:focus {

        border-color: var(--green) !important;

        box-shadow:
            0 0 0 4px
            rgba(198,221,179,0.20) !important;
    }


    /* ========================================
       SATUAN
    ======================================== */

    .satuan-input:focus {

        border-color: var(--pink) !important;

        box-shadow:
            0 0 0 4px
            rgba(232,143,163,0.13) !important;
    }


    /* ========================================
       INFO BOX
    ======================================== */

    .produk-edit-info {

        display: flex;

        align-items: flex-start;

        gap: 12px;

        background: var(--green-soft);

        border: 1px solid #D5E4C8;

        border-radius: 14px;

        padding: 15px 17px;

        color: #68745F;

        font-size: 13px;

        line-height: 1.6;

        margin-top: 4px;
    }


    .produk-edit-info i {

        color: #70865D;

        font-size: 18px;

        flex-shrink: 0;

        margin-top: 1px;
    }


    .produk-edit-info strong {

        color: #59684E;
    }


    /* ========================================
       ACTIONS
    ======================================== */

    .produk-edit-actions {

        display: flex;

        justify-content: flex-end;

        align-items: center;

        gap: 10px;

        padding-top: 24px;

        border-top: 1px solid #F0E7DD;

        margin-top: 24px;
    }


    /* ========================================
       BUTTON KEMBALI
    ======================================== */

    .btn-edit-kembali {

        background: #F3F0EC;

        color: #70675F;

        border: 1px solid #E7E0D9;

        border-radius: 12px;

        padding: 11px 22px;

        font-weight: 600;

        transition: all 0.2s ease;
    }


    .btn-edit-kembali:hover {

        background: #EAE5DF;

        color: var(--dark);

        transform: translateY(-1px);
    }


    /* ========================================
       BUTTON RESET
    ======================================== */

    .btn-edit-reset {

        background: var(--cream);

        color: #9A672A;

        border: 1px solid #E8D5B8;

        border-radius: 12px;

        padding: 11px 22px;

        font-weight: 600;

        transition: all 0.2s ease;
    }


    .btn-edit-reset:hover {

        background: var(--orange-soft);

        color: #86581F;

        transform: translateY(-1px);
    }


    /* ========================================
       BUTTON UPDATE
    ======================================== */

    .btn-update-produk {

        background:
            linear-gradient(
                135deg,
                var(--pink),
                var(--orange)
            );

        color: white;

        border: none;

        border-radius: 12px;

        padding: 11px 25px;

        font-weight: 600;

        box-shadow:
            0 6px 16px
            rgba(232,143,163,0.20);

        transition: all 0.2s ease;
    }


    .btn-update-produk:hover {

        color: white;

        transform: translateY(-2px);

        box-shadow:
            0 9px 20px
            rgba(232,143,163,0.27);
    }


    /* ========================================
       RESPONSIVE
    ======================================== */

    @media (max-width: 992px) {

        .produk-edit-body {

            padding: 25px;
        }


        .produk-edit-section {

            padding: 22px;
        }

    }


    @media (max-width: 768px) {

        .produk-edit-header {

            padding: 24px;
        }


        .produk-edit-header h4 {

            font-size: 21px;
        }


        .produk-edit-header p {

            font-size: 13px;
        }


        .produk-edit-body {

            padding: 20px;
        }


        .produk-edit-section {

            padding: 18px;
        }


        .produk-edit-actions {

            flex-direction: column;

            align-items: stretch;
        }


        .btn-edit-kembali,
        .btn-edit-reset,
        .btn-update-produk {

            width: 100%;

            justify-content: center;
        }

    }


    @media (max-width: 480px) {

        .produk-edit-header-content {

            align-items: flex-start;
        }


        .produk-edit-icon {

            width: 52px;
            height: 52px;

            font-size: 24px;
        }


        .produk-edit-header h4 {

            font-size: 19px;
        }


        .produk-edit-header p {

            line-height: 1.5;
        }

    }

</style>


<div class="container-fluid produk-edit-wrapper">

    <!-- ========================================
         CARD UTAMA
    ======================================== -->

    <div class="produk-edit-card">


        <!-- ========================================
             HEADER
        ======================================== -->

        <div class="produk-edit-header">

            <div class="produk-edit-header-content">

                <div class="produk-edit-icon">

                    <i class="bi bi-pencil-square"></i>

                </div>

                <div>

                    <h4>
                        Edit Produk
                    </h4>

                    <p>
                        Perbarui informasi produk
                        Toko ARNETA P.S
                    </p>

                </div>

            </div>

        </div>


        <!-- ========================================
             BODY
        ======================================== -->

        <div class="produk-edit-body">

            <form
                method="POST"
                action="home.php?page=produk_edit&id=<?= $id; ?>"
                id="formEditProduk"
            >


                <!-- ========================================
                     INFORMASI DASAR
                ======================================== -->

                <div class="produk-edit-section">

                    <div class="produk-edit-section-title">

                        <div class="produk-edit-section-icon">

                            <i class="bi bi-info-circle"></i>

                        </div>

                        Informasi Dasar

                    </div>


                    <div class="row g-4">


                        <!-- KATEGORI -->

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Kategori Produk
                            </label>

                            <select
                                name="id_kategori"
                                id="id_kategori"
                                class="form-select"
                                required
                            >

                                <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>

                                    <option
                                        value="<?= $k['id_kategori']; ?>"
                                        <?= (
                                            $k['id_kategori']
                                            ==
                                            $row['id_kategori']
                                        )
                                        ? 'selected'
                                        : ''; ?>
                                    >

                                        <?= htmlspecialchars(
                                            $k['nama_kategori']
                                        ); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- NAMA PRODUK -->

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input
                                type="text"
                                name="nama_produk"
                                id="nama_produk"
                                class="form-control"
                                value="<?= htmlspecialchars(
                                    $row['nama_produk']
                                ); ?>"
                                placeholder="Masukkan nama produk..."
                                required
                            >

                        </div>

                    </div>

                </div>


                <!-- ========================================
                     HARGA & STOK
                ======================================== -->

                <div class="produk-edit-section">

                    <div class="produk-edit-section-title">

                        <div class="produk-edit-section-icon green">

                            <i class="bi bi-box"></i>

                        </div>

                        Harga & Stok

                    </div>


                    <div class="row g-4">


                        <!-- HARGA JUAL -->

                        <div class="col-lg-3 col-md-6">

                            <label class="form-label fw-semibold">
                                Harga Jual
                            </label>

                            <div class="input-group">

                                <span class="input-group-text harga-prefix">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    name="harga"
                                    id="harga"
                                    class="form-control harga-input"
                                    value="<?= $row['harga']; ?>"
                                    min="0"
                                    required
                                >

                            </div>

                        </div>


                        <!-- HARGA MODAL -->

                        <div class="col-lg-3 col-md-6">

                            <label class="form-label fw-semibold">
                                Harga Modal
                            </label>

                            <div class="input-group">

                                <span class="input-group-text harga-modal-prefix">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    name="harga_modal"
                                    id="harga_modal"
                                    class="form-control harga-input"
                                    value="<?= $row['harga_modal']; ?>"
                                    min="0"
                                    required
                                >

                            </div>

                        </div>


                        <!-- STOK -->

                        <div class="col-lg-3 col-md-6">

                            <label class="form-label fw-semibold">
                                Stok
                            </label>

                            <input
                                type="number"
                                name="stok"
                                id="stok"
                                class="form-control stok-input"
                                value="<?= $row['stok']; ?>"
                                min="0"
                                required
                            >

                        </div>


                        <!-- SATUAN -->

                        <div class="col-lg-3 col-md-6">

                            <label class="form-label fw-semibold">
                                Satuan
                            </label>

                            <input
                                type="text"
                                name="satuan"
                                id="satuan"
                                class="form-control satuan-input"
                                value="<?= htmlspecialchars(
                                    $row['satuan']
                                ); ?>"
                                placeholder="Kg, Bungkus, Ekor"
                                required
                            >

                        </div>

                    </div>


                    <!-- INFO -->

                    <div class="produk-edit-info">

                        <i class="bi bi-lightbulb"></i>

                        <div>

                            <strong>Tips:</strong>

                            Pastikan harga jual, harga modal, stok,
                            dan satuan sudah sesuai sebelum melakukan
                            pembaruan data produk.

                        </div>

                    </div>

                </div>


                <!-- ========================================
                     ACTION
                ======================================== -->

                <div class="produk-edit-actions">


                    <!-- KEMBALI -->

                    <a
                        href="home.php?page=produk"
                        class="btn btn-edit-kembali"
                    >

                        <i class="bi bi-arrow-left me-1"></i>

                        Kembali

                    </a>


                    <!-- RESET -->

                    <button
                        type="button"
                        class="btn btn-edit-reset"
                        id="resetEditProduk"
                    >

                        <i class="bi bi-arrow-counterclockwise me-1"></i>

                        Reset

                    </button>


                    <!-- UPDATE -->

                    <button
                        type="submit"
                        name="update"
                        class="btn btn-update-produk"
                    >

                        <i class="bi bi-check-circle me-1"></i>

                        Update Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<script>

document.addEventListener("DOMContentLoaded", function () {

    const resetButton =
        document.getElementById("resetEditProduk");

    const form =
        document.getElementById("formEditProduk");


    if (!resetButton || !form) {
        return;
    }


    // ========================================
    // DATA AWAL PRODUK
    // ========================================

    const dataAwal = {

        id_kategori:
            <?= json_encode($row['id_kategori']); ?>,

        nama_produk:
            <?= json_encode($row['nama_produk']); ?>,

        harga:
            <?= json_encode($row['harga']); ?>,

        harga_modal:
            <?= json_encode($row['harga_modal']); ?>,

        stok:
            <?= json_encode($row['stok']); ?>,

        satuan:
            <?= json_encode($row['satuan']); ?>

    };


    // ========================================
    // RESET KE DATA AWAL
    // ========================================

    resetButton.addEventListener("click", function () {

        document.getElementById("id_kategori").value =
            dataAwal.id_kategori;

        document.getElementById("nama_produk").value =
            dataAwal.nama_produk;

        document.getElementById("harga").value =
            dataAwal.harga;

        document.getElementById("harga_modal").value =
            dataAwal.harga_modal;

        document.getElementById("stok").value =
            dataAwal.stok;

        document.getElementById("satuan").value =
            dataAwal.satuan;


        // Fokus kembali ke nama produk

        document.getElementById("nama_produk").focus();

    });

});

</script>