<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM ruangan ORDER BY nama_ruangan ASC");
$page_title = "List Ruangan";
include "includes/header.php";
?>

<div class="container my-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-door-open"></i> List Ruangan
        </h4>
        <a href="dashboard_user.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Ruangan</th>
                        <th>Kapasitas</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($data) > 0) {
                    $no = 1;
                    while ($r = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $r['nama_ruangan'] ?></td>
                        <td><?= $r['kapasitas'] ?> Orang</td>
                    </tr>
                <?php }} else { ?>
                    <tr>
                        <td colspan="3">Data ruangan belum tersedia</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
