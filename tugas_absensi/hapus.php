<?php
include 'koneksi.php';

$id = $_GET['id'];

$sql = "SELECT bukti_foto FROM absensi_ukri WHERE id=?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if($data['bukti_foto'] != "" && file_exists("bukti/".$data['bukti_foto'])){
    unlink("bukti/".$data['bukti_foto']);
}

$sql2 = "DELETE FROM absensi_ukri WHERE id=?";
$stmt2 = $koneksi->prepare($sql2);
$stmt2->bind_param("i", $id);
$stmt2->execute();

echo "<script>alert('Data berhasil dihapus');window.location='index.php';</script>";
?>
