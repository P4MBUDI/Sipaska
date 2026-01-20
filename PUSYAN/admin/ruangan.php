<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM ruangan ORDER BY id_ruangan DESC");
$page_title = "Data Ruangan";
include "includes/header.php";
?>

<div class="container my-4">

    <!-- HEADER + BACK -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="bi bi-door-open"></i> Data Ruangan
        </h4>

        <a href="dashboard_admin.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- TOMBOL TAMBAH -->
    <a href="ruangan_tambah.php" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Ruangan
    </a>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Ruangan</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($r=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['nama_ruangan']) ?></td>
                <td class="text-center"><?= $r['kapasitas'] ?></td>
                <td class="text-center">
                    <span class="badge bg-<?= $r['status']=='Tersedia'?'success':'danger' ?>">
                        <?= $r['status'] ?>
                    </span>
                </td>
                <td class="text-center">
                    <a href="ruangan_edit.php?id=<?= $r['id_ruangan'] ?>" 
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="ruangan_hapus.php?id=<?= $r['id_ruangan'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Hapus ruangan ini?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endwhile ?>
        </tbody>
    </table>
            </div>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
