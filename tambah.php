<?php

// ======================================================
// AMBIL DATA KATEGORI
// ======================================================

$kategori = mysqli_query($koneksi, "
    SELECT
        id_kategori,
        nama_kategori
    FROM kategori
    ORDER BY nama_kategori ASC
");


// ======================================================
// AMBIL DATA PRODUK
// ======================================================

$produk = mysqli_query($koneksi, "
    SELECT
        p.id_produk,
        p.id_kategori,
        p.nama_produk,
        p.harga,
        p.harga_modal,
        p.stok,
        p.satuan,
        k.nama_kategori
    FROM produk p
    LEFT JOIN kategori k
        ON p.id_kategori = k.id_kategori
    ORDER BY p.nama_produk ASC
");


// ======================================================
// HITUNG KERANJANG
// ======================================================

$total = 0;
$totalItem = 0;

if (
    isset($_SESSION['keranjang']) &&
    count($_SESSION['keranjang']) > 0
) {

    foreach ($_SESSION['keranjang'] as $item) {

        $subtotal =
            (int) $item['harga'] *
            (int) $item['jumlah'];

        $total += $subtotal;
        $totalItem += (int) $item['jumlah'];
    }
}

?>

<style>

/* ======================================================
   PALETTE
====================================================== */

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


/* ======================================================
   WRAPPER
====================================================== */

.pos-wrapper {
    width: 100%;
}


/* ======================================================
   HEADER
====================================================== */

.pos-header {
    margin-bottom: 24px;
}

.pos-header-left h3 {
    color: var(--dark);
    font-weight: 800;
    margin-bottom: 5px;
}

.pos-header-left p {
    color: var(--muted);
    margin-bottom: 0;
    font-size: 14px;
}


/* ======================================================
   BUTTON KEMBALI
====================================================== */

.btn-kembali {
    border: 1px solid #eadfd4;
    background: #ffffff;
    color: var(--dark);
    border-radius: 12px;
    padding: 10px 16px;
    font-weight: 600;
    transition: .2s;
}

.btn-kembali:hover {
    background: var(--green-soft);
    border-color: var(--green);
    color: var(--dark);
    transform: translateY(-1px);
}


/* ======================================================
   SEARCH CARD
====================================================== */

.pos-search-card {
    background: var(--white);
    border: none;
    border-radius: 20px;
    box-shadow: var(--shadow);
    padding: 18px;
    margin-bottom: 18px;
}


/* ======================================================
   SEARCH
====================================================== */

.search-wrapper {
    position: relative;
}

.search-wrapper i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--orange);
    font-size: 18px;
}

.search-input {
    width: 100%;
    border: 1px solid #eadfd4;
    border-radius: 13px;
    padding: 13px 16px 13px 45px;
    outline: none;
    color: var(--dark);
    background: #fffdf9;
    transition: .2s;
}

.search-input::placeholder {
    color: #aaa;
}

.search-input:focus {
    border-color: var(--pink);
    box-shadow: 0 0 0 4px rgba(232, 143, 163, .12);
    background: #ffffff;
}


/* ======================================================
   CATEGORY
====================================================== */

.category-wrapper {
    display: flex;
    align-items: center;
    gap: 9px;
    overflow-x: auto;
    margin-top: 14px;
    padding-bottom: 4px;
}

.category-wrapper::-webkit-scrollbar {
    height: 5px;
}

.category-wrapper::-webkit-scrollbar-thumb {
    background: var(--green);
    border-radius: 10px;
}

.category-btn {
    border: 1px solid #eadfd4;
    background: #ffffff;
    color: var(--muted);
    border-radius: 20px;
    padding: 8px 15px;
    font-size: 13px;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s;
}

.category-btn:hover {
    border-color: var(--pink);
    color: var(--pink);
}

.category-btn.active {
    background: linear-gradient(
        135deg,
        var(--orange),
        var(--pink)
    );
    color: #ffffff;
    border-color: transparent;
    box-shadow: 0 5px 14px rgba(232, 143, 163, .20);
}


