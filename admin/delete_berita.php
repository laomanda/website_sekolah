<?php

include '../config/koneksi.php';
session_start();

// periksa data berita berdasarkan id dari parameter GET
$get = mysqli_query($con, "SELECT foto FROM berita WHERE id = " . $_GET['id']);
$data = mysqli_fetch_assoc($get);
// hapus foto dari folder uploads 
unlink("../uploads/" . $data['foto']);

// Hapus berita dari database
mysqli_query($con, "DELETE FROM berita WHERE id = " . $_GET['id']);
// Arahkan kembali ke dashboard setelah penghapusan
header("Location: ../admin/dashboard.php");
exit;
