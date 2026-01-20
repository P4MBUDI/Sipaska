<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM peralatan ORDER BY nama_peralatan ASC");
$page_title = "List Peralatan";
include "includes/header.php";
?>

<div class="container my-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-tools"></i> List Peralatan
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
                        <th>Nama Peralatan</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if (mysqli_num_rows($data) > 0) {
                    $no = 1;
                    while ($p = mysqli_fetch_assoc($data)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $p['nama_peralatan'] ?></td>
                        <td><?= $p['jumlah'] ?></td>
                        <td><?= $p['kondisi'] ?></td>
                    </tr>
                <?php }} else { ?>
                    <tr>
                        <td colspan="4">Data peralatan belum tersedia</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "includes/footer.php"; ?>
