<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= PENGAJUAN PENGEMBALIAN ================= */
$pengajuan = mysqli_query($koneksi, "
    SELECT * FROM peminjaman
    WHERE status = 'Pengajuan Pengembalian'
    ORDER BY tanggal_kembali ASC
");

/* ================= RIWAYAT PENGEMBALIAN ================= */
$riwayat = mysqli_query($koneksi, "
    SELECT * FROM peminjaman
    WHERE status = 'dikembalikan'
    ORDER BY tanggal_kembali DESC
");
$page_title = "Pengembalian";
include "includes/header.php";
?>

<div class="container my-4">

<h3 class="mb-4">📦 Pengembalian Peminjaman</h3>

<!-- ================= PENGAJUAN ================= -->
<div class="card mb-5">
<div class="card-header bg-warning fw-semibold">
    ⏳ Pengajuan Pengembalian
</div>

<div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<tr>
    <th>No</th>
    <th>User</th>
    <th>Jenis</th>
    <th>Nama</th>
    <th>Tanggal</th>
    <th class="text-center">Aksi</th>
</tr>

<?php if (mysqli_num_rows($pengajuan) > 0): ?>
<?php $no=1; while($r=mysqli_fetch_assoc($pengajuan)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= htmlspecialchars($r['jenis']) ?></td>
    <td><?= htmlspecialchars($r['nama_item']) ?></td>
    <td>
        <?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?> -
        <?= date('d M Y', strtotime($r['tanggal_kembali'])) ?>
    </td>
    <td class="text-center">
        <a href="pengembalian_proses.php?id=<?= $r['id_peminjaman'] ?>"
           class="btn btn-success btn-sm"
           onclick="return confirm('Konfirmasi pengembalian?')">
           ✔ Konfirmasi
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="6" class="text-center text-muted">
        Tidak ada pengajuan pengembalian
    </td>
</tr>
<?php endif; ?>
</table>
</div>
</div>

<!-- ================= RIWAYAT ================= -->
<div class="card">
<div class="card-header bg-success text-white fw-semibold">
    📜 Riwayat Pengembalian
</div>

<div class="card-body table-responsive">
<table class="table table-striped table-hover align-middle">
<tr>
    <th>No</th>
    <th>User</th>
    <th>Jenis</th>
    <th>Nama</th>
    <th>Tanggal</th>
    <th>Status</th>
</tr>

<?php if (mysqli_num_rows($riwayat) > 0): ?>
<?php $no=1; while($r=mysqli_fetch_assoc($riwayat)): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td><?= htmlspecialchars($r['jenis']) ?></td>
    <td><?= htmlspecialchars($r['nama_item']) ?></td>
    <td>
        <?= date('d M Y', strtotime($r['tanggal_pinjam'])) ?> -
        <?= date('d M Y', strtotime($r['tanggal_kembali'])) ?>
    </td>
    <td>
        <span class="badge bg-success">Dikembalikan</span>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="6" class="text-center text-muted">
        Belum ada riwayat pengembalian
    </td>
</tr>
<?php endif; ?>
</table>
</div>
</div>

<a href="dashboard_admin.php" class="btn btn-secondary mt-4">
    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
</a>

</div>

<?php include "includes/footer.php"; ?>