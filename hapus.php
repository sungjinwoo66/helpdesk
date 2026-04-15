<?php
include 'koneksi.php'; // hubungkan ke database

// Ambil ID laporan dari URL
$id = $_GET['id'];

// Perintahkan SQL untuk menghapus data dari database
$query = "DELETE FROM pengaduan WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Jika berhasil, lempar kembali ke halaman utama
    header("Location: index.php");
} else {
    // Gagal Menghapus data,
    echo "Error: " . $query . "<br>" . mysqli_error($conn);
}

// Kembali ke halaman utama setelah menghapus
header("Location: index.php");
exit();
?>