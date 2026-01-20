<?php
session_start();
include "../api/koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$page_title = "Scan QR Code";
include "includes/header.php";

// Proses scan QR code jika ada data
$pesan = "";
$error = "";
$data_peminjaman = null;

if (isset($_POST['scan_qr'])) {
    $qr_data = trim($_POST['qr_data']);
    
    // Format QR: PINJAM:123
    if (strpos($qr_data, 'PINJAM:') === 0) {
        $id_peminjaman = str_replace('PINJAM:', '', $qr_data);
        
        // Cek apakah ID valid
        $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");
        
        if (mysqli_num_rows($cek) > 0) {
            $data_peminjaman = mysqli_fetch_assoc($cek);
            
            // Cek status
            if ($data_peminjaman['status'] == 'Disetujui') {
                // 1. Update status peminjaman menjadi Dipinjam
                mysqli_query($koneksi, "
                    UPDATE peminjaman 
                    SET status='Dipinjam' 
                    WHERE id_peminjaman='$id_peminjaman'
                ");
                
                // 2. Update status ruangan/peralatan sebagai bukti pengambilan
                if ($data_peminjaman['jenis'] == 'Peralatan') {
                    // Kurangi jumlah peralatan
                    mysqli_query($koneksi, "
                        UPDATE peralatan 
                        SET jumlah = jumlah - 1 
                        WHERE nama_peralatan = '{$data_peminjaman['nama_item']}'
                    ");
                } elseif ($data_peminjaman['jenis'] == 'Ruangan') {
                    // Ubah status ruangan menjadi Dipinjam
                    mysqli_query($koneksi, "
                        UPDATE ruangan 
                        SET status = 'Dipinjam' 
                        WHERE nama_ruangan = '{$data_peminjaman['nama_item']}'
                    ");
                }
                
                $pesan = "QR Code berhasil di-scan! Status peminjaman telah diubah menjadi 'Dipinjam'. User telah mengambil barang.";
                
                // Refresh data
                $data_peminjaman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman='$id_peminjaman'"));
            } elseif ($data_peminjaman['status'] == 'Dipinjam') {
                $error = "Peminjaman ini sudah pernah di-scan sebelumnya (Status: Dipinjam)";
            } else {
                $error = "Status peminjaman tidak valid untuk di-scan. Status saat ini: " . $data_peminjaman['status'];
            }
        } else {
            $error = "ID Peminjaman tidak ditemukan!";
        }
    } else {
        $error = "Format QR Code tidak valid! Pastikan QR Code dari sistem SIPASKA.";
    }
}
?>

<style>
    .scan-container {
        max-width: 600px;
        margin: 0 auto;
    }
    .qr-scanner-box {
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 40px;
        text-align: center;
        margin-bottom: 30px;
    }
    .info-card {
        border-left: 4px solid #1A2A80;
    }
</style>

<div class="container my-4">
    <div class="scan-container">
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">
                <i class="bi bi-qr-code-scan"></i> Scan QR Code Peminjaman
            </h4>
            <a href="dashboard_admin.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- ALERT -->
        <?php if ($pesan): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= $pesan ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- SCANNER KAMERA -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-camera-video"></i> Scan QR Code dengan Kamera
                </h5>
                
                <!-- TOMBOL START/STOP KAMERA -->
                <div class="text-center mb-3">
                    <button id="startScanner" class="btn btn-success btn-lg">
                        <i class="bi bi-camera-video-fill"></i> Scan QR Code
                    </button>
                    <button id="stopScanner" class="btn btn-danger btn-lg" style="display:none;">
                        <i class="bi bi-stop-circle"></i> SELESAI
                    </button>
                </div>
                
                <!-- AREA KAMERA -->
                <div id="camera-container" class="text-center mb-3" style="display:none;">
                    <div id="qr-reader" style="width: 100%; max-width: 500px; margin: 0 auto;"></div>
                    <div id="qr-reader-results" class="mt-3"></div>
                    
                    <!-- PREVIEW DATA PEMINJAMAN SETELAH QR TERDETEKSI -->
                    <div id="preview-data" class="mt-3" style="display:none;"></div>
                </div>
                
                <!-- FORM MANUAL (BACKUP) -->
                <div class="border-top pt-4 mt-4">
                    <h6 class="mb-3">
                        <i class="bi bi-keyboard"></i> Atau Masukkan Manual
                    </h6>
                    <form method="post" id="manualForm">
                        <div class="mb-3">
                            <label class="form-label">Data QR Code</label>
                            <input type="text" 
                                   name="qr_data" 
                                   id="qr_data_input"
                                   class="form-control form-control-lg" 
                                   placeholder="PINJAM:123"
                                   required>
                            <small class="form-text text-muted">
                                Masukkan data QR code secara manual jika kamera tidak tersedia
                            </small>
                        </div>
                        
                        <button type="submit" name="scan_qr" class="btn btn-primary-sipaska w-100">
                            <i class="bi bi-check-circle"></i> Proses QR Code
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- HASIL SCAN -->
        <?php if ($data_peminjaman): ?>
            <div class="card shadow-sm info-card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-info-circle"></i> Informasi Peminjaman
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>ID Peminjaman:</strong><br>
                            <span class="badge bg-secondary">#<?= $data_peminjaman['id_peminjaman'] ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong><br>
                            <span class="badge bg-<?= strtolower($data_peminjaman['status']) == 'dipinjam' ? 'success' : 'warning' ?>">
                                <?= $data_peminjaman['status'] ?>
                            </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Peminjam:</strong><br>
                            <?= htmlspecialchars($data_peminjaman['username']) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Jenis:</strong><br>
                            <?= htmlspecialchars($data_peminjaman['jenis']) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Nama Item:</strong><br>
                            <?= htmlspecialchars($data_peminjaman['nama_item']) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Pinjam:</strong><br>
                            <?= date('d M Y', strtotime($data_peminjaman['tanggal_pinjam'])) ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Tanggal Kembali:</strong><br>
                            <?= date('d M Y', strtotime($data_peminjaman['tanggal_kembali'])) ?>
                        </div>
                        <?php if ($data_peminjaman['keterangan']): ?>
                        <div class="col-12 mb-3">
                            <strong>Keterangan:</strong><br>
                            <?= htmlspecialchars($data_peminjaman['keterangan']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- PETUNJUK -->
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-info text-white">
                <i class="bi bi-question-circle"></i> Petunjuk
            </div>
            <div class="card-body">
                <ol>
                    <li>Minta user menunjukkan QR Code dari halaman <strong>Detail Peminjaman</strong></li>
                    <li>Scan QR Code menggunakan aplikasi scanner atau masukkan manual</li>
                    <li>Klik tombol <strong>Scan QR Code</strong></li>
                    <li>Sistem akan mengubah status menjadi <strong>"Dipinjam"</strong> sebagai bukti pengambilan</li>
                    <li>Pastikan user sudah mengambil barang sebelum melakukan scan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Library untuk Scan QR Code -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrcodeScanner = null;
let isScanning = false;

// Start Scanner
document.getElementById('startScanner').addEventListener('click', function() {
    if (isScanning) return;
    
    const container = document.getElementById('camera-container');
    const startBtn = document.getElementById('startScanner');
    const stopBtn = document.getElementById('stopScanner');
    
    container.style.display = 'block';
    startBtn.style.display = 'none';
    stopBtn.style.display = 'inline-block';
    
    // Inisialisasi HTML5 QR Code Scanner
    html5QrcodeScanner = new Html5Qrcode("qr-reader");
    
    html5QrcodeScanner.start(
        { facingMode: "environment" }, // Gunakan kamera belakang
        {
            fps: 10, // Frames per second
            qrbox: { width: 250, height: 250 }, // Ukuran area scan
            aspectRatio: 1.0
        },
        function(decodedText, decodedResult) {
            // QR Code berhasil di-scan
            console.log(`QR Code detected: ${decodedText}`);
            
            // Stop scanner
            stopScanner();
            
            // Isi form
            document.getElementById('qr_data_input').value = decodedText;
            
            // Tampilkan pesan
            const resultsDiv = document.getElementById('qr-reader-results');
            resultsDiv.innerHTML = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> QR Code terdeteksi! Memuat data peminjaman...
                </div>
            `;
            
            // Ambil data peminjaman via AJAX
            if (decodedText.startsWith('PINJAM:')) {
                const idPeminjaman = decodedText.replace('PINJAM:', '');
                loadPeminjamanData(idPeminjaman);
            } else {
                resultsDiv.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> Format QR Code tidak valid!
                    </div>
                `;
            }
        },
        function(errorMessage) {
            // Error handling (biasanya karena belum ada QR code)
            // Tidak perlu menampilkan error terus-menerus
        }
    ).catch(function(err) {
        // Error saat start kamera
        alert('Error mengakses kamera: ' + err);
        stopScanner();
    });
    
    isScanning = true;
});

// Stop Scanner
document.getElementById('stopScanner').addEventListener('click', function() {
    stopScanner();
});

function stopScanner() {
    if (html5QrcodeScanner && isScanning) {
        html5QrcodeScanner.stop().then(function() {
            console.log('Scanner stopped');
        }).catch(function(err) {
            console.error('Error stopping scanner:', err);
        });
    }
    
    const container = document.getElementById('camera-container');
    const startBtn = document.getElementById('startScanner');
    const stopBtn = document.getElementById('stopScanner');
    
    container.style.display = 'none';
    startBtn.style.display = 'inline-block';
    stopBtn.style.display = 'none';
    isScanning = false;
    
    // Clear results
    document.getElementById('qr-reader-results').innerHTML = '';
}

// Cleanup saat halaman ditutup
window.addEventListener('beforeunload', function() {
    stopScanner();
});

// Fungsi untuk load data peminjaman
function loadPeminjamanData(idPeminjaman) {
    const previewDiv = document.getElementById('preview-data');
    const resultsDiv = document.getElementById('qr-reader-results');
    
    // Tampilkan loading
    previewDiv.style.display = 'block';
    previewDiv.innerHTML = `
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat data peminjaman...</p>
            </div>
        </div>
    `;
    
    // AJAX request untuk ambil data
    fetch('scan_qr_data.php?id=' + idPeminjaman)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const peminjaman = data.data;
                
                // Tampilkan preview data
                previewDiv.innerHTML = `
                    <div class="card shadow-sm border-primary">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-info-circle"></i> Informasi Peminjaman yang Akan Diproses
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>ID Peminjaman:</strong><br>
                                    <span class="badge bg-secondary">#${peminjaman.id_peminjaman}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Status Saat Ini:</strong><br>
                                    <span class="badge bg-${peminjaman.status.toLowerCase() == 'disetujui' ? 'warning' : 'info'}">
                                        ${peminjaman.status}
                                    </span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Peminjam:</strong><br>
                                    ${peminjaman.username}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Jenis:</strong><br>
                                    ${peminjaman.jenis}
                                </div>
                                <div class="col-12 mb-3">
                                    <strong>Nama Item yang Dipinjam:</strong><br>
                                    <h4 class="text-primary mt-2">${peminjaman.nama_item}</h4>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Tanggal Pinjam:</strong><br>
                                    ${peminjaman.tanggal_pinjam}
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Tanggal Kembali:</strong><br>
                                    ${peminjaman.tanggal_kembali}
                                </div>
                                ${peminjaman.keterangan ? `
                                <div class="col-12 mb-3">
                                    <strong>Keterangan:</strong><br>
                                    ${peminjaman.keterangan}
                                </div>
                                ` : ''}
                            </div>
                            
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-exclamation-circle"></i> 
                                <strong>Konfirmasi:</strong> Pastikan user sudah mengambil <strong>${peminjaman.nama_item}</strong> sebelum memproses scan ini.
                            </div>
                            
                            <div class="d-grid gap-2 mt-3">
                                <button onclick="prosesScanQR()" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle"></i> Ya, Proses Scan QR Code
                                </button>
                                <button onclick="batalScan()" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Batal
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // Simpan ID peminjaman untuk proses
                window.currentPeminjamanId = idPeminjaman;
                
            } else {
                previewDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle"></i> ${data.message || 'Data peminjaman tidak ditemukan!'}
                    </div>
                    <button onclick="batalScan()" class="btn btn-secondary">Kembali</button>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            previewDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> Terjadi kesalahan saat memuat data!
                </div>
                <button onclick="batalScan()" class="btn btn-secondary">Kembali</button>
            `;
        });
}

// Fungsi untuk memproses scan QR
function prosesScanQR() {
    if (window.currentPeminjamanId) {
        // Submit form dengan ID yang sudah ada
        document.getElementById('qr_data_input').value = 'PINJAM:' + window.currentPeminjamanId;
        document.getElementById('manualForm').submit();
    }
}

// Fungsi untuk membatalkan scan
function batalScan() {
    document.getElementById('preview-data').style.display = 'none';
    document.getElementById('preview-data').innerHTML = '';
    document.getElementById('qr-reader-results').innerHTML = '';
    document.getElementById('qr_data_input').value = '';
    window.currentPeminjamanId = null;
}
</script>

<?php include "includes/footer.php"; ?>