/* ======================================================
   PRODUCT GRID
====================================================== */

.product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
}

.product-card {
    background: #ffffff;
    border: 1px solid #eee5dc;
    border-radius: 18px;
    padding: 17px;
    transition: .25s;
    height: 100%;
}

.product-card:hover {
    transform: translateY(-4px);
    border-color: var(--pink);
    box-shadow: var(--shadow-hover);
}

.product-card.disabled {
    opacity: .55;
}

.product-button {
    width: 100%;
    border: none;
    background: transparent;
    padding: 0;
    text-align: left;
    cursor: pointer;
}

.product-button:disabled {
    cursor: not-allowed;
}


/* ======================================================
   PRODUCT ICON
====================================================== */

.product-icon {
    width: 45px;
    height: 45px;
    border-radius: 13px;

    background: linear-gradient(
        135deg,
        var(--orange-soft),
        var(--pink-soft)
    );

    color: var(--orange);

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 19px;
    margin-bottom: 12px;
}


/* ======================================================
   PRODUCT INFO
====================================================== */

.product-name {
    color: var(--dark);
    font-size: 14px;
    font-weight: 700;
    min-height: 42px;
    line-height: 1.45;
}

.product-price {
    color: var(--pink);
    font-size: 15px;
    font-weight: 800;
    margin-top: 10px;
}

.product-modal {
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
    margin-top: 4px;
}

.product-stock {
    color: var(--muted);
    font-size: 12px;
    margin-top: 5px;
}


/* ======================================================
   EMPTY SEARCH
====================================================== */

.empty-search {
    display: none;
    background: #ffffff;
    border-radius: 20px;
    text-align: center;
    padding: 55px 20px;
    color: var(--muted);
    box-shadow: var(--shadow);
}

.empty-search i {
    font-size: 46px;
    color: var(--green);
}


/* ======================================================
   CART CARD
====================================================== */

.cart-card {
    background: #ffffff;
    border: none;
    border-radius: 20px;
    box-shadow: var(--shadow);
    overflow: hidden;

    position: sticky;
    top: 20px;
}


/* ======================================================
   CART HEADER
====================================================== */

.cart-header {
    background: linear-gradient(
        135deg,
        var(--orange-soft),
        var(--pink-soft)
    );

    padding: 17px 20px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 10px;
}

.cart-title {
    color: var(--dark);
    font-weight: 800;
    margin: 0;
    font-size: 17px;
}

.cart-title i {
    color: var(--pink);
}

.cart-count {
    background: var(--pink);
    color: #ffffff;
    font-size: 11px;
    padding: 5px 8px;
}


/* ======================================================
   CLEAR BUTTON
====================================================== */

.btn-clear {
    border: none;
    background: #ffffff;
    color: #d36f7f;
    border-radius: 9px;
    padding: 7px 10px;
    font-size: 11px;
    transition: .2s;
}

.btn-clear:hover {
    background: #fff3f5;
    transform: translateY(-1px);
}


/* ======================================================
   CART BODY
====================================================== */

.cart-body {
    padding: 18px;
}


/* ======================================================
   CART ITEM
====================================================== */

.cart-item {
    border: 1px solid #eee5dc;
    border-radius: 15px;
    padding: 13px;
    margin-bottom: 12px;
    background: #fffefa;
}

.cart-item-name {
    color: var(--dark);
    font-size: 14px;
    font-weight: 700;
    line-height: 1.4;
}

.cart-item-price {
    color: var(--muted);
    font-size: 12px;
    margin-top: 3px;
}

.cart-subtotal {
    color: var(--pink);
    font-size: 13px;
    font-weight: 800;
}


/* ======================================================
   QUANTITY
====================================================== */

.qty-wrapper {
    display: flex;
    align-items: center;
    gap: 7px;
}

.qty-btn {
    width: 29px;
    height: 29px;

    border: 1px solid #eadfd4;
    border-radius: 8px;

    background: #ffffff;
    color: var(--orange);

    font-size: 16px;
    font-weight: 700;

    line-height: 1;
    cursor: pointer;

    transition: .2s;
}

