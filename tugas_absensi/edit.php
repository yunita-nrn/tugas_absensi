<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "SELECT * FROM absensi_ukri WHERE id = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Absensi</title>
</head>
<body>

<h2>Edit Data Absensi</h2>

<form method="POST" action="proses_edit.php" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $data['id']; ?>">

    Nama Mahasiswa:<br>
    <input type="text" name="nama_mahasiswa" value="<?= $data['nama_mahasiswa']; ?>" required><br><br>

    NPM:<br>
    <input type="text" name="npm" value="<?= $data['npm']; ?>" required><br><br>

    Kelas:<br>
    <input type="text" name="kelas" value="<?= $data['kelas']; ?>" required><br><br>

    Status Kehadiran:<br>
    <select name="status_kehadiran" required>
        <option <?= $data['status_kehadiran']=="Hadir"?"selected":""; ?>>Hadir</option>
        <option <?= $data['status_kehadiran']=="Sakit"?"selected":""; ?>>Sakit</option>
        <option <?= $data['status_kehadiran']=="Izin"?"selected":""; ?>>Izin</option>
    </select>
    <br><br>

    Bukti Foto Saat Ini:<br>
    <img src="bukti/<?= $data['bukti_foto']; ?>" width="120"><br><br>

    Ganti Foto (opsional):<br>
    <input type="file" name="bukti_foto"><br><br>

    <button type="submit">Update Data</button>

</form>

</body>
</html>
