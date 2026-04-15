<?php
include 'koneksi.php';
// Ambil ID yang spesifik
$id = mysqli_real_escape_string($koneksi, $_GET['id']);

// Hapus HANYA data yang id-nya cocok
if (!empty($id)) {
    mysqli_query($koneksi, "DELETE FROM alumni WHERE id_alumni = '$id'");
}

header("location:dashboard_admin.php");
?>