.qty-btn:hover:not(:disabled) {
    background: var(--green-soft);
    border-color: var(--green);
}

.qty-btn:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.qty-number {
    width: 30px;
    text-align: center;
    color: var(--dark);
    font-weight: 700;
    font-size: 13px;
}


/* ======================================================
   REMOVE
====================================================== */

.btn-remove {
    border: none;
    background: transparent;
    color: #d36f7f;
    font-size: 12px;
    padding: 4px 0;
    transition: .2s;
}

.btn-remove:hover {
    color: #b94e5d;
}


/* ======================================================
   TOTAL
====================================================== */

.cart-total {
    border-top: 1px solid #eee5dc;
    margin-top: 17px;
    padding-top: 17px;
}

.total-label {
    color: var(--muted);
    font-size: 13px;
}

.total-price {
    color: var(--dark);
    font-size: 22px;
    font-weight: 800;
}


/* ======================================================
   SIMPAN
====================================================== */

.btn-simpan {
    width: 100%;
    border: none;

    background: linear-gradient(
        135deg,
        var(--orange),
        var(--pink)
    );

    color: #ffffff;

    border-radius: 12px;
    padding: 12px;

    margin-top: 15px;

    font-weight: 700;
    transition: .2s;

    box-shadow: 0 6px 15px rgba(232, 143, 163, .20);
}

.btn-simpan:hover {
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(232, 143, 163, .25);
}


/* ======================================================
   EMPTY CART
====================================================== */

.empty-cart {
    text-align: center;
    color: var(--muted);
    padding: 45px 15px;
}

.empty-cart i {
    font-size: 48px;
    color: var(--green);
}


/* ======================================================
   RESPONSIVE
====================================================== */

@media (max-width: 1200px) {

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}


@media (max-width: 991px) {

    .cart-card {
        position: static;
    }

}


@media (max-width: 576px) {

    .pos-header {
        align-items: flex-start !important;
        gap: 15px;
        flex-direction: column;
    }

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .product-card {
        padding: 13px;
    }

    .product-name {
        font-size: 13px;
    }

    .product-price {
        font-size: 14px;
    }

    .product-modal,
    .product-stock {
        font-size: 11px;
    }

}

</style>


