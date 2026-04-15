<?php
// Cek apakah tombol sudah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    // Tampilkan pesan sukses
    echo "<div style='color: green; font-weight: bold;'><b>Sukses!</b> Laporan dari <b>$nama</b> telah diterima: <i>$laporan</i></div><hr>";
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