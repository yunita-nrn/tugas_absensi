<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Absensi Mahasiswa UKRI</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border:1px solid #ddd; padding:8px; }
        th { background:#f2f2f2; }
    </style>
</head>
<body>

<h2>Data Absensi Mahasiswa</h2>

<a href="tambah.php">+ Tambah Absensi</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>NPM</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Status</th>
        <th>Bukti Foto</th>
        <th>Aksi</th>
    </tr>

    <?php
    $sql = "SELECT * FROM absensi_ukri ORDER BY id ASC";
    $result = mysqli_query($koneksi, $sql);
    $no = 1;
    while($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['npm']; ?></td>
        <td><?= $row['nama_mahasiswa']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['status_kehadiran']; ?></td>
        <td>
            <?php if($row['bukti_foto'] != "") { ?>
                <img src="bukti/<?= $row['bukti_foto']; ?>" width="80">
            <?php } ?>
        </td>
        <td>
            <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
            <a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
