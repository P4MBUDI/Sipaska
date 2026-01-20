<?php
include '../api/koneksi.php';

$events = [];

$query = mysqli_query($koneksi, "
    SELECT 
        tanggal_pinjam,
        tanggal_kembali,
        status,
        jenis,
        nama_item
    FROM peminjaman
    WHERE status IN ('Menunggu','Disetujui','Booking')
");

while ($row = mysqli_fetch_assoc($query)) {

    // ===============================
    // STATUS
    // ===============================
    if ($row['status'] == 'Menunggu' || $row['status'] == 'Booking') {
        $statusText = 'BOOKING';
        $color = '#fff3cd';
        $textColor = '#856404';
    } else {
        $statusText = 'SUDAH DIPINJAM';
        $color = '#f8d7da';
        $textColor = '#721c24';
    }

    // ===============================
    // JUDUL EVENT (INI INTINYA 🔥)
    // ===============================
    $title  = $statusText;
    $title .= "\n" . strtoupper($row['jenis']);
    $title .= "\n" . $row['nama_item'];

    // ===============================
    // FULLCALENDAR END EXCLUSIVE
    // ===============================
    $end = date('Y-m-d', strtotime($row['tanggal_kembali'].' +1 day'));

    $events[] = [
        'title' => $title,
        'start' => $row['tanggal_pinjam'],
        'end'   => $end,
        'color' => $color,
        'textColor' => $textColor
    ];
}

echo json_encode($events);