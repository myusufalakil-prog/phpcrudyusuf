<?php

//koneksi database
include 'koneksi.php';

//menangkap sebuah data yang dikirim dari form
$id_kelas = isset($_POST['id_kelas']) ? (int) $_POST['id_kelas'] : 0;
$nama_kelas = isset($_POST['nama_kelas']) ? trim($_POST['nama_kelas']) : '';

// Validasi input
if ($id_kelas <= 0 || empty($nama_kelas)) {
	header('Location: /akademik/tambahkelas.php?error=1');
	exit;
}

//menginput data ke database menggunakan prepared statement
$stmt = mysqli_prepare($koneksi, "INSERT INTO kelas (id_kelas, nama_kelas) VALUES (?, ?)");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, 'is', $id_kelas, $nama_kelas);
	if (mysqli_stmt_execute($stmt)) {
		mysqli_stmt_close($stmt);
		//mengalihkan halaman kembali ke kelas.php
		header('Location: /akademik/kelas.php?added=1');
	} else {
		die('Execute failed: ' . mysqli_stmt_error($stmt));
	}
} else {
	die('Prepare failed: ' . mysqli_error($koneksi));
}
?>