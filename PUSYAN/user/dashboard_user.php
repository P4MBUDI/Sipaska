<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}
$page_title = "Dashboard";
include "includes/header.php";
?>

<!-- CONTENT -->
<div class="container my-4">

    <h2 class="section-title text-start mb-4">Dashboard SIPASKA</h2>

    <div class="row g-4">

        <!-- LIST RUANGAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card p-4 h-100 shadow-sm">
                <h5 class="mb-2">
                    <i class="bi bi-door-open me-2"></i>List Ruangan
                </h5>
                <p class="text-muted">Lihat daftar ruangan yang tersedia</p>
                <a href="list_ruangan.php" class="btn btn-outline-primary w-100">
                    Lihat Ruangan
                </a>
            </div>
        </div>

        <!-- LIST PERALATAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card p-4 h-100 shadow-sm">
                <h5 class="mb-2">
                    <i class="bi bi-tools me-2"></i>List Peralatan
                </h5>
                <p class="text-muted">Lihat daftar peralatan kampus</p>
                <a href="list_peralatan.php" class="btn btn-outline-primary w-100">
                    Lihat Peralatan
                </a>
            </div>
        </div>

        <!-- AJUKAN RUANGAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-door-open"></i></div>
                <h5>Peminjaman Ruangan</h5>
                <p>Ajukan peminjaman ruangan kampus</p>
                <a href="pengajuan_ruangan.php" class="btn btn-primary-sipaska w-100">
                    Ajukan Ruangan
                </a>
            </div>
        </div>

        <!-- AJUKAN PERALATAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-tools"></i></div>
                <h5>Peminjaman Peralatan</h5>
                <p>Ajukan peminjaman peralatan kampus</p>
                <a href="pengajuan_peralatan.php" class="btn btn-primary-sipaska w-100">
                    Ajukan Peralatan
                </a>
            </div>
        </div>

        <!-- KALENDER -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-calendar-check"></i></div>
                <h5>Kalender</h5>
                <p>Lihat jadwal peminjaman</p>
                <a href="kalender.php" class="btn btn-primary-sipaska w-100">
                    Kalender
                </a>
            </div>
        </div>

        <!-- DETAIL PEMINJAMAN -->
        <div class="col-md-6 col-lg-6">
            <div class="card card-feature p-4 h-100">
                <div class="card-icon"><i class="bi bi-clock-history"></i></div>
                <h5>Detail Peminjaman</h5>
                <p>Lihat status & riwayat peminjaman</p>
                <a href="detail_peminjaman.php" class="btn btn-primary-sipaska w-100">
                    Detail Peminjaman
                </a>
            </div>
        </div>

    </div>
</div>

<?php include "includes/footer.php"; ?>
