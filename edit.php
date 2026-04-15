<?php
include 'koneksi.php'; // hubungkan ke database
$id = $_GET['id']; // Ambil ID laporan dari URL
$data = mysqli_query($conn, "SELECT * FROM pengaduan WHERE id = $id"); // Ambil data laporan berdasarkan ID
$row = mysqli_fetch_array($data); // Ambil data sebagai array asosiatif

if($_SERVER['REQUEST_METHOD'] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    // Perintahkan SQL untuk mengupdate data di database
    $update = "UPDATE pengaduan SET nama='$nama', laporan='$laporan' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        // Jika berhasil, lempar kembali ke halaman utama
        header("Location: index.php");
        exit();
    }
}
?>

<h2>Edit Laporan</h2>
<form method="post">
    <label >Nama:</label><br>
    <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br><br>
    <label >Laporan:</label><br>
    <textarea name="laporan"><?php echo $row['laporan']; ?></textarea><br><br>
    <button type="submit">Save Update</button>
    <a href="index.php">Batal</a>
</form>