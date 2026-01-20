<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO ruangan (
        id_ruangan,
        nama_ruangan,
        kapasitas,
        status
    ) VALUES (
        NULL,
        '$_POST[nama]',
        '$_POST[kapasitas]',
        '$_POST[status]'
    )");

    header("Location: ruangan.php");
    exit;
}
$page_title = "Tambah Ruangan";
include "includes/header.php";
?>

<div class="container my-4">
    <h4 class="mb-4">➕ Tambah Ruangan</h4>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="Tersedia">Tersedia</option>
                <option value="Dipinjam">Dipinjam</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            Simpan
        </button>
        <a href="ruangan.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </form>
</div>

<?php include "includes/footer.php"; ?>
