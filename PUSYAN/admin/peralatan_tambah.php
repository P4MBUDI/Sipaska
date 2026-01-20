<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO peralatan VALUES (
        NULL,
        '$_POST[nama]',
        '$_POST[jumlah]',
        '$_POST[kondisi]',
        '$_POST[status]'
    )");

    header("Location: peralatan.php");
    exit;
}
$page_title = "Tambah Peralatan";
include "includes/header.php";
?>

<div class="container my-4">
    <h4>Tambah Peralatan</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Peralatan</label>
                    <input class="form-control" name="nama" placeholder="Nama Peralatan" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" placeholder="Jumlah" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option>Baik</option>
                        <option>Rusak</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option>Tersedia</option>
                        <option>Dipinjam</option>
                    </select>
                </div>

                <button name="simpan" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="peralatan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
