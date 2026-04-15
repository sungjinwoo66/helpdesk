<?php
include 'koneksi.php'; // Mengambil kabel koneksi

// Cek apakah tombol sudah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    // Perintahkan SQL untuk menyimpan data ke database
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

// 2.PROSES AMBIL DATA (untuk ditampilkan di tabel)
$ambil_data = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan - Helpdesk</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>Kirim Laporan Pengaduan</h1>
    <form method="post" action="">
        <label>Nama Anda:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Isi Laporan</label><br>
        <textarea name="laporan" required></textarea><br><br>

        <button type="submit">Kirim Sekarang</button>
    </form>

    <hr>

    <h2>Daftar Laporan Masuk</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelapor</th>
            <th>Laporan</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; 
        while ($row = mysqli_fetch_array($ambil_data)) { 
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['laporan']; ?></td>
            <td>
                <a href="hapus.php?id=<?php echo $row["id"]; ?>"
                   onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?')">
                    Hapus
                </a>
                <a href="edit.php?id=<?php echo $row["id"]; ?>">Edit</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>