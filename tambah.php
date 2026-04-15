<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (isset($_POST['save'])) {
    $n = $_POST['nama']; $a = $_POST['angkatan']; $j = $_POST['jurusan'];
    mysqli_query($koneksi, "INSERT INTO alumni (nama, angkatan, jurusan) VALUES ('$n', '$a', '$j')");
    if ($_SESSION['role'] == 'admin') header("location:dashboard_admin.php");
    else header("location:dashboard_user.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #1e3a8a; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 15px; width: 350px; }
        input, select, button { width: 100%; padding: 12px; margin: 10px 0; border-radius: 8px; border: 1px solid #ddd; box-sizing: border-box; }
        button { background: #3b82f6; color: white; border: none; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center; color:#1e3a8a;">Tambah Alumni</h2>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="number" name="angkatan" placeholder="Angkatan" required>
            <select name="jurusan" required>
                <option value="Rekayasa Perangkat Lunak">RPL</option>
                <option value="Teknik Komputer Jaringan">TKJ</option>
                <option value="Teknik Jaringan Akses Telekomunikasi">TJAT</option>
                <option value="Animasi">Animasi</option>
            </select>
            <button type="submit" name="save">Simpan</button>
            <center><a href="javascript:history.back()" style="font-size:12px; color:gray;">Batal</a></center>
        </form>
    </div>
</body>
</html>