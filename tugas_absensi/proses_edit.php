<?php
include 'koneksi.php';

$id     = $_POST['id'];
$nama   = $_POST['nama_mahasiswa'];
$npm    = $_POST['npm'];
$kelas  = $_POST['kelas'];
$status = $_POST['status_kehadiran'];

$foto = $_FILES['bukti_foto']['name'];

if($foto != ""){

    $x = explode('.', $foto);
    $ext = strtolower(end($x));
    $allowed = ['jpg','jpeg','png'];

    if(in_array($ext, $allowed)){
        $tmp = $_FILES['bukti_foto']['tmp_name'];
        $newname = rand(1,999)."-".$foto;

        move_uploaded_file($tmp, "bukti/".$newname);

        $sql = "UPDATE absensi_ukri SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=?, bukti_foto=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssssi", $nama, $npm, $kelas, $status, $newname, $id);
        $stmt->execute();
    }

} else {

    $sql = "UPDATE absensi_ukri SET nama_mahasiswa=?, npm=?, kelas=?, status_kehadiran=? WHERE id=?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssssi", $nama, $npm, $kelas, $status, $id);
    $stmt->execute();
}

echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
?>
