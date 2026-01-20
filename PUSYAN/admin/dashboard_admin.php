<?php
session_start();
include "../api/koneksi.php";

// CEK LOGIN ADMIN
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$page_title = "Dashboard Admin";
include "includes/header.php";
?>

<style>
    .card-feature{
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .card-icon{
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 48px;
        margin-bottom: 15px;
    }
</style>

<!-- ================= CONTENT ================= -->
<div class="container my-4">

    <h2 class="section-title text-start mb-4">Dashboard Admin</h2>

    <div class="row g-4">

        <!-- ROW 1 -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-door-open"></i></div>
                <h5>Manajemen Ruangan</h5>
                <a href="ruangan.php" class="btn btn-primary-sipaska w-100 mt-3">Kelola Ruangan</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-tools"></i></div>
                <h5>Manajemen Peralatan</h5>
                <a href="peralatan.php" class="btn btn-primary-sipaska w-100 mt-3">Kelola Peralatan</a>
            </div>
        </div>

        <!-- ROW 2 -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-check-circle"></i></div>
                <h5>Approval Peminjaman</h5>
                <a href="approval.php" class="btn btn-primary-sipaska w-100 mt-3">Approval</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-clipboard-data"></i></div>
                <h5>Data Peminjaman</h5>
                <a href="peminjaman.php" class="btn btn-primary-sipaska w-100 mt-3">Lihat Data</a>
            </div>
        </div>

        <!-- ROW 3 -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-arrow-repeat"></i></div>
                <h5>Pengembalian</h5>
                <a href="pengembalian.php" class="btn btn-primary-sipaska w-100 mt-3">Pengembalian</a>
            </div>
        </div>

        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-calendar-event"></i></div>
                <h5>Kalender</h5>
                <a href="kalender.php" class="btn btn-primary-sipaska w-100 mt-3">Kalender</a>
            </div>
        </div>

        <!-- ROW 4 - SCAN QR -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100 text-center">
                <div class="card-icon"><i class="bi bi-qr-code-scan"></i></div>
                <h5>Scan QR Code</h5>
                <p class="text-muted small">Scan QR code saat user mengambil barang</p>
                <a href="scan_qr.php" class="btn btn-primary-sipaska w-100 mt-3">
                    <i class="bi bi-qr-code-scan"></i> Scan QR Code
                </a>
            </div>
        </div>

    </div>
</div>

<?php include "includes/footer.php"; ?>
