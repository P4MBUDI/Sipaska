<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$r = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM ruangan WHERE id_ruangan='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE ruangan SET
        nama_ruangan = '$_POST[nama]',
        kapasitas    = '$_POST[kapasitas]',
        status       = '$_POST[status]'
        WHERE id_ruangan = '$id'
    ");

    header("Location: ruangan.php");
}
$page_title = "Edit Ruangan";
include "includes/header.php";
?>

<div class="container my-4">

    <h3 class="mb-4">✏️ Edit Ruangan</h3>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="nama"
                   value="<?= htmlspecialchars($r['nama_ruangan']) ?>"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kapasitas</label>
            <input type="number" name="kapasitas"
                   value="<?= $r['kapasitas'] ?>"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="Tersedia" <?= $r['status']=='Tersedia'?'selected':'' ?>>
                    Tersedia
                </option>
                <option value="Dipinjam" <?= $r['status']=='Dipinjam'?'selected':'' ?>>
                    Dipinjam
                </option>
            </select>
        </div>

        <button name="update" class="btn btn-warning">
            <i class="bi bi-save"></i> Update
        </button>

        <a href="ruangan.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

    </form>
</div>

<?php include "includes/footer.php"; ?>
