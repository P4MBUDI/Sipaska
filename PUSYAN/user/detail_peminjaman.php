<?php
session_start();
include '../api/koneksi.php';

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];

/* ================= PEMINJAMAN AKTIF ================= */
$qAktif = mysqli_query($koneksi, "
    SELECT * FROM peminjaman
    WHERE username = '$username'
    AND status IN ('menunggu','disetujui','dipinjam')
    ORDER BY tanggal_pinjam DESC
");

/* ================= RIWAYAT PEMINJAMAN ================= */
$qRiwayat = mysqli_query($koneksi, "
    SELECT * FROM peminjaman
    WHERE username = '$username'
    AND status IN ('dikembalikan','ditolak')
    ORDER BY tanggal_pinjam DESC
");
$page_title = "Detail Peminjaman";
include "includes/header.php";
?>

<style>
    .section-title { font-weight: 600; color: #2c3e50; }
    .card-feature {
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        border: none;
    }
    .card-header { border-radius: 14px 14px 0 0; font-weight: 600; }
    .table th { font-size: 13px; text-transform: uppercase; color: #6c757d; }
    .table td { vertical-align: middle; }
    .qr-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 12px;
        display: inline-block;
        text-align: center;
        border: 2px solid #e9ecef;
    }
    .qr-box img {
        border-radius: 8px;
    }
</style>

<div class="container my-4">
    <h3 class="section-title mb-4">Detail Peminjaman</h3>
    
    <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'qr_sudah_discan'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="bi bi-info-circle"></i> QR Code sudah di-scan oleh admin. Barang sudah diambil.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- ================= PEMINJAMAN AKTIF ================= -->
    <div class="card card-feature mb-5">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-hourglass-split me-2"></i>Peminjaman Aktif
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-center">QR</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($qAktif) > 0) {
                    while ($row = mysqli_fetch_assoc($qAktif)) {

                        $status = strtolower($row['status']);
                        if ($status == 'menunggu') $badge = 'warning';
                        elseif ($status == 'disetujui') $badge = 'success';
                        else $badge = 'primary';

                        // QR Code berisi ID peminjaman untuk di-scan admin
                        $qrData = "PINJAM:" . $row['id_peminjaman'];
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['jenis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_item']) ?></td>
                        <td>
                            <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?> –
                            <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-<?= $badge ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>

                        <!-- QR Code - Hanya muncul jika status Disetujui (belum di-scan) -->
                        <td class="text-center">
                        <?php if ($status == 'disetujui'): ?>
                            <div class="qr-box">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($qrData) ?>&margin=1" 
                                     alt="QR Code Peminjaman" 
                                     class="img-fluid"
                                     style="max-width: 120px;">
                                <div class="mt-2">
                                    <a href="qr_code.php?id=<?= $row['id_peminjaman'] ?>" 
                                       class="btn btn-sm btn-outline-primary mt-2"
                                       target="_blank">
                                        <i class="bi bi-arrows-fullscreen"></i> Tampilkan Besar
                                    </a>
                                    <small class="text-muted d-block mt-2">Tunjukkan QR ini ke admin</small>
                                </div>
                            </div>
                        <?php elseif ($status == 'dipinjam'): ?>
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Sudah Diambil
                            </span>
                            <small class="text-muted d-block mt-1">QR Code sudah di-scan</small>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                        </td>

                        <!-- AKSI PENGEMBALIAN -->
                        <td class="text-center">
                        <?php if ($status == 'dipinjam' || $status == 'disetujui'): ?>
                            <form method="post" action="ajukan_pengembalian.php">
                                <input type="hidden" name="id_peminjaman" value="<?= $row['id_peminjaman'] ?>">
                                <button class="btn btn-warning btn-sm rounded-pill"
                                    onclick="return confirm('Ajukan pengembalian?')">
                                    <i class="bi bi-arrow-repeat"></i> Kembalikan
                                </button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Tidak ada peminjaman aktif
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= RIWAYAT ================= -->
    <div class="card card-feature">
        <div class="card-header bg-secondary text-white">
            <i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Jenis</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($qRiwayat) > 0) {
                    while ($row = mysqli_fetch_assoc($qRiwayat)) {
                        $badge = ($row['status'] == 'dikembalikan') ? 'success' : 'danger';
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['jenis']) ?></td>
                        <td><?= htmlspecialchars($row['nama_item']) ?></td>
                        <td>
                            <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?> –
                            <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-<?= $badge ?>">
                                <?= ucfirst($row['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada riwayat peminjaman
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="dashboard_user.php" class="btn btn-primary-sipaska mt-4">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<?php include "includes/footer.php"; ?>