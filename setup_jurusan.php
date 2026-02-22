<?php
// Script untuk update data jurusan
include __DIR__ . '/koneksi.php';

// Data jurusan baru
$jurusan_list = [
    ['id' => 1, 'nama' => 'Animasi'],
    ['id' => 2, 'nama' => 'PPLG'],
    ['id' => 3, 'nama' => 'BCF'],
    ['id' => 4, 'nama' => 'TPFL'],
    ['id' => 5, 'nama' => 'TO']
];

// Hapus data jurusan yang lama
mysqli_query($koneksi, "TRUNCATE TABLE jurusan");

// Insert data jurusan yang baru menggunakan prepared statement
$success = true;
$stmt = mysqli_prepare($koneksi, "INSERT INTO jurusan (id_jurusan, nama_jurusan) VALUES (?, ?)");

foreach ($jurusan_list as $j) {
    $id = (int) $j['id'];
    $nama = $j['nama'];
    
    mysqli_stmt_bind_param($stmt, 'is', $id, $nama);
    if (!mysqli_stmt_execute($stmt)) {
        echo "Error: " . mysqli_stmt_error($stmt) . "<br>";
        $success = false;
    }
}

mysqli_stmt_close($stmt);

if ($success) {
    echo "✓ Data jurusan berhasil diperbarui!<br>";
    echo "Jurusan yang tersedia:<br>";
    $result = mysqli_query($koneksi, "SELECT id_jurusan, nama_jurusan FROM jurusan ORDER BY id_jurusan");
    while($row = mysqli_fetch_array($result)) {
        echo "- " . $row['nama_jurusan'] . "<br>";
    }
    echo "<br><a href='index.php'>Kembali ke Dashboard</a>";
} else {
    echo "✗ Terjadi error saat mengupdate data jurusan!<br>";
    echo "<a href='javascript:history.back()'>Kembali</a>";
}
?>
