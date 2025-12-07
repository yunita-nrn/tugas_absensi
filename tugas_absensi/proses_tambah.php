<?php
include 'koneksi.php';

$nama  = $_POST['nama_mahasiswa'];
$npm   = $_POST['npm'];
$kelas = $_POST['kelas'];
$status = $_POST['status_kehadiran'];

$foto = $_FILES['bukti_foto']['name'];

if($foto != ""){
    $ext_allowed = ['jpg','jpeg','png'];
    $x = explode('.', $foto);
    $ext = strtolower(end($x));

    if(in_array($ext, $ext_allowed)){
        $tmp = $_FILES['bukti_foto']['tmp_name'];
        $newname = rand(1,999)."-".$foto;
        move_uploaded_file($tmp, "bukti/".$newname);

        $sql = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssss", $nama, $npm, $kelas, $status, $newname);
        $stmt->execute();
    }
}

echo "<script>alert('Data berhasil disimpan');window.location='index.php';</script>";
?>
