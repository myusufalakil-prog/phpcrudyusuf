<?php
// Auto-initialize helper untuk memastikan data kelas dan jurusan ada

include __DIR__ . '/koneksi.php';

function initializeData() {
    global $koneksi;
    
    // Check kelas count
    $kelas_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM kelas");
    $kelas_count = mysqli_fetch_array($kelas_result)['total'];
    
    // Check jurusan count
    $jurusan_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM jurusan");
    $jurusan_count = mysqli_fetch_array($jurusan_result)['total'];
    
    // If empty, insert data with prepared statements
    if ($kelas_count == 0) {
        $kelas_data = [
            [1, 'X RPL'],
            [2, 'XI RPL'],
            [3, 'XII RPL']
        ];
        
        $stmt = mysqli_prepare($koneksi, "INSERT INTO kelas (id_kelas, nama_kelas) VALUES (?, ?)");
        foreach ($kelas_data as $kelas) {
            mysqli_stmt_bind_param($stmt, 'is', $kelas[0], $kelas[1]);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }
    
    if ($jurusan_count == 0) {
        $jurusan_data = [
            [1, 'Pengembangan Perangkat Lunak dan Gim'],
            [2, 'Teknik Pengelasan'],
            [3, 'Teknik Mesin']
        ];
        
        $stmt = mysqli_prepare($koneksi, "INSERT INTO jurusan (id_jurusan, nama_jurusan) VALUES (?, ?)");
        foreach ($jurusan_data as $jurusan) {
            mysqli_stmt_bind_param($stmt, 'is', $jurusan[0], $jurusan[1]);
            mysqli_stmt_execute($stmt);
        }
        mysqli_stmt_close($stmt);
    }
}

// Panggil fungsi untuk inisialisasi
initializeData();
?>
