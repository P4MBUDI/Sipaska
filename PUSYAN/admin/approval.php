<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM peminjaman WHERE status='Menunggu' ORDER BY id_peminjaman DESC"
);
$page_title = "Approval Peminjaman";
include "includes/header.php";
?>

<div class="container my-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-check-circle"></i> Approval Peminjaman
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
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Jenis</th>
                <th>Nama Item</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Keterangan</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; while($p = mysqli_fetch_assoc($data)) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p['username'] ?></td>
                <td><?= $p['jenis'] ?></td>
                <td><?= $p['nama_item'] ?></td>
                <td><?= $p['tanggal_pinjam'] ?></td>
                <td><?= $p['tanggal_kembali'] ?></td>
                <td><?= $p['keterangan'] ?: '-' ?></td>
                <td>
                    <a href="approval_proses.php?id=<?= $p['id_peminjaman'] ?>&aksi=setuju"
                       class="btn btn-success btn-sm">
                        <i class="bi bi-check-lg"></i> Setujui
                    </a>

                    <a href="approval_proses.php?id=<?= $p['id_peminjaman'] ?>&aksi=tolak"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Tolak peminjaman ini?')">
                        <i class="bi bi-x-lg"></i> Tolak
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
