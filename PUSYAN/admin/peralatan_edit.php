<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM peralatan WHERE id_peralatan='$id'"));

if (isset($_POST['update'])) {
    mysqli_query($koneksi,"UPDATE peralatan SET
        nama_peralatan='$_POST[nama]',
        jumlah='$_POST[jumlah]',
        kondisi='$_POST[kondisi]',
        status='$_POST[status]'
        WHERE id_peralatan='$id'
    ");
    header("Location: peralatan.php");
    exit;
}
$page_title = "Edit Peralatan";
include "includes/header.php";
?>

<div class="container my-4">
    <h4 class="mb-4"><i class="bi bi-pencil"></i> Edit Peralatan</h4>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Peralatan</label>
                    <input class="form-control" name="nama" value="<?= htmlspecialchars($data['nama_peralatan']) ?>" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" value="<?= $data['jumlah'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option <?= $data['kondisi']=='Baik'?'selected':'' ?>>Baik</option>
                        <option <?= $data['kondisi']=='Rusak'?'selected':'' ?>>Rusak</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option <?= $data['status']=='Tersedia'?'selected':'' ?>>Tersedia</option>
                        <option <?= $data['status']=='Dipinjam'?'selected':'' ?>>Dipinjam</option>
                    </select>
                </div>

                <button name="update" class="btn btn-warning">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="peralatan.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
