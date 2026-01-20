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

    $nama_alat   = $_POST['nama_peralatan'];
    $tgl_pinjam  = $_POST['tanggal_pinjam'];
    $tgl_kembali = $_POST['tanggal_kembali'];
    $keterangan  = $_POST['keterangan'];

    $hari_ini = date('Y-m-d');

    // ===== VALIDASI SERVER (KEAMANAN) =====
    if ($tgl_pinjam <= $hari_ini) {
        $error = "Tanggal pinjam harus lebih dari hari ini";
    } 
    elseif ($tgl_kembali < $tgl_pinjam) {
        $error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam";
    } 
    else {

        // Cek stok peralatan
        $cek = mysqli_query(
            $koneksi,
            "SELECT jumlah FROM peralatan WHERE nama_peralatan='$nama_alat'"
        );
        $alat = mysqli_fetch_assoc($cek);

        if (!$alat || $alat['jumlah'] <= 0) {
            $error = "Peralatan sedang tidak tersedia";
        } else {

            mysqli_query($koneksi, "
                INSERT INTO peminjaman 
                (username, jenis, nama_item, tanggal_pinjam, tanggal_kembali, keterangan, status)
                VALUES 
                ('$username', 'Peralatan', '$nama_alat', '$tgl_pinjam', '$tgl_kembali', '$keterangan', 'Menunggu')
            ");

            $pesan = "Pengajuan berhasil dikirim dan menunggu persetujuan admin";
        }
    }
}
$page_title = "Pengajuan Peralatan";
include "includes/header.php";
?>

<div class="container my-4">

    <h3 class="section-title">Pengajuan Peminjaman Peralatan</h3>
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
                <label class="form-label">Peralatan</label>
                <select name="nama_peralatan" class="form-select" required>
                    <option value="">-- Pilih Peralatan --</option>
                    <?php
                    $alat = mysqli_query($koneksi, "SELECT * FROM peralatan WHERE jumlah > 0");
                    while ($a = mysqli_fetch_assoc($alat)) {
                        echo "<option value='{$a['nama_peralatan']}'>{$a['nama_peralatan']}</option>";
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
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3" required></textarea>
            </div>

            <button name="ajukan" class="btn btn-primary-sipaska w-100 mb-2">
                Ajukan Peralatan
            </button>

            <a href="dashboard_user.php" class="btn btn-secondary w-100">
                Kembali ke Dashboard
            </a>

        </form>
    </div>

</div>

<!-- ===== VALIDASI CLIENT (PERINGATAN SEBELUM KIRIM) ===== -->
<script>
function validasiTanggal() {

    let tglPinjam  = document.getElementById("tgl_pinjam").value;
    let tglKembali = document.getElementById("tgl_kembali").value;

    let hariIni = new Date();
    hariIni.setHours(0,0,0,0);

    let pinjam = new Date(tglPinjam);
    let kembali = new Date(tglKembali);

    // 1. Tanggal pinjam harus lebih dari hari ini
    if (pinjam <= hariIni) {
        alert("❌ Tanggal pinjam harus lebih dari hari ini!");
        return false;
    }

    // 2. Tanggal kembali tidak boleh lebih awal
    if (kembali < pinjam) {
        alert("❌ Tanggal kembali tidak boleh lebih awal dari tanggal pinjam!");
        return false;
    }

    return true; // lanjut submit
}
</script>

<?php include "includes/footer.php"; ?>
