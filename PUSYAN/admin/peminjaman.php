<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM peminjaman 
     WHERE status = 'Disetujui'
     ORDER BY id_peminjaman DESC"
);
$page_title = "Data Peminjaman";
include "includes/header.php";
?>

<div class="container my-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-clipboard-check"></i> Data Peminjaman (Disetujui)
        </h4>

        <a href="dashboard_admin.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Jenis</th>
                <th>Item</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1; 
        while ($p = mysqli_fetch_assoc($data)): 
        ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= $p['username'] ?></td>
                <td><?= $p['jenis'] ?></td>
                <td><?= $p['nama_item'] ?></td>
                <td class="text-center"><?= $p['tanggal_pinjam'] ?></td>
                <td class="text-center"><?= $p['tanggal_kembali'] ?></td>
            </tr>
        <?php endwhile; ?>

        <?php if(mysqli_num_rows($data) == 0): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Tidak ada data peminjaman yang disetujui
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
            </div>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
