<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'mahasiswa') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];
$pesan = "";
$error = "";

if (isset($_POST['ajukan'])) {

    $nama_ruangan = $_POST['nama_ruangan'];
    $tgl_pinjam  = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $keterangan  = $_POST['keterangan'];

    $hari_ini = date('Y-m-d');

    // ===== VALIDASI SERVER =====
    if ($tgl_pinjam <= $hari_ini) {
        $error = "Tanggal pinjam harus lebih dari hari ini";
    } 
    elseif ($tgl_kembali < $tgl_pinjam) {
        $error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam";
    } 
    else {

        mysqli_query($koneksi, "
            INSERT INTO peminjaman 
            (username, jenis, nama_item, tanggal_pinjam, tanggal_kembali, keterangan, status)
            VALUES 
            ('$username', 'Ruangan', '$nama_ruangan', '$tgl_pinjam', '$tgl_kembali', '$keterangan', 'Menunggu')
        ");

        $pesan = "Pengajuan ruangan berhasil dikirim dan menunggu persetujuan admin";
    }
}
$page_title = "Pengajuan Ruangan";
include "includes/header.php";
?>

<div class="container my-4">

    <h3 class="section-title">Pengajuan Peminjaman Ruangan</h3>
    <p class="section-subtitle">Isi form dengan tanggal yang valid</p>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($pesan): ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>

    <div class="card card-feature p-4">
        <form method="POST" onsubmit="return validasiTanggal()">

            <div class="mb-3">
                <label class="form-label">Ruangan</label>
                <select name="nama_ruangan" class="form-select" required>
                    <option value="">-- Pilih Ruangan --</option>
                    <?php
                    $ruangan = mysqli_query($koneksi, "SELECT * FROM ruangan");
                    while ($r = mysqli_fetch_assoc($ruangan)) {
                        echo "<option value='{$r['nama_ruangan']}'>{$r['nama_ruangan']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" id="tgl_pinjam" name="tanggal_pinjam" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" id="tgl_kembali" name="tanggal_kembali" class="form-control" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Keterangan / Keperluan</label>
                <textarea name="keterangan" class="form-control" rows="3" required></textarea>
            </div>

            <button name="ajukan" class="btn btn-primary-sipaska w-100 mb-2">
                Ajukan Ruangan
            </button>

            <a href="dashboard_user.php" class="btn btn-secondary w-100">
                Kembali ke Dashboard
            </a>

        </form>
    </div>

</div>

<!-- ===== VALIDASI CLIENT ===== -->
<script>
function validasiTanggal() {

    let tglPinjam  = document.getElementById("tgl_pinjam").value;
    let tglKembali = document.getElementById("tgl_kembali").value;

    let hariIni = new Date();
    hariIni.setHours(0,0,0,0);

    let pinjam  = new Date(tglPinjam);
    let kembali = new Date(tglKembali);

    if (pinjam <= hariIni) {
        alert("❌ Tanggal pinjam harus lebih dari hari ini!");
        return false;
    }

    if (kembali < pinjam) {
        alert("❌ Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!");
        return false;
    }

    return true;
}
</script>

<?php include "includes/footer.php"; ?>
