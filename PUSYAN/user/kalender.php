<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}
$page_title = "Kalender Peminjaman";
include "includes/header.php";
?>

<!-- FullCalendar -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<div class="container my-4">
        <h3 class="section-title">Kalender Peminjaman</h3>
        <p class="section-subtitle">
            Tanggal yang sudah dibooking / dipinjam
        </p>

        <div class="calendar-container mb-4">
            <div id="calendar"></div>
        </div>

        <!-- 🔙 TOMBOL KEMBALI DI BAWAH -->
        <a href="dashboard_user.php" class="btn btn-primary-sipaska w-100">
            <i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama
        </a>

    </div>
</div>

<!-- JS KALENDER -->
<script src="../assets/js/calendar.js"></script>

<?php include "includes/footer.php"; ?>