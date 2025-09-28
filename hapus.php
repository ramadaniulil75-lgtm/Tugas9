<?php
include 'koneksi.php';
$id = $_GET['id'];

$delete = mysqli_query($koneksi, "DELETE FROM obat WHERE id_obat='$id'");

if($delete){
    header("Location: index.php");
    exit;
} else {
    echo "<script>alert('Gagal hapus data!');window.location='index.php';</script>";
}
?>