<div class="container-fluid pos-wrapper">

    <!-- ==================================================
         HEADER
    ================================================== -->

    <div class="pos-header d-flex justify-content-between align-items-center">

        <div class="pos-header-left">

            <h3>
                🛒 Transaksi Penjualan
            </h3>

            <p>
                Pilih produk atau cari barang untuk menambahkannya ke keranjang
            </p>

        </div>


        <a
            href="home.php?page=transaksi"
            class="btn btn-kembali"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>


    <!-- ==================================================
         CONTENT
    ================================================== -->

    <div class="row g-4">


        <!-- ==================================================
             PRODUK
        ================================================== -->

        <div class="col-lg-8">

            <!-- SEARCH + KATEGORI -->

            <div class="pos-search-card">

                <div class="search-wrapper">

                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="searchProduk"
                        class="search-input"
                        placeholder="Cari barang atau kode produk..."
                        autocomplete="off"
                    >

                </div>


                <div class="category-wrapper">

                    <button
                        type="button"
                        class="category-btn active"
                        data-category="all"
                    >
                        Semua Produk
                    </button>


                    <?php

                    if (
                        $kategori &&
                        mysqli_num_rows($kategori) > 0
                    ) {

                        while ($kat = mysqli_fetch_assoc($kategori)) {

                    ?>

                        <button
                            type="button"
                            class="category-btn"
                            data-category="<?= $kat['id_kategori']; ?>"
                        >
                            <?= htmlspecialchars(
                                $kat['nama_kategori']
                            ); ?>
                        </button>

                    <?php

                        }

                    }

                    ?>

                </div>

            </div>


            <!-- ==================================================
                 GRID PRODUK
            ================================================== -->

            <div
                class="product-grid"
                id="productGrid"
            >

                <?php

                if (
                    $produk &&
                    mysqli_num_rows($produk) > 0
                ) {

                    while ($p = mysqli_fetch_assoc($produk)) {

                        $habis =
                            ((int) $p['stok'] <= 0);

                ?>

                    <div
                        class="product-card <?= $habis ? 'disabled' : ''; ?>"
                        data-name="<?= htmlspecialchars(
                            strtolower($p['nama_produk']),
                            ENT_QUOTES,
                            'UTF-8'
                        ); ?>"
                        data-id="<?= $p['id_produk']; ?>"
                        data-category="<?= $p['id_kategori']; ?>"
                    >

                        <form
                            method="POST"
                            action="transaksi/tambah_keranjang.php"
                        >

                            <input
                                type="hidden"
                                name="aksi"
                                value="tambah"
                            >

                            <input
                                type="hidden"
                                name="id_produk"
                                value="<?= $p['id_produk']; ?>"
                            >

                            <input
                                type="hidden"
                                name="jumlah"
                                value="1"
                            >


                            <button
                                type="submit"
                                class="product-button"
                                <?= $habis ? 'disabled' : ''; ?>
                            >

                                <div class="product-icon">

                                    <i class="bi bi-box-seam"></i>

                                </div>


                                <div class="product-name">

                                    <?= htmlspecialchars(
                                        $p['nama_produk']
                                    ); ?>

                                </div>


                                <div class="product-price">

                                    Harga Jual:
                                    Rp <?= number_format(
                                        $p['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </div>


                                <div class="product-modal">

                                    Harga Modal:
                                    Rp <?= number_format(
                                        $p['harga_modal'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </div>


                                <div class="product-stock">

                                    <?php if ($habis) { ?>

                                        <span style="color:#d36f7f;">
                                            <i class="bi bi-x-circle"></i>
                                            Stok habis
                                        </span>

                                    <?php } else { ?>

                                        <span>
                                            <i class="bi bi-box"></i>
                                            Stok:
                                            <?= $p['stok']; ?>
                                            <?= htmlspecialchars(
                                                $p['satuan']
                                            ); ?>
                                        </span>

                                    <?php } ?>

                                </div>

                            </button>

                        </form>

                    </div>

                <?php

                    }

                } else {

                ?>

                    <div
                        class="empty-search"
                        style="display:block; grid-column:1/-1;"
                    >

                        <i class="bi bi-box-seam"></i>

                        <h6 class="mt-3">
                            Belum ada produk
                        </h6>

                        <small>
                            Tambahkan produk terlebih dahulu.
                        </small>

                    </div>

                <?php

                }

                ?>

            </div>


            <!-- ==================================================
                 SEARCH TIDAK DITEMUKAN
            ================================================== -->

            <div
                id="emptySearch"
                class="empty-search mt-3"
            >

                <i class="bi bi-search"></i>

                <h6 class="mt-3">
                    Produk tidak ditemukan
                </h6>

                <small>
                    Coba gunakan nama atau kode produk lain.
                </small>

            </div>

        </div>


        <!-- ==================================================
             KERANJANG
        ================================================== -->

        <div class="col-lg-4">

            <div class="cart-card">


                <!-- CART HEADER -->

                <div class="cart-header">

                    <h5 class="cart-title">

                        <i class="bi bi-cart3"></i>
                        Keranjang

                        <?php if ($totalItem > 0) { ?>

                            <span class="badge rounded-pill cart-count">
                                <?= $totalItem; ?>
                            </span>

                        <?php } ?>

                    </h5>


                    <?php if ($totalItem > 0) { ?>

                        <form
                            method="POST"
                            action="transaksi/tambah_keranjang.php"
                            class="m-0"
                        >

                            <input
                                type="hidden"
                                name="aksi"
                                value="kosongkan"
                            >

                            <button
                                type="submit"
                                class="btn-clear"
                                onclick="return kosongkanKeranjang(event);"
                            >

                                <i class="bi bi-trash"></i>
                                Kosongkan

                            </button>

                        </form>

                    <?php } ?>

                </div>


                <!-- CART BODY -->

                <div class="cart-body">

                    <?php

                    if (
                        isset($_SESSION['keranjang']) &&
                        count($_SESSION['keranjang']) > 0
                    ) {

                        foreach (
                            $_SESSION['keranjang']
                            as $key => $item
                        ) {

                            $subtotal =
                                (int) $item['harga'] *
                                (int) $item['jumlah'];

                    ?>

                        <!-- ITEM KERANJANG -->

                        <div class="cart-item">

                            <div
                                class="d-flex
                                       justify-content-between
                                       align-items-start
                                       gap-2"
                            >

                                <div>

                                    <div class="cart-item-name">

                                        <?= htmlspecialchars(
                                            $item['nama']
                                        ); ?>

                                    </div>

                                    <div class="cart-item-price">

                                        Rp
                                        <?= number_format(
                                            $item['harga'],
                                            0,
                                            ',',
                                            '.'
                                        ); ?>

                                        / item

                                    </div>

                                </div>


                                <div class="cart-subtotal">

                                    Rp
                                    <?= number_format(
                                        $subtotal,
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </div>

                            </div>


                            <!-- CONTROL JUMLAH -->

                            <div
                                class="d-flex
                                       align-items-center
                                       mt-3"
                            >

                                <!-- MINUS -->

                                <form
                                    method="POST"
                                    action="transaksi/tambah_keranjang.php"
                                    class="m-0"
                                >

                                    <input
                                        type="hidden"
                                        name="aksi"
                                        value="ubah"
                                    >

                                    <input
                                        type="hidden"
                                        name="key"
                                        value="<?= $key; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="jumlah"
                                        value="<?= max(
                                            1,
                                            (int) $item['jumlah'] - 1
                                        ); ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="qty-btn"
                                        <?= $item['jumlah'] <= 1
                                            ? 'disabled'
                                            : ''; ?>
                                    >
                                        −
                                    </button>

                                </form>


                                <span class="qty-number">

                                    <?= $item['jumlah']; ?>

                                </span>


                                <!-- PLUS -->

                                <form
                                    method="POST"
                                    action="transaksi/tambah_keranjang.php"
                                    class="m-0"
                                >

                                    <input
                                        type="hidden"
                                        name="aksi"
                                        value="ubah"
                                    >

                                    <input
                                        type="hidden"
                                        name="key"
                                        value="<?= $key; ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="jumlah"
                                        value="<?= (int) $item['jumlah'] + 1; ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="qty-btn"
                                    >
                                        +
                                    </button>

                                </form>


                                <!-- HAPUS -->

                                <form
                                    method="POST"
                                    action="transaksi/tambah_keranjang.php"
                                    class="ms-auto m-0"
                                >

                                    <input
                                        type="hidden"
                                        name="aksi"
                                        value="hapus"
                                    >

                                    <input
                                        type="hidden"
                                        name="key"
                                        value="<?= $key; ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn-remove"
                                        onclick="return hapusItem(event);"
                                    >

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>


                    <?php

                        }

                    ?>


                    <!-- TOTAL -->

                    <div class="cart-total">

                        <div
                            class="d-flex
                                   justify-content-between
                                   align-items-center"
                        >

                            <span class="total-label">
                                Total Harga
                            </span>

                            <span class="total-price">

                                Rp
                                <?= number_format(
                                    $total,
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </span>

                        </div>


                        <!-- SIMPAN TRANSAKSI -->

                        <a
                            href="transaksi/simpan.php"
                            class="btn btn-simpan"
                            onclick="return simpanTransaksi(event);"
                        >

                            <i class="bi bi-check-circle"></i>

                            Simpan Transaksi

                        </a>

                    </div>


                    <?php

                    } else {

                    ?>

                        <!-- KERANJANG KOSONG -->

                        <div class="empty-cart">

                            <i class="bi bi-cart-x"></i>

                            <h6 class="mt-3">
                                Keranjang masih kosong
                            </h6>

                            <small>
                                Klik produk di sebelah kiri
                                untuk menambahkannya.
                            </small>

                        </div>

                    <?php

                    }

                    ?>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ======================================================
     SWEETALERT2
====================================================== -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

/* ======================================================
   SEARCH + FILTER KATEGORI
====================================================== */

const searchInput =
    document.getElementById('searchProduk');

const productCards =
    document.querySelectorAll('.product-card');

const emptySearch =
    document.getElementById('emptySearch');

const categoryButtons =
    document.querySelectorAll('.category-btn');

let selectedCategory = 'all';


function filterProducts() {

    const keyword =
        searchInput
            ? searchInput.value.toLowerCase().trim()
            : '';

    let visibleCount = 0;


    productCards.forEach(function(card) {

        const name =
            card.dataset.name.toLowerCase();

        const id =
            card.dataset.id.toLowerCase();

        const category =
            card.dataset.category;


        const matchSearch =
            name.includes(keyword) ||
            id.includes(keyword);

        const matchCategory =
            selectedCategory === 'all' ||
            category === selectedCategory;


        if (
            matchSearch &&
            matchCategory
        ) {

            card.style.display = '';

            visibleCount++;

        } else {

            card.style.display = 'none';

        }

    });


    if (
        emptySearch &&
        productCards.length > 0
    ) {

        emptySearch.style.display =
            visibleCount === 0
                ? 'block'
                : 'none';

    }

}


/* ======================================================
   SEARCH
====================================================== */

if (searchInput) {

    searchInput.addEventListener(
        'input',
        filterProducts
    );

}


/* ======================================================
   KATEGORI
====================================================== */

categoryButtons.forEach(function(button) {

    button.addEventListener(
        'click',
        function() {

            categoryButtons.forEach(
                function(btn) {

                    btn.classList.remove('active');

                }
            );


            this.classList.add('active');

            selectedCategory =
                this.dataset.category;

            filterProducts();

        }
    );

});


/* ======================================================
   KOSONGKAN KERANJANG
====================================================== */

function kosongkanKeranjang(event) {

    event.preventDefault();

    const form =
        event.currentTarget.closest('form');

    Swal.fire({
        title: 'Kosongkan Keranjang?',
        text: 'Semua produk di dalam keranjang akan dihapus.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Kosongkan',
        cancelButtonText: 'Batal',

        confirmButtonColor: '#E88FA3',
        cancelButtonColor: '#C6DDB3',

        background: '#FEFAE0',
        color: '#5F5145',

        reverseButtons: true
    }).then(function(result) {

        if (result.isConfirmed) {
            form.submit();
        }

    });

    return false;
}


/* ======================================================
   HAPUS ITEM
====================================================== */

function hapusItem(event) {

    event.preventDefault();

    const form =
        event.currentTarget.closest('form');

    Swal.fire({
        title: 'Hapus Produk?',
        text: 'Produk ini akan dihapus dari keranjang.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',

        confirmButtonColor: '#E88FA3',
        cancelButtonColor: '#C6DDB3',

        background: '#FEFAE0',
        color: '#5F5145',

        reverseButtons: true
    }).then(function(result) {

        if (result.isConfirmed) {
            form.submit();
        }

    });

    return false;
}


/* ======================================================
   SIMPAN TRANSAKSI
====================================================== */

function simpanTransaksi(event) {

    event.preventDefault();

    const url =
        event.currentTarget.href;

    Swal.fire({
        title: 'Simpan Transaksi?',
        text: 'Pastikan semua produk dan jumlah sudah benar.',
        icon: 'question',

        showCancelButton: true,

        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Periksa Lagi',

        confirmButtonColor: '#DDA15E',
        cancelButtonColor: '#C6DDB3',

        background: '#FEFAE0',
        color: '#5F5145',

        reverseButtons: true
    }).then(function(result) {

        if (result.isConfirmed) {
            window.location.href = url;
        }

    });

    return false;
}


/* ======================================================
   FILTER AWAL
====================================================== */

filterProducts();

</script>