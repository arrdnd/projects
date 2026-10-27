<?php
session_start();

include 'koneksi.php';

// Inisialisasi data pelanggan jika login
$pecah = null;
if (isset($_SESSION['pelanggan'])) {
    $id_pelanggan = $_SESSION['pelanggan']['id_pelanggan'];

    $ambil = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan='$id_pelanggan'");

    if ($ambil && $ambil->num_rows > 0) {
        $pecah = $ambil->fetch_assoc();
    } else {
        // Optional: logging jika query error
        error_log("Query pelanggan gagal: " . $koneksi->error);
    }
}
?>

<!-- NAVBAR -->
<div class="navbar">
    <nav>
        <div class="container">
            <div class="nav-wrapper">
                <a href="index.php" class="brand-logo center">
                    <img src="assets/img/homepage/logo.png" class="logo">
                </a>
                <a href="#" data-target="mobile-nav" class="sidenav-trigger">
                    <i class="material-icons">menu</i>
                </a>
                <ul id="nav-mobile" class="left hide-on-med-and-down">
                    <li><a href="keranjang.php">Keranjang</a></li>
                    <li><a href="riwayat.php">Riwayat Belanja</a></li>
                </ul>
                <ul id="nav-mobile" class="right hide-on-med-and-down">
                    <li><a href="checkout.php">Checkout</a></li>

                    <?php if (isset($_SESSION['pelanggan'])): ?>
                        <li>
                            <a class="nav-link" href="penjual/index.php">Jual</a>
                        </li>
                        <li>
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li>
                            <a class="nav-link" href="daftar.php">Daftar</a>
                        </li>
                        <li>
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</div>

<!-- Sidenav -->
<ul class="sidenav" id="mobile-nav">
    <li><a class="nav-link" href="keranjang.php"><i class="material-icons">shopping_cart</i>Keranjang</a></li>
    <li><a class="nav-link" href="riwayat.php"><i class="material-icons">assignment</i>Riwayat Belanja</a></li>
    <li><a class="nav-link" href="checkout.php"><i class="material-icons">payment</i>Checkout</a></li>
    <li><a class="nav-link" href="penjual/index.php"><i class="material-icons">store_mall_directory</i>Jual</a></li>

    <?php if (isset($_SESSION['pelanggan'])): ?>
        <li><a class="nav-link" href="logout.php"><i class="material-icons">exit_to_app</i>Logout</a></li>
    <?php else: ?>
        <li><a class="nav-link" href="login.php"><i class="material-icons">assignment</i>Login</a></li>
    <?php endif; ?>
</ul>
