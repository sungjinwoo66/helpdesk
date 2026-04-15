<?php
include 'koneksi.php'; // Mengambil kabel koneksi

// Cek apakah tombol sudah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    if (mysqli_query($conn, $query)) {
        // Data berhasil disimpan
        echo "<div style='color: green;'><b>Sukses!</b> Laporan berhasil disimpan ke database.</div><hr>";
    } else {
        // Tampilkan pesan error jika terjadi kesalahan
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
    // Tampilkan pesan sukses
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan - Helpdesk </title>
</head>
<body>
    <h1>Kirim Laporan Pengaduan</h1>
    <form method="post" action="">
        <label>Nama Anda:</label><br>
        <input type="text" name="nama" placeholder="Masukkan nama Anda..."><br><br>

        <label>Isi Laporan</label><br>
        <textarea name="laporan" placeholder="Tulis kendala Anda di sini..."></textarea><br><br>

        <button type="submit">Kirim Sekarang</button>
    </form>
</body>
</html>