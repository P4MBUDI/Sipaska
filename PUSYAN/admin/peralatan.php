<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM peralatan ORDER BY id_peralatan DESC");
$page_title = "Data Peralatan";
include "includes/header.php";
?>

<div class="container my-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-tools"></i> Data Peralatan
        </h4>
        <a href="dashboard_admin.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <a href="peralatan_tambah.php" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Tambah Peralatan
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($p=mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p['nama_peralatan'] ?></td>
                <td><?= $p['jumlah'] ?></td>
                <td><?= $p['kondisi'] ?></td>
                <td>
                    <span class="badge bg-<?= $p['status']=='Tersedia'?'success':'danger' ?>">
                        <?= $p['status'] ?>
                    </span>
                </td>
                <td>
                    <a href="peralatan_edit.php?id=<?= $p['id_peralatan'] ?>" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <a href="peralatan_hapus.php?id=<?= $p['id_peralatan'] ?>" 
                       onclick="return confirm('Hapus data ini?')" 
                       class="btn btn-danger btn-sm">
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
