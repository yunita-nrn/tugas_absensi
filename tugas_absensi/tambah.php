<!DOCTYPE html>
<html>
<head>
    <title>Tambah Absensi</title>
</head>
<body>

<h2>Tambah Data Absensi</h2>

<form method="POST" action="proses_tambah.php" enctype="multipart/form-data">

    Nama Mahasiswa:<br>
    <input type="text" name="nama_mahasiswa" required><br><br>

    NPM:<br>
    <input type="text" name="npm" required><br><br>

    Kelas:<br>
    <input type="text" name="kelas" required><br><br>

    Status Kehadiran:<br>
    <select name="status_kehadiran" required>
        <option value="Hadir">Hadir</option>
        <option value="Sakit">Sakit</option>
        <option value="Izin">Izin</option>
    </select>
    <br><br>

    Upload Bukti Foto:<br>
    <input type="file" name="bukti_foto" required>
    <br><br>

    <button type="submit">Simpan</button>

</form>

</body>
</html